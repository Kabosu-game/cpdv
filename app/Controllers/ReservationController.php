<?php

class ReservationController {
    private $tripModel;
    private $auth;
    
    public function __construct() {
        require_once __DIR__ . '/../Models/Trip.php';
        require_once __DIR__ . '/../Models/Setting.php';
        require_once __DIR__ . '/../Auth.php';
        require_once __DIR__ . '/../Session.php';
        require_once __DIR__ . '/../Database.php';
        $this->tripModel = new Trip();
        $this->auth = new Auth();
    }
    
    public function create() {
        // Vérifier si l'utilisateur est connecté
        if (!$this->auth->check()) {
            // Stocker l'ID du voyage dans la session pour redirection après connexion
            $tripId = $_GET['trip'] ?? 0;
            if ($tripId) {
                Session::set('reservation_trip_id', $tripId);
            }
            Session::flash('info', 'Veuillez vous connecter ou créer un compte pour réserver ce voyage');
            header('Location: ' . APP_URL . '/inscription');
            exit;
        }
        
        $user = $this->auth->user();
        $tripId = $_GET['trip'] ?? Session::get('reservation_trip_id') ?? 0;
        
        if (!$tripId) {
            Session::flash('error', 'Aucun voyage sélectionné');
            header('Location: ' . APP_URL . '/destinations');
            exit;
        }
        
        $trip = $this->tripModel->getById($tripId);
        
        if (!$trip) {
            Session::flash('error', 'Voyage non trouvé');
            header('Location: ' . APP_URL . '/destinations');
            exit;
        }
        
        // Récupérer ou créer une réservation en brouillon
        $reservation = $this->getOrCreateDraftReservation($user['id'], $tripId);
        
        // Récupérer les dates de départ
        $departures = $this->tripModel->getDepartures($tripId);
        
        // Vérifier si le voyage a des vols ou des excursions
        $hasFlightsOrExtras = $this->checkIfTripHasFlightsOrExtras($tripId, $departures);
        
        // Récupérer les vols uniquement si un départ est déjà sélectionné
        $selectedDepartureId = $reservation['departure_id'] ?? null;
        $selectedAirport = $reservation['departure_airport'] ?? null;
        $flights = [];
        $departureAirports = [];
        
        if ($selectedDepartureId) {
            // Récupérer les aéroports disponibles pour ce départ
            $departureAirports = $this->getDepartureAirportsForDeparture($tripId, $selectedDepartureId);
            
            if ($selectedAirport) {
                // Récupérer les vols pour ce départ et cet aéroport
                $flights = $this->getAvailableFlightsForDepartureAndAirport($tripId, $selectedDepartureId, $selectedAirport);
            }
        }
        
        // Si pas de vols ni d'excursions, auto-sélectionner le premier départ si aucun n'est sélectionné
        // Mais seulement si aucune étape n'a été complétée (step_completed = 0)
        if (!$hasFlightsOrExtras && !$selectedDepartureId && !empty($departures) && ($reservation['step_completed'] ?? 0) == 0) {
            $firstDeparture = $departures[0];
            $selectedDepartureId = $firstDeparture['id'];
            
            // Mettre à jour la réservation avec le premier départ
            $db = Database::getInstance()->getConnection();
            $stmt = $db->prepare("
                UPDATE reservations 
                SET departure_id = ?, base_price = ?, step_completed = 1
                WHERE id = ?
            ");
            $basePrice = floatval($firstDeparture['price'] ?? 0);
            $stmt->execute([$selectedDepartureId, $basePrice, $reservation['id']]);
            
            // Mettre à jour la réservation en mémoire
            $reservation['departure_id'] = $selectedDepartureId;
            $reservation['base_price'] = $basePrice;
            $reservation['step_completed'] = 1;
        }
        
        // Récupérer les assurances disponibles pour ce voyage
        $tripInsurances = $this->getTripInsurances($tripId);
        
        // Récupérer les informations de paiement depuis les settings
        $settingModel = new Setting();
        $paymentSettings = [
            'bank_beneficiary' => $settingModel->get('bank_name', 'Copines de Voyage'),
            'bank_iban' => $settingModel->get('bank_iban', ''),
            'bank_bic' => $settingModel->get('bank_bic', ''),
            'payment_instructions' => $settingModel->get('payment_instructions', 'Votre réservation sera confirmée dès réception du virement. Vous recevrez un email de confirmation.')
        ];
        
        $this->render('reservation/create', [
            'trip' => $trip,
            'user' => $user,
            'reservation' => $reservation,
            'departures' => $departures,
            'flights' => $flights,
            'departure_airports' => $departureAirports,
            'trip_insurances' => $tripInsurances,
            'payment_settings' => $paymentSettings,
            'has_flights_or_extras' => $hasFlightsOrExtras
        ]);
    }
    
    public function saveStep() {
        // Désactiver l'affichage des erreurs pour éviter de polluer le JSON
        error_reporting(E_ALL);
        ini_set('display_errors', 0);
        
        // Définir le header JSON en premier
        header('Content-Type: application/json; charset=utf-8');
        
        if (!$this->auth->check()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Non authentifié']);
            exit;
        }
        
        try {
            $user = $this->auth->user();
            $step = intval($_POST['step'] ?? 1);
            $tripId = intval($_POST['trip_id'] ?? 0);
            $reservationId = intval($_POST['reservation_id'] ?? 0);
            
            if (!$tripId) {
                echo json_encode(['success' => false, 'message' => 'ID de voyage manquant']);
                exit;
            }
            
            $db = Database::getInstance()->getConnection();
            
            // Récupérer ou créer la réservation
            $reservation = $this->getOrCreateDraftReservation($user['id'], $tripId);
            
            if (!$reservation) {
                echo json_encode(['success' => false, 'message' => 'Impossible de créer ou récupérer la réservation']);
                exit;
            }
            
            // Utiliser l'ID de la réservation récupérée
            $reservationId = $reservation['id'];
        
            switch ($step) {
                case 1: // Étape 1 : Départ, ville et vol OU excursion
                    $flightId = !empty($_POST['flight_id']) ? intval($_POST['flight_id']) : null;
                    $excursionId = !empty($_POST['excursion_id']) ? intval($_POST['excursion_id']) : null;
                    $departureId = !empty($_POST['departure_id']) ? intval($_POST['departure_id']) : null;
                    // Si aucun départ envoyé (ex. voyage sans vol), conserver celui déjà enregistré
                    if ($departureId === null && !empty($reservation['departure_id'])) {
                        $departureId = intval($reservation['departure_id']);
                    }
                    
                    $flightTotalPrice = 0;
                    $departureAirport = isset($_POST['departure_airport']) ? trim((string) $_POST['departure_airport']) : '';
                    
                    // Si c'est une excursion
                    if ($excursionId) {
                        // Vérifier si la table existe
                        $tableExists = false;
                        try {
                            $checkTable = $db->query("SHOW TABLES LIKE 'trip_departure_extras'");
                            $tableExists = $checkTable->rowCount() > 0;
                        } catch (Exception $e) {
                            $tableExists = false;
                        }
                        
                        if ($tableExists) {
                            $stmt = $db->prepare("SELECT price FROM trip_departure_extras WHERE id = ?");
                            $stmt->execute([$excursionId]);
                            $excursion = $stmt->fetch();
                            if ($excursion) {
                                $flightTotalPrice = floatval($excursion['price']); // Utiliser flight_price pour stocker le prix de l'excursion
                            }
                        }
                    } else if ($flightId) {
                        // Si c'est un vol
                        $stmt = $db->prepare("SELECT price, departure_airport FROM flights WHERE id = ?");
                        $stmt->execute([$flightId]);
                        $flight = $stmt->fetch();
                        if ($flight) {
                            $flightTotalPrice = floatval($flight['price']);
                            $departureAirport = $flight['departure_airport'] ?? '';
                        }
                    }
                    
                    // Récupérer le prix de base du départ
                    $basePrice = $reservation['base_price'];
                    if ($departureId) {
                        $stmt = $db->prepare("SELECT price FROM trip_departures WHERE id = ?");
                        $stmt->execute([$departureId]);
                        $departure = $stmt->fetch();
                        if ($departure && $departure['price']) {
                            $basePrice = floatval($departure['price']);
                        }
                    }
                    
                    // Calculer le supplément (vol ou excursion)
                    $flightSupplement = $flightTotalPrice;
                    
                    // Le total = prix du départ + supplément (vol ou excursion)
                    $totalPrice = $basePrice + $flightSupplement;
                    
                    // Vérifier si la colonne excursion_id existe
                    $columnsCheck = $db->query("SHOW COLUMNS FROM reservations LIKE 'excursion_id'");
                    $hasExcursionId = $columnsCheck->rowCount() > 0;
                    
                    if ($hasExcursionId) {
                        $stmt = $db->prepare("
                            UPDATE reservations 
                            SET departure_id = ?, departure_airport = ?, flight_id = ?, excursion_id = ?,
                                flight_price = ?, base_price = ?, total_price = ?, step_completed = 1
                            WHERE id = ?
                        ");
                        $result = $stmt->execute([
                            $departureId,
                            $departureAirport,
                            $flightId ?: null,
                            $excursionId ?: null,
                            $flightSupplement,
                            $basePrice,
                            $totalPrice,
                            $reservationId
                        ]);
                    } else {
                        $stmt = $db->prepare("
                            UPDATE reservations 
                            SET departure_id = ?, departure_airport = ?, flight_id = ?, 
                                flight_price = ?, base_price = ?, total_price = ?, step_completed = 1
                            WHERE id = ?
                        ");
                        $result = $stmt->execute([
                            $departureId,
                            $departureAirport,
                            $flightId ?: null,
                            $flightSupplement,
                            $basePrice,
                            $totalPrice,
                            $reservationId
                        ]);
                    }
                    if (!$result) {
                        throw new Exception('Erreur lors de la mise à jour de l\'étape 1');
                    }
                    break;
                
                case 2: // Étape 2 : Assurance
                    $insuranceId = !empty($_POST['insurance']) ? intval($_POST['insurance']) : 0;
                    $insuranceEnabled = $insuranceId > 0 ? 1 : 0;
                    $insurancePrice = 0;
                    
                    // Si une assurance spécifique est sélectionnée, récupérer son prix
                    if ($insuranceId > 0) {
                        // Créer la table si elle n'existe pas
                        $db->exec("CREATE TABLE IF NOT EXISTS trip_insurances (
                            id INT AUTO_INCREMENT PRIMARY KEY,
                            trip_id INT NOT NULL,
                            name VARCHAR(255) NOT NULL,
                            description TEXT,
                            price DECIMAL(10, 2) DEFAULT 0,
                            logo_url VARCHAR(255),
                            features TEXT,
                            is_active TINYINT(1) DEFAULT 1,
                            sort_order INT DEFAULT 0,
                            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                            INDEX idx_trip_id (trip_id),
                            INDEX idx_active (is_active)
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
                        
                        $stmt = $db->prepare("SELECT price FROM trip_insurances WHERE id = ? AND trip_id = ?");
                        $stmt->execute([$insuranceId, $tripId]);
                        $insurance = $stmt->fetch();
                        if ($insurance) {
                            $insurancePrice = floatval($insurance['price']);
                        } else {
                            // Fallback sur l'assurance par défaut (100€) si l'ID est 1
                            $insurancePrice = ($insuranceId == 1) ? 100.00 : 0;
                        }
                    }
                    
                    $stmt = $db->prepare("
                        UPDATE reservations 
                        SET insurance_enabled = ?, insurance_price = ?, step_completed = 2
                        WHERE id = ?
                    ");
                    $result = $stmt->execute([$insuranceEnabled, $insurancePrice, $reservationId]);
                    if (!$result) {
                        throw new Exception('Erreur lors de la mise à jour de l\'étape 2');
                    }
                    break;
                    
                case 3: // Étape 3 : Identité
                    $firstName = $_POST['first_name'] ?? '';
                    $lastName = $_POST['last_name'] ?? '';
                    $email = $_POST['email'] ?? '';
                    $phone = $_POST['phone'] ?? '';
                    $birthDate = $_POST['birth_date'] ?? null;
                    
                    if (empty($firstName) || empty($lastName) || empty($email) || empty($phone)) {
                        echo json_encode(['success' => false, 'message' => 'Veuillez remplir tous les champs obligatoires']);
                        exit;
                    }
                    
                    $stmt = $db->prepare("
                        UPDATE reservations 
                        SET passenger_first_name = ?, passenger_last_name = ?, 
                            passenger_email = ?, passenger_phone = ?, passenger_birth_date = ?,
                            step_completed = 3
                        WHERE id = ?
                    ");
                    $result = $stmt->execute([$firstName, $lastName, $email, $phone, $birthDate, $reservationId]);
                    if (!$result) {
                        throw new Exception('Erreur lors de la mise à jour de l\'étape 3');
                    }
                    break;
                    
                case 4: // Étape 4 : Calcul du prix total et confirmation
                    // Recalculer le prix total
                    $stmt = $db->prepare("SELECT * FROM reservations WHERE id = ?");
                    $stmt->execute([$reservationId]);
                    $reservationData = $stmt->fetch();
                    
                    if (!$reservationData) {
                        throw new Exception('Réservation non trouvée');
                    }
                    
                    $totalPrice = floatval($reservationData['base_price']) + floatval($reservationData['flight_price']) + floatval($reservationData['insurance_price']);
                    
                    $stmt = $db->prepare("
                        UPDATE reservations 
                        SET total_price = ?, step_completed = 4, status = 'pending'
                        WHERE id = ?
                    ");
                    $result = $stmt->execute([$totalPrice, $reservationId]);
                    if (!$result) {
                        throw new Exception('Erreur lors de la mise à jour de l\'étape 4');
                    }
                    break;
                    
                default:
                    echo json_encode(['success' => false, 'message' => 'Étape invalide']);
                    exit;
            }
            
            // Recalculer le prix total
            $this->recalculateTotal($reservationId);
            
            echo json_encode(['success' => true, 'reservation_id' => $reservationId, 'step' => $step]);
            
        } catch (PDOException $e) {
            error_log("Erreur saveStep: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Erreur de base de données : ' . $e->getMessage()]);
            exit;
        } catch (Exception $e) {
            error_log("Erreur saveStep: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Erreur : ' . $e->getMessage()]);
            exit;
        }
    }
    
    public function confirm() {
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
        
        if (!$this->auth->check()) {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'message' => 'Vous devez être connecté.']);
                exit;
            }
            Session::flash('error', 'Vous devez être connecté');
            header('Location: ' . APP_URL . '/connexion');
            exit;
        }
        
        $user = $this->auth->user();
        $reservationId = (int) ($_POST['reservation_id'] ?? 0);
        
        if ($reservationId <= 0) {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'message' => 'Identifiant de réservation invalide.']);
                exit;
            }
            Session::flash('error', 'Réservation invalide');
            header('Location: ' . APP_URL . '/mes-reservations');
            exit;
        }
        
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM reservations WHERE id = ? AND user_id = ?");
        $stmt->execute([$reservationId, $user['id']]);
        $reservation = $stmt->fetch();
        
        if (!$reservation) {
            if ($isAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['success' => false, 'message' => 'Réservation non trouvée.']);
                exit;
            }
            Session::flash('error', 'Réservation non trouvée');
            header('Location: ' . APP_URL . '/mes-reservations');
            exit;
        }
        
        $reference = 'CDV-' . str_pad($reservationId, 6, '0', STR_PAD_LEFT) . '-' . date('Ymd');
        
        $stmt = $db->prepare("
            UPDATE reservations 
            SET payment_method = 'bank_transfer', 
                bank_transfer_reference = ?,
                status = 'pending',
                payment_status = 'pending'
            WHERE id = ?
        ");
        $stmt->execute([$reference, $reservationId]);
        
        try {
            $this->sendReservationConfirmationEmails($reservationId, $reference, $reservation);
        } catch (Throwable $e) {
            error_log('confirm reservation email: ' . $e->getMessage());
            // La réservation est déjà enregistrée, on ne bloque pas la finalisation
        }
        
        Session::flash('success', 'Votre réservation a été enregistrée. Veuillez effectuer le virement bancaire selon les instructions.');
        header('Location: ' . APP_URL . '/mes-reservations?reservation=' . $reservationId);
        exit;
    }
    
    private function sendReservationConfirmationEmails($reservationId, $reference, $reservation) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT t.title as trip_title FROM trips t WHERE t.id = ?");
        $stmt->execute([$reservation['trip_id']]);
        $trip = $stmt->fetch(PDO::FETCH_ASSOC);
        $tripTitle = $trip['trip_title'] ?? 'Voyage #' . $reservation['trip_id'];
        $clientEmail = $reservation['passenger_email'] ?? null;
        if (!$clientEmail) {
            $stmt = $db->prepare("SELECT email FROM users WHERE id = ?");
            $stmt->execute([$reservation['user_id']]);
            $clientEmail = $stmt->fetchColumn();
        }
        try {
            require_once __DIR__ . '/../Mailer.php';
            $mailer = new Mailer();
            if ($clientEmail) {
                $mailer->sendTemplate(
                    $clientEmail,
                    'Confirmation de votre réservation - ' . $tripTitle,
                    'Réservation enregistrée',
                    [
                        'Votre réservation a bien été enregistrée.',
                        'Référence : ' . $reference,
                        'Voyage : ' . $tripTitle,
                        'Montant total : ' . number_format((float)($reservation['total_price'] ?? 0), 2, ',', ' ') . ' €',
                        'Veuillez effectuer le virement bancaire selon les instructions indiquées sur votre espace. Vous recevrez une confirmation dès réception du paiement.'
                    ],
                    'L\'équipe Copines de Voyage'
                );
            }
            if (defined('MAIL_ADMIN_EMAIL') || file_exists(__DIR__ . '/../../config/mail.php')) {
                if (!defined('MAIL_ADMIN_EMAIL')) require_once __DIR__ . '/../../config/mail.php';
                $adminBody = '<h2 style="color:#7D61D1;">Nouvelle réservation</h2>'
                    . '<p><strong>Référence :</strong> ' . htmlspecialchars($reference) . '</p>'
                    . '<p><strong>Voyage :</strong> ' . htmlspecialchars($tripTitle) . '</p>'
                    . '<p><strong>Client :</strong> ' . htmlspecialchars(trim(($reservation['passenger_first_name'] ?? '') . ' ' . ($reservation['passenger_last_name'] ?? ''))) . '</p>'
                    . '<p><strong>Email :</strong> ' . htmlspecialchars($clientEmail ?? '') . '</p>'
                    . '<p><strong>Montant :</strong> ' . number_format((float)($reservation['total_price'] ?? 0), 2, ',', ' ') . ' €</p>';
                $mailer->send(MAIL_ADMIN_EMAIL, '[Copines de Voyage] Nouvelle réservation #' . $reservationId, $adminBody);
            }
        } catch (Throwable $e) {
            error_log('Mail reservation: ' . $e->getMessage());
        }
    }
    
    private function getOrCreateDraftReservation($userId, $tripId) {
        $db = Database::getInstance()->getConnection();
        
        // Chercher une réservation en brouillon
        $stmt = $db->prepare("
            SELECT * FROM reservations 
            WHERE user_id = ? AND trip_id = ? AND status = 'draft'
            ORDER BY created_at DESC LIMIT 1
        ");
        $stmt->execute([$userId, $tripId]);
        $reservation = $stmt->fetch();
        
        if (!$reservation) {
            // Créer une nouvelle réservation en brouillon
            $trip = $this->tripModel->getById($tripId);
            if (!$trip) {
                return null;
            }
            
            $basePrice = floatval($trip['price_from']);
            $stmt = $db->prepare("
                INSERT INTO reservations (user_id, trip_id, base_price, total_price, status, step_completed)
                VALUES (?, ?, ?, ?, 'draft', 0)
            ");
            $stmt->execute([$userId, $tripId, $basePrice, $basePrice]);
            $reservationId = $db->lastInsertId();
            
            $stmt = $db->prepare("SELECT * FROM reservations WHERE id = ?");
            $stmt->execute([$reservationId]);
            $reservation = $stmt->fetch();
        } else {
            // Si la réservation existe mais n'a pas de départ sélectionné, TOUJOURS réinitialiser à 0
            // pour que l'utilisateur recommence depuis le début
            if (empty($reservation['departure_id'])) {
                $stmt = $db->prepare("
                    UPDATE reservations 
                    SET step_completed = 0
                    WHERE id = ?
                ");
                $stmt->execute([$reservation['id']]);
                $reservation['step_completed'] = 0;
            }
        }
        
        return $reservation;
    }
    
    private function getAvailableFlights($tripId) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT * FROM flights 
            WHERE trip_id = ? AND is_active = 1 AND departure_date >= CURDATE()
            ORDER BY departure_date ASC, price ASC
        ");
        $stmt->execute([$tripId]);
        return $stmt->fetchAll();
    }
    
    private function getAvailableFlightsForDepartureAndAirport($tripId, $departureId, $departureAirport) {
        $db = Database::getInstance()->getConnection();
        
        // Récupérer la date de départ
        $stmt = $db->prepare("SELECT departure_date FROM trip_departures WHERE id = ?");
        $stmt->execute([$departureId]);
        $departure = $stmt->fetch();
        
        if (!$departure) {
            return [];
        }
        
        $departureDate = $departure['departure_date'];
        
        // Récupérer les vols pour ce départ (même date) et cet aéroport
        $stmt = $db->prepare("
            SELECT * FROM flights 
            WHERE trip_id = ? 
            AND departure_date = ? 
            AND departure_airport LIKE ?
            AND is_active = 1
            ORDER BY price ASC, departure_time ASC
        ");
        $airportPattern = '%' . $departureAirport . '%';
        $stmt->execute([$tripId, $departureDate, $airportPattern]);
        return $stmt->fetchAll();
    }
    
    private function getDepartureAirports($tripId) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("
            SELECT DISTINCT departure_airport 
            FROM flights 
            WHERE trip_id = ? AND is_active = 1
            ORDER BY departure_airport
        ");
        $stmt->execute([$tripId]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    private function getDepartureAirportsForDeparture($tripId, $departureId) {
        $db = Database::getInstance()->getConnection();
        
        // Récupérer la date de départ
        $stmt = $db->prepare("SELECT departure_date FROM trip_departures WHERE id = ?");
        $stmt->execute([$departureId]);
        $departure = $stmt->fetch();
        
        if (!$departure) {
            return [];
        }
        
        $departureDate = $departure['departure_date'];
        
        // Récupérer les aéroports disponibles pour ce départ
        $stmt = $db->prepare("
            SELECT DISTINCT departure_airport 
            FROM flights 
            WHERE trip_id = ? 
            AND departure_date = ? 
            AND is_active = 1
            ORDER BY departure_airport
        ");
        $stmt->execute([$tripId, $departureDate]);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    /**
     * Vérifier si le voyage a des vols ou des excursions pour au moins un départ
     */
    private function checkIfTripHasFlightsOrExtras($tripId, $departures) {
        if (empty($departures)) {
            return false;
        }
        
        $db = Database::getInstance()->getConnection();
        
        // Vérifier s'il y a des vols pour ce voyage
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM flights WHERE trip_id = ? AND is_active = 1");
        $stmt->execute([$tripId]);
        $flightsCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        if ($flightsCount > 0) {
            return true;
        }
        
        // Vérifier s'il y a des excursions pour au moins un départ
        $tableExists = false;
        try {
            $checkTable = $db->query("SHOW TABLES LIKE 'trip_departure_extras'");
            $tableExists = $checkTable->rowCount() > 0;
        } catch (Exception $e) {
            $tableExists = false;
        }
        
        if ($tableExists) {
            $departureIds = array_column($departures, 'id');
            if (!empty($departureIds)) {
                $placeholders = implode(',', array_fill(0, count($departureIds), '?'));
                $stmt = $db->prepare("
                    SELECT COUNT(*) as count 
                    FROM trip_departure_extras 
                    WHERE trip_departure_id IN ($placeholders) AND is_active = 1
                ");
                $stmt->execute($departureIds);
                $extrasCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
                
                if ($extrasCount > 0) {
                    return true;
                }
            }
        }
        
        return false;
    }
    
    private function getTripInsurances($tripId) {
        $db = Database::getInstance()->getConnection();
        
        // Créer la table si elle n'existe pas
        $db->exec("CREATE TABLE IF NOT EXISTS trip_insurances (
            id INT AUTO_INCREMENT PRIMARY KEY,
            trip_id INT NOT NULL,
            name VARCHAR(255) NOT NULL,
            description TEXT,
            price DECIMAL(10, 2) DEFAULT 0,
            logo_url VARCHAR(255),
            features TEXT,
            is_active TINYINT(1) DEFAULT 1,
            sort_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_trip_id (trip_id),
            INDEX idx_active (is_active)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        
        $stmt = $db->prepare("
            SELECT * FROM trip_insurances 
            WHERE trip_id = ? AND is_active = 1
            ORDER BY sort_order ASC, id ASC
        ");
        $stmt->execute([$tripId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function recalculateTotal($reservationId) {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("SELECT * FROM reservations WHERE id = ?");
        $stmt->execute([$reservationId]);
        $reservation = $stmt->fetch();
        
        $total = $reservation['base_price'] + $reservation['flight_price'] + $reservation['insurance_price'] + 35; // Frais de dossier
        
        $stmt = $db->prepare("UPDATE reservations SET total_price = ? WHERE id = ?");
        $stmt->execute([$total, $reservationId]);
    }
    
    private function render($view, $data = []) {
        extract($data);
        $viewFile = __DIR__ . '/../../views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("Vue $view non trouvée");
        }
    }
}

