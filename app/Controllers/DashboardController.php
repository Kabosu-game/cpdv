<?php

class DashboardController {
    private $auth;
    private $db;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function index() {
        $user = $this->auth->user();
        
        // Statistiques de l'utilisateur
        $stats = [
            'reservations' => $this->getReservationsCount($user['id']),
            'favorites' => $this->getFavoritesCount($user['id']),
            'discussions' => $this->getDiscussionsCount($user['id']),
            'upcoming_trips' => $this->getUpcomingTripsCount($user['id'])
        ];
        
        // Dernières réservations
        $recentReservations = $this->getRecentReservations($user['id'], 5);
        
        $this->render('dashboard/index', [
            'user' => $user,
            'stats' => $stats,
            'recent_reservations' => $recentReservations
        ]);
    }
    
    public function profile() {
        $user = $this->auth->user();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->updateProfile($user['id']);
        }
        
        $this->render('dashboard/profile', ['user' => $user]);
    }
    
    public function myTrips() {
        $user = $this->auth->user();
        $reservations = $this->getAllReservations($user['id']);
        
        $this->render('dashboard/my-trips', [
            'user' => $user,
            'reservations' => $reservations
        ]);
    }
    
    public function favorites() {
        $user = $this->auth->user();
        $favorites = $this->getFavorites($user['id']);
        
        $this->render('dashboard/favorites', [
            'user' => $user,
            'favorites' => $favorites
        ]);
    }
    
    public function discussions() {
        $user = $this->auth->user();
        $discussions = $this->getDiscussions($user['id']);
        
        $this->render('dashboard/discussions', [
            'user' => $user,
            'discussions' => $discussions
        ]);
    }
    
    public function reservations() {
        $user = $this->auth->user();
        $reservations = $this->getAllReservations($user['id']);
        
        $this->render('dashboard/reservations', [
            'user' => $user,
            'reservations' => $reservations
        ]);
    }
    
    public function reservationDetails() {
        $user = $this->auth->user();
        // Accepter soit 'id' soit 'reservation' comme paramètre
        $reservationId = $_GET['id'] ?? $_GET['reservation'] ?? 0;
        
        if (!$reservationId) {
            Session::flash('error', 'Réservation introuvable');
            header('Location: ' . APP_URL . '/mes-reservations');
            exit;
        }
        
        // Récupérer la réservation avec les détails du voyage
        $stmt = $this->db->prepare("
            SELECT r.*, 
                   t.title as trip_title, t.slug as trip_slug, t.destination, 
                   t.duration_days, t.image_url, t.description as trip_description,
                   COALESCE(td.departure_date, r.reservation_date) as departure_date, 
                   td.return_date, 
                   td.price as departure_price,
                   f.airline, f.flight_number, 
                   COALESCE(f.departure_airport, r.departure_airport) as departure_airport, 
                   f.arrival_airport,
                   f.departure_date as flight_departure_date, 
                   f.return_date as flight_return_date,
                   f.departure_time, f.arrival_time, 
                   COALESCE(f.price, r.flight_price, 0) as flight_price
            FROM reservations r
            LEFT JOIN trips t ON r.trip_id = t.id
            LEFT JOIN trip_departures td ON r.departure_id = td.id
            LEFT JOIN flights f ON r.flight_id = f.id
            WHERE r.id = ? AND r.user_id = ?
        ");
        $stmt->execute([$reservationId, $user['id']]);
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$reservation) {
            Session::flash('error', 'Réservation introuvable ou vous n\'avez pas l\'autorisation de la consulter');
            header('Location: ' . APP_URL . '/mes-reservations');
            exit;
        }
        
        // Récupérer les informations de paiement depuis les settings
        require_once __DIR__ . '/../Models/Setting.php';
        $settingModel = new Setting();
        $paymentSettings = [
            'bank_beneficiary' => $settingModel->get('bank_name', 'Copines de Voyage'),
            'bank_iban' => $settingModel->get('bank_iban', ''),
            'bank_bic' => $settingModel->get('bank_bic', ''),
            'payment_instructions' => $settingModel->get('payment_instructions', 'Votre réservation sera confirmée dès réception du virement. Vous recevrez un email de confirmation.')
        ];
        
        $this->render('dashboard/reservation-details', [
            'user' => $user,
            'reservation' => $reservation,
            'payment_settings' => $paymentSettings
        ]);
    }
    
    public function settings() {
        $user = $this->auth->user();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->updateSettings($user['id']);
        }
        
        $this->render('dashboard/settings', ['user' => $user]);
    }
    
    public function alerts() {
        $user = $this->auth->user();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleAlertAction($user['id']);
        }
        
        $alerts = $this->getAlerts($user['id']);
        
        $this->render('dashboard/alerts', [
            'user' => $user,
            'alerts' => $alerts
        ]);
    }
    
    public function credits() {
        $user = $this->auth->user();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleCreditAction($user['id']);
        }
        
        $credits = $this->getCredits($user['id']);
        $transactions = $this->getCreditTransactions($user['id']);
        
        $this->render('dashboard/credits', [
            'user' => $user,
            'credits' => $credits,
            'transactions' => $transactions
        ]);
    }
    
    public function giftCards() {
        $user = $this->auth->user();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleGiftCardAction($user['id']);
        }
        
        $giftCards = $this->getGiftCards($user['id']);
        
        $this->render('dashboard/gift-cards', [
            'user' => $user,
            'giftCards' => $giftCards
        ]);
    }
    
    public function inviteFriends() {
        $user = $this->auth->user();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->sendInvitations($user['id']);
        }
        
        $invitations = $this->getInvitations($user['id']);
        $referralCode = $this->getOrCreateReferralCode($user['id']);
        $referralLink = APP_URL . '/inscription?ref=' . $referralCode;
        
        $this->render('dashboard/invite-friends', [
            'user' => $user,
            'invitations' => $invitations,
            'referralCode' => $referralCode,
            'referralLink' => $referralLink
        ]);
    }
    
    private function getReservationsCount($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM reservations WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch()['count'];
    }
    
    private function getFavoritesCount($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM favorites WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch()['count'];
    }
    
    private function getDiscussionsCount($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM discussions WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch()['count'];
    }
    
    private function getUpcomingTripsCount($userId) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM reservations 
            WHERE user_id = ? AND status = 'confirmed' AND reservation_date >= CURDATE()
        ");
        $stmt->execute([$userId]);
        return $stmt->fetch()['count'];
    }
    
    private function getRecentReservations($userId, $limit = 5) {
        $stmt = $this->db->prepare("
            SELECT * FROM reservations 
            WHERE user_id = ? 
            ORDER BY created_at DESC 
            LIMIT ?
        ");
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll();
    }
    
    private function getAllReservations($userId) {
        $stmt = $this->db->prepare("
            SELECT r.*, 
                   t.title as trip_title, t.slug as trip_slug,
                   td.departure_date, td.return_date
            FROM reservations r
            LEFT JOIN trips t ON r.trip_id = t.id
            LEFT JOIN trip_departures td ON r.departure_id = td.id
            WHERE r.user_id = ? 
            ORDER BY COALESCE(r.reservation_date, r.created_at) DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function getFavorites($userId) {
        $stmt = $this->db->prepare("
            SELECT f.*, f.created_at as favorited_at,
                   t.title as trip_title, t.slug as trip_slug, t.image_url, 
                   t.price_from, t.destination, t.duration_days, t.rating, t.travelers_count
            FROM favorites f
            INNER JOIN trips t ON f.trip_id = t.id
            WHERE f.user_id = ? AND t.is_active = 1
            ORDER BY f.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function getDiscussions($userId) {
        $stmt = $this->db->prepare("
            SELECT d.*, u.first_name, u.last_name
            FROM discussions d
            JOIN users u ON d.user_id = u.id
            WHERE d.user_id = ?
            ORDER BY d.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    private function updateProfile($userId) {
        $data = [
            'first_name' => $_POST['first_name'] ?? '',
            'last_name' => $_POST['last_name'] ?? '',
            'phone' => $_POST['phone'] ?? null,
            'birth_date' => $_POST['birth_date'] ?? null,
            'city' => $_POST['city'] ?? null,
            'country' => $_POST['country'] ?? 'France',
            'bio' => $_POST['bio'] ?? null
        ];
        
        // Gestion de l'upload d'avatar
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $avatarPath = $this->handleAvatarUpload($userId);
            if ($avatarPath) {
                $data['avatar'] = $avatarPath;
            }
        }
        
        $sql = "UPDATE users SET first_name = ?, last_name = ?, phone = ?, birth_date = ?, city = ?, country = ?, bio = ?";
        $params = [
            $data['first_name'],
            $data['last_name'],
            $data['phone'],
            $data['birth_date'],
            $data['city'],
            $data['country'],
            $data['bio']
        ];
        
        if (isset($data['avatar'])) {
            $sql .= ", avatar = ?";
            $params[] = $data['avatar'];
        }
        
        $sql .= ", updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $params[] = $userId;
        
        $stmt = $this->db->prepare($sql);
        
        if ($stmt->execute($params)) {
            Session::flash('success', 'Profil mis à jour avec succès');
        } else {
            Session::flash('error', 'Erreur lors de la mise à jour du profil');
        }
        
        header('Location: ' . APP_URL . '/mon-profil');
        exit;
    }
    
    private function handleAvatarUpload($userId) {
        $uploadDir = __DIR__ . '/../../uploads/avatars/';
        
        // Créer le dossier s'il n'existe pas
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $file = $_FILES['avatar'];
        $fileName = $file['name'];
        $fileTmp = $file['tmp_name'];
        $fileSize = $file['size'];
        $fileError = $file['error'];
        
        // Vérifications de sécurité
        if ($fileError !== UPLOAD_ERR_OK) {
            return false;
        }
        
        if ($fileSize > 2 * 1024 * 1024) { // 2MB max
            return false;
        }
        
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $fileType = mime_content_type($fileTmp);
        if (!in_array($fileType, $allowedTypes)) {
            return false;
        }
        
        // Générer un nom de fichier unique
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFileName = 'avatar_' . $userId . '_' . time() . '.' . $extension;
        $destination = $uploadDir . $newFileName;
        
        // Supprimer l'ancien avatar s'il existe
        $oldAvatar = $this->getCurrentAvatar($userId);
        if ($oldAvatar && file_exists($uploadDir . $oldAvatar)) {
            unlink($uploadDir . $oldAvatar);
        }
        
        // Déplacer le fichier
        if (move_uploaded_file($fileTmp, $destination)) {
            return $newFileName;
        }
        
        return false;
    }
    
    private function getCurrentAvatar($userId) {
        $stmt = $this->db->prepare("SELECT avatar FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['avatar'] : null;
    }
    
    private function updateSettings($userId) {
        // TODO: Implémenter la mise à jour des paramètres (changement de mot de passe, etc.)
        Session::flash('success', 'Paramètres mis à jour avec succès');
        header('Location: ' . APP_URL . '/parametres');
        exit;
    }
    
    private function getAlerts($userId) {
        // Créer la table si elle n'existe pas
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS user_alerts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                trip_id INT,
                destination VARCHAR(255),
                price_max DECIMAL(10,2),
                departure_date DATE,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE
            )
        ");
        
        $stmt = $this->db->prepare("
            SELECT a.*, t.title as trip_title, t.slug as trip_slug
            FROM user_alerts a
            LEFT JOIN trips t ON a.trip_id = t.id
            WHERE a.user_id = ?
            ORDER BY a.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function handleAlertAction($userId) {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'create') {
            $stmt = $this->db->prepare("
                INSERT INTO user_alerts (user_id, trip_id, destination, price_max, departure_date)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $userId,
                $_POST['trip_id'] ?? null,
                $_POST['destination'] ?? null,
                $_POST['price_max'] ?? null,
                $_POST['departure_date'] ?? null
            ]);
            Session::flash('success', 'Alerte créée avec succès');
        } elseif ($action === 'delete') {
            $alertId = $_POST['alert_id'] ?? 0;
            $stmt = $this->db->prepare("DELETE FROM user_alerts WHERE id = ? AND user_id = ?");
            $stmt->execute([$alertId, $userId]);
            Session::flash('success', 'Alerte supprimée avec succès');
        } elseif ($action === 'toggle') {
            $alertId = $_POST['alert_id'] ?? 0;
            $stmt = $this->db->prepare("UPDATE user_alerts SET is_active = NOT is_active WHERE id = ? AND user_id = ?");
            $stmt->execute([$alertId, $userId]);
            Session::flash('success', 'Alerte mise à jour');
        }
        
        header('Location: ' . APP_URL . '/mes-alertes');
        exit;
    }
    
    private function getCredits($userId) {
        // Créer la table si elle n'existe pas
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS user_credits (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                amount DECIMAL(10,2) DEFAULT 0.00,
                reason VARCHAR(255),
                expires_at DATE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )
        ");
        
        $stmt = $this->db->prepare("
            SELECT SUM(amount) as total_credits
            FROM user_credits
            WHERE user_id = ? AND (expires_at IS NULL OR expires_at >= CURDATE())
        ");
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total_credits'] ?? 0;
    }
    
    private function getCreditTransactions($userId) {
        $stmt = $this->db->prepare("
            SELECT * FROM user_credits
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT 50
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function handleCreditAction($userId) {
        // Pour l'instant, juste un placeholder
        Session::flash('info', 'Fonctionnalité en cours de développement');
        header('Location: ' . APP_URL . '/mes-avoirs');
        exit;
    }
    
    private function getGiftCards($userId) {
        // Créer la table si elle n'existe pas
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS gift_cards (
                id INT AUTO_INCREMENT PRIMARY KEY,
                code VARCHAR(50) UNIQUE NOT NULL,
                user_id INT,
                amount DECIMAL(10,2) NOT NULL,
                remaining_amount DECIMAL(10,2) NOT NULL,
                purchased_by INT,
                message TEXT,
                expires_at DATE,
                is_used TINYINT(1) DEFAULT 0,
                used_at TIMESTAMP NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
                FOREIGN KEY (purchased_by) REFERENCES users(id) ON DELETE SET NULL
            )
        ");
        
        $stmt = $this->db->prepare("
            SELECT * FROM gift_cards
            WHERE user_id = ? OR purchased_by = ?
            ORDER BY created_at DESC
        ");
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function handleGiftCardAction($userId) {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'purchase') {
            $amount = floatval($_POST['amount'] ?? 0);
            $code = 'GC' . strtoupper(uniqid());
            
            $stmt = $this->db->prepare("
                INSERT INTO gift_cards (code, amount, remaining_amount, purchased_by, message, expires_at)
                VALUES (?, ?, ?, ?, ?, DATE_ADD(CURDATE(), INTERVAL 1 YEAR))
            ");
            $stmt->execute([
                $code,
                $amount,
                $amount,
                $userId,
                $_POST['message'] ?? null
            ]);
            
            Session::flash('success', 'Carte cadeau achetée avec succès. Code: ' . $code);
        } elseif ($action === 'apply') {
            $code = $_POST['code'] ?? '';
            $stmt = $this->db->prepare("
                SELECT * FROM gift_cards
                WHERE code = ? AND is_used = 0 AND (expires_at IS NULL OR expires_at >= CURDATE())
            ");
            $stmt->execute([$code]);
            $giftCard = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($giftCard) {
                $updateStmt = $this->db->prepare("
                    UPDATE gift_cards SET user_id = ? WHERE id = ?
                ");
                $updateStmt->execute([$userId, $giftCard['id']]);
                Session::flash('success', 'Carte cadeau appliquée avec succès');
            } else {
                Session::flash('error', 'Code de carte cadeau invalide ou expiré');
            }
        }
        
        header('Location: ' . APP_URL . '/mes-cartes-cadeaux');
        exit;
    }
    
    private function getInvitations($userId) {
        // Créer la table si elle n'existe pas
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS user_invitations (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                email VARCHAR(255) NOT NULL,
                token VARCHAR(100) UNIQUE NOT NULL,
                invited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                registered_at TIMESTAMP NULL,
                registered_user_id INT,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (registered_user_id) REFERENCES users(id) ON DELETE SET NULL
            )
        ");
        
        $stmt = $this->db->prepare("
            SELECT * FROM user_invitations
            WHERE user_id = ?
            ORDER BY invited_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function getOrCreateReferralCode($userId) {
        // Créer la table si elle n'existe pas
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS user_referral_codes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL UNIQUE,
                referral_code VARCHAR(50) UNIQUE NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )
        ");
        
        // Récupérer ou créer le code de parrainage
        $stmt = $this->db->prepare("SELECT referral_code FROM user_referral_codes WHERE user_id = ?");
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            return $result['referral_code'];
        } else {
            // Générer un code unique
            $code = 'REF' . strtoupper(substr(md5($userId . time()), 0, 8));
            
            // S'assurer que le code est unique
            $checkStmt = $this->db->prepare("SELECT id FROM user_referral_codes WHERE referral_code = ?");
            $checkStmt->execute([$code]);
            while ($checkStmt->fetch()) {
                $code = 'REF' . strtoupper(substr(md5($userId . time() . rand()), 0, 8));
                $checkStmt->execute([$code]);
            }
            
            $insertStmt = $this->db->prepare("INSERT INTO user_referral_codes (user_id, referral_code) VALUES (?, ?)");
            $insertStmt->execute([$userId, $code]);
            
            return $code;
        }
    }
    
    private function sendInvitations($userId) {
        $emails = $_POST['emails'] ?? '';
        $emailsArray = array_filter(array_map('trim', explode(',', $emails)));
        
        if (empty($emailsArray)) {
            Session::flash('error', 'Veuillez entrer au moins une adresse email');
            header('Location: ' . APP_URL . '/inviter-mes-amies');
            exit;
        }
        
        $user = $this->auth->user();
        $referralCode = $this->getOrCreateReferralCode($userId);
        $referralLink = APP_URL . '/inscription?ref=' . $referralCode;
        $sent = 0;
        
        foreach ($emailsArray as $email) {
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $token = bin2hex(random_bytes(32));
                
                $stmt = $this->db->prepare("
                    INSERT INTO user_invitations (user_id, email, token)
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([$userId, $email, $token]);
                
                // Ici, vous pourriez envoyer un email avec le lien d'invitation
                // $invitationLink = APP_URL . '/inscription?invite=' . $token . '&ref=' . $referralCode;
                // mail($email, 'Invitation Copines de Voyage', ...);
                
                $sent++;
            }
        }
        
        if ($sent > 0) {
            Session::flash('success', $sent . ' invitation(s) envoyée(s) avec succès');
        } else {
            Session::flash('error', 'Aucune adresse email valide');
        }
        
        header('Location: ' . APP_URL . '/inviter-mes-amies');
        exit;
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

