<?php

class ApiController {
    private $tripModel;
    private $auth;
    
    public function __construct() {
        require_once __DIR__ . '/../Models/Trip.php';
        require_once __DIR__ . '/../Database.php';
        require_once __DIR__ . '/../Auth.php';
        $this->tripModel = new Trip();
        $this->auth = new Auth();
    }
    
    public function flights() {
        header('Content-Type: application/json');
        
        $tripId = $_GET['trip_id'] ?? 0;
        $departureId = $_GET['departure_id'] ?? 0;
        $airport = $_GET['airport'] ?? '';
        
        if (!$tripId) {
            echo json_encode([]);
            exit;
        }
        
        $db = Database::getInstance()->getConnection();

        // Ordre de tri personnalisé pour les villes (utilisé par plusieurs branches)
        $cityOrder = [
            'Paris' => 1,
            'Marseille' => 2,
            'Toulouse' => 3,
            'Nice' => 4,
            'Lyon' => 5,
            'Nantes' => 6,
            'Bordeaux' => 7,
            'Genève' => 8,
            'Bruxelles' => 9,
            'Bâle-Mulhouse' => 10,
            'Bâle-Mûlhouse' => 10
        ];
        
        // Si un departure_id est fourni, récupérer la date de départ
        $departureDate = null;
        $departureDateMinus1 = null;
        $departureDateMinus2 = null;
        if ($departureId) {
            $stmt = $db->prepare("SELECT departure_date FROM trip_departures WHERE id = ?");
            $stmt->execute([$departureId]);
            $departure = $stmt->fetch();
            if ($departure) {
                $departureDate = $departure['departure_date'];
                // Les vols partent souvent la veille ou 2 jours avant le départ du voyage
                $dateObj = new DateTime($departureDate);
                $dateObj->modify('-1 day');
                $departureDateMinus1 = $dateObj->format('Y-m-d');
                $dateObj->modify('-1 day');
                $departureDateMinus2 = $dateObj->format('Y-m-d');
            }
        }
        
        // Si on demande tous les vols pour un départ (groupés par ville côté front)
        $allFlights = $_GET['all_flights'] ?? '';
        if ($departureId && $allFlights) {
            $stmt = $db->prepare("
                SELECT * FROM flights 
                WHERE trip_id = ? 
                AND (departure_date = ? OR departure_date = ? OR departure_date = ?)
                AND is_active = 1
                ORDER BY price ASC, departure_time ASC
            ");
            $stmt->execute([$tripId, $departureDate, $departureDateMinus1, $departureDateMinus2]);
            $flights = $stmt->fetchAll();
            echo json_encode($flights);
            exit;
        }
        
        // Si on demande les aéroports pour un départ
        if ($departureId && !$airport) {
            // Récupérer le prix de base du départ
            $stmt = $db->prepare("SELECT price FROM trip_departures WHERE id = ?");
            $stmt->execute([$departureId]);
            $departure = $stmt->fetch();
            $basePrice = $departure ? floatval($departure['price']) : 0;
            
            // Récupérer les aéroports avec leur prix minimum
            // Chercher les vols pour la date du départ, la veille, ou 2 jours avant (les vols partent souvent la veille)
            $stmt = $db->prepare("
                SELECT 
                    departure_airport,
                    MIN(price) as min_price
                FROM flights 
                WHERE trip_id = ? 
                AND (departure_date = ? OR departure_date = ? OR departure_date = ?)
                AND is_active = 1
                GROUP BY departure_airport
            ");
            $stmt->execute([$tripId, $departureDate, $departureDateMinus1, $departureDateMinus2]);
            $airportsData = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Si pas de vols, vérifier s'il y a des excursions
            if (empty($airportsData)) {
                // Fallback : si des prix par ville existent (même sans vols publiés), les retourner
                try {
                    $checkTable = $db->query("SHOW TABLES LIKE 'trip_departure_city_prices'");
                    $hasCityPricesTable = $checkTable->rowCount() > 0;
                } catch (Exception $e) {
                    $hasCityPricesTable = false;
                }

                if ($hasCityPricesTable) {
                    try {
                        $stmt = $db->prepare("SELECT city_name, total_price FROM trip_departure_city_prices WHERE trip_id = ? AND trip_departure_id = ? AND is_active = 1 ORDER BY total_price ASC, city_name ASC");
                        $stmt->execute([$tripId, $departureId]);
                        $cityRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        if (!empty($cityRows)) {
                            $airports = [];
                            foreach ($cityRows as $row) {
                                $cityName = $row['city_name'] ?? '';
                                if ($cityName === '') {
                                    continue;
                                }
                                $totalPrice = floatval($row['total_price'] ?? 0);
                                $airports[] = [
                                    'type' => 'city',
                                    'name' => $cityName,
                                    'value' => $cityName,
                                    'codes' => [],
                                    'price' => $totalPrice,
                                    'available' => true,
                                    'sort_order' => $cityOrder[$cityName] ?? 999
                                ];
                            }

                            usort($airports, function($a, $b) {
                                return $a['sort_order'] - $b['sort_order'];
                            });

                            echo json_encode($airports);
                            exit;
                        }
                    } catch (Exception $e) {
                        // Ignorer et continuer
                    }
                }

                // Vérifier si la table trip_departure_extras existe
                $tableExists = false;
                try {
                    $checkTable = $db->query("SHOW TABLES LIKE 'trip_departure_extras'");
                    $tableExists = $checkTable->rowCount() > 0;
                } catch (Exception $e) {
                    $tableExists = false;
                }
                
                if ($tableExists) {
                    // Récupérer les excursions pour ce départ
                    $stmt = $db->prepare("
                        SELECT id, name, description, price, max_participants
                        FROM trip_departure_extras
                        WHERE trip_departure_id = ? AND is_active = 1
                        ORDER BY sort_order, id
                    ");
                    $stmt->execute([$departureId]);
                    $extras = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (!empty($extras)) {
                        // Retourner les excursions au format similaire aux villes
                        $result = [];
                        foreach ($extras as $extra) {
                            $result[] = [
                                'type' => 'excursion',
                                'id' => $extra['id'],
                                'name' => $extra['name'],
                                'description' => $extra['description'],
                                'price' => floatval($extra['price']),
                                'max_participants' => $extra['max_participants'],
                                'available' => true
                            ];
                        }
                        echo json_encode($result);
                        exit;
                    }
                }
                
                // Pas de vols ni d'excursions
                echo json_encode([]);
                exit;
            }
            
            // Mapping code aéroport -> ville
            $airportToCity = [
                'ORY' => 'Paris',
                'CDG' => 'Paris',
                'TLS' => 'Toulouse',
                'NCE' => 'Nice',
                'GVA' => 'Genève',
                'BRU' => 'Bruxelles',
                'BSL' => 'Bâle-Mulhouse',
                'MRS' => 'Marseille',
                'LYS' => 'Lyon',
                'BOD' => 'Bordeaux',
                'NTE' => 'Nantes'
            ];
            
            // Regrouper par ville (Paris = ORY + CDG)
            $citiesData = [];
            foreach ($airportsData as $airportData) {
                $airportCode = $airportData['departure_airport'];
                $minPrice = floatval($airportData['min_price']);
                $cityName = $airportToCity[$airportCode] ?? $airportCode;
                
                if (!isset($citiesData[$cityName])) {
                    $citiesData[$cityName] = ['min_price' => $minPrice, 'codes' => []];
                } else {
                    $citiesData[$cityName]['min_price'] = min($citiesData[$cityName]['min_price'], $minPrice);
                }
                $citiesData[$cityName]['codes'][] = $airportCode;
            }
            
            // Construire la liste des villes (prix total = base + supplément)
            $airports = [];
            foreach ($citiesData as $cityName => $data) {
                $totalPrice = $basePrice + $data['min_price'];
                $airports[] = [
                    'type' => 'city',
                    'name' => $cityName,
                    'value' => $cityName,
                    'codes' => $data['codes'],
                    'price' => $totalPrice,
                    'available' => true,
                    'sort_order' => $cityOrder[$cityName] ?? 999
                ];
            }
            
            // Trier par ordre personnalisé
            usort($airports, function($a, $b) {
                return $a['sort_order'] - $b['sort_order'];
            });
            
            echo json_encode($airports);
            exit;
        }
        
        // Rechercher les vols
        if ($departureDate && $airport) {
            // Mapping ville -> codes aéroports
            $cityToAirports = [
                'Paris' => ['ORY', 'CDG'],
                'Toulouse' => ['TLS'],
                'Nice' => ['NCE'],
                'Genève' => ['GVA'],
                'Bruxelles' => ['BRU'],
                'Bâle-Mulhouse' => ['BSL'],
                'Marseille' => ['MRS'],
                'Lyon' => ['LYS'],
                'Bordeaux' => ['BOD'],
                'Nantes' => ['NTE']
            ];
            
            // Si c'est un nom de ville, chercher tous les aéroports de cette ville
            if (isset($cityToAirports[$airport])) {
                $codes = $cityToAirports[$airport];
                $placeholders = implode(',', array_fill(0, count($codes), '?'));
                $stmt = $db->prepare("
                    SELECT * FROM flights 
                    WHERE trip_id = ? 
                    AND (departure_date = ? OR departure_date = ? OR departure_date = ?)
                    AND departure_airport IN ($placeholders)
                    AND is_active = 1
                    ORDER BY price ASC, departure_time ASC
                ");
                $params = array_merge([$tripId, $departureDate, $departureDateMinus1, $departureDateMinus2], $codes);
                $stmt->execute($params);
            } else {
                // Sinon chercher par code aéroport
                $stmt = $db->prepare("
                    SELECT * FROM flights 
                    WHERE trip_id = ? 
                    AND (departure_date = ? OR departure_date = ? OR departure_date = ?)
                    AND departure_airport LIKE ?
                    AND is_active = 1
                    ORDER BY price ASC, departure_time ASC
                ");
                $searchPattern = '%' . $airport . '%';
                $stmt->execute([$tripId, $departureDate, $departureDateMinus1, $departureDateMinus2, $searchPattern]);
            }
        } else if ($departureDate && !$airport) {
            // Tous les vols pour un départ (toutes villes)
            $stmt = $db->prepare("
                SELECT * FROM flights 
                WHERE trip_id = ? 
                AND (departure_date = ? OR departure_date = ? OR departure_date = ?)
                AND is_active = 1
                ORDER BY price ASC, departure_time ASC
            ");
            $stmt->execute([$tripId, $departureDate, $departureDateMinus1, $departureDateMinus2]);
        } else if ($airport) {
            // Vols pour un aéroport (ancien comportement)
            $stmt = $db->prepare("
                SELECT * FROM flights 
                WHERE trip_id = ? 
                AND (departure_airport LIKE ? OR departure_airport = ?)
                AND is_active = 1 
                AND departure_date >= CURDATE()
                AND available_seats > 0
                ORDER BY departure_date ASC, price ASC
            ");
            $searchPattern = '%' . $airport . '%';
            $stmt->execute([$tripId, $searchPattern, $airport]);
        } else {
            echo json_encode([]);
            exit;
        }
        
        $flights = $stmt->fetchAll();
        echo json_encode($flights);
    }
    
    public function toggleFavorite() {
        header('Content-Type: application/json');
        
        if (!$this->auth->check()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Vous devez être connecté pour ajouter aux favoris']);
            exit;
        }
        
        $user = $this->auth->user();
        $tripId = intval($_POST['trip_id'] ?? $_GET['trip_id'] ?? 0);
        
        if (!$tripId) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'ID de voyage manquant']);
            exit;
        }
        
        $db = Database::getInstance()->getConnection();
        
        // Vérifier si le voyage existe
        $stmt = $db->prepare("SELECT id FROM trips WHERE id = ? AND is_active = 1");
        $stmt->execute([$tripId]);
        if (!$stmt->fetch()) {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Voyage introuvable']);
            exit;
        }
        
        // Vérifier si déjà en favoris
        $stmt = $db->prepare("SELECT id FROM favorites WHERE user_id = ? AND trip_id = ?");
        $stmt->execute([$user['id'], $tripId]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Retirer des favoris
            $stmt = $db->prepare("DELETE FROM favorites WHERE user_id = ? AND trip_id = ?");
            $stmt->execute([$user['id'], $tripId]);
            echo json_encode(['success' => true, 'is_favorite' => false, 'message' => 'Retiré des favoris']);
        } else {
            // Ajouter aux favoris
            $stmt = $db->prepare("INSERT INTO favorites (user_id, trip_id) VALUES (?, ?)");
            $stmt->execute([$user['id'], $tripId]);
            echo json_encode(['success' => true, 'is_favorite' => true, 'message' => 'Ajouté aux favoris']);
        }
    }
    
    public function favorites() {
        header('Content-Type: application/json');
        
        if (!$this->auth->check()) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Non authentifié']);
            exit;
        }
        
        $user = $this->auth->user();
        $tripId = intval($_GET['trip_id'] ?? 0);
        
        $db = Database::getInstance()->getConnection();
        
        if ($tripId) {
            // Vérifier si un voyage spécifique est en favoris
            $stmt = $db->prepare("SELECT id FROM favorites WHERE user_id = ? AND trip_id = ?");
            $stmt->execute([$user['id'], $tripId]);
            $isFavorite = $stmt->fetch() !== false;
            echo json_encode(['is_favorite' => $isFavorite]);
            return;
        } else {
            // Récupérer tous les favoris de l'utilisateur
            $stmt = $db->prepare("
                SELECT f.*, t.title, t.slug, t.image_url, t.price_from, t.destination
                FROM favorites f
                JOIN trips t ON f.trip_id = t.id
                WHERE f.user_id = ?
                ORDER BY f.created_at DESC
            ");
            $stmt->execute([$user['id']]);
            $favorites = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($favorites);
            return;
        }
    }
    
    public function searchCountries() {
        $query = $_GET['q'] ?? '';
        $db = Database::getInstance()->getConnection();
        
        $countries = [];
        
        try {
            // D'abord, essayer de récupérer depuis la table countries
            if (!empty($query)) {
                $stmt = $db->prepare("
                    SELECT DISTINCT co.name as country
                    FROM countries co
                    INNER JOIN continents c ON co.continent_id = c.id
                    WHERE co.name LIKE ? AND co.name IS NOT NULL AND co.name != ''
                    ORDER BY co.name ASC
                    LIMIT 10
                ");
                $searchPattern = '%' . $query . '%';
                $stmt->execute([$searchPattern]);
                $countries = $stmt->fetchAll(PDO::FETCH_COLUMN);
            } else {
                // Si pas de recherche, retourner tous les pays (limité à 50)
                $stmt = $db->query("
                    SELECT DISTINCT co.name as country
                    FROM countries co
                    WHERE co.name IS NOT NULL AND co.name != ''
                    ORDER BY co.name ASC
                    LIMIT 50
                ");
                $countries = $stmt->fetchAll(PDO::FETCH_COLUMN);
            }
            
            // Si aucun résultat dans la table countries, chercher dans trips
            if (empty($countries)) {
                if (!empty($query)) {
                    $stmt = $db->prepare("
                        SELECT DISTINCT country
                        FROM trips
                        WHERE country LIKE ? AND country IS NOT NULL AND country != '' AND is_active = 1
                        ORDER BY country ASC
                        LIMIT 10
                    ");
                    $searchPattern = '%' . $query . '%';
                    $stmt->execute([$searchPattern]);
                    $countries = $stmt->fetchAll(PDO::FETCH_COLUMN);
                } else {
                    $stmt = $db->query("
                        SELECT DISTINCT country
                        FROM trips
                        WHERE country IS NOT NULL AND country != '' AND is_active = 1
                        ORDER BY country ASC
                        LIMIT 50
                    ");
                    $countries = $stmt->fetchAll(PDO::FETCH_COLUMN);
                }
            }
            
            // Si toujours aucun résultat, utiliser la structure par défaut
            if (empty($countries)) {
                $defaultCountries = [
                    'Afrique du Sud', 'Île Maurice, Rodrigues', 'Kenya', 'Madagascar', 'Maroc', 'Namibie', 'Réunion', 'Sénégal', 'Tanzanie', 'Tunisie', 'Zanzibar',
                    'Bolivie', 'Brésil', 'Colombie', 'Costa Rica', 'Cuba', 'États-Unis', 'Guadeloupe', 'Mexique', 'République Dominicaine',
                    'Cambodge', 'Corée du Sud', 'Inde', 'Indonésie', 'Japon', 'Maldives', 'Mongolie', 'Ouzbékistan', 'Sri Lanka', 'Thaïlande', 'Vietnam',
                    'Albanie', 'Espagne', 'Estonie', 'Finlande', 'France', 'Grèce', 'Hongrie', 'Islande', 'Italie', 'Lettonie', 'Madère', 'Norvège', 'Portugal', 'Suède',
                    'Égypte', 'Jordanie', 'Oman',
                    'Polynésie française'
                ];
                
                if (!empty($query)) {
                    $queryLower = mb_strtolower($query, 'UTF-8');
                    $countries = array_filter($defaultCountries, function($country) use ($queryLower) {
                        return mb_stripos($country, $queryLower, 0, 'UTF-8') !== false;
                    });
                    $countries = array_slice($countries, 0, 10);
                } else {
                    $countries = array_slice($defaultCountries, 0, 50);
                }
            }
            
            echo json_encode(['countries' => array_values($countries)]);
        } catch (PDOException $e) {
            error_log("Erreur API countries: " . $e->getMessage());
            echo json_encode(['countries' => []]);
        }
    }
}

