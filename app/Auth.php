<?php

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function register($data) {
        // Vérifier si l'email existe déjà
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$data['email']]);
        
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Cet email est déjà utilisé'];
        }
        
        // Hasher le mot de passe
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        // Insérer l'utilisateur
        $stmt = $this->db->prepare("
            INSERT INTO users (email, password, first_name, last_name, phone, birth_date, city, country)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        try {
            $stmt->execute([
                $data['email'],
                $hashedPassword,
                $data['first_name'],
                $data['last_name'],
                $data['phone'] ?? null,
                $data['birth_date'] ?? null,
                $data['city'] ?? null,
                $data['country'] ?? 'France'
            ]);
            
            $userId = $this->db->lastInsertId();
            
            // Gérer le parrainage si un code est fourni
            $hasReferralBonus = false;
            if (!empty($data['referral_code'])) {
                $hasReferralBonus = $this->processReferral($userId, $data['referral_code']);
            }
            
            // Connecter automatiquement l'utilisateur
            $this->loginUser($userId, $data['email']);
            
            return [
                'success' => true, 
                'message' => 'Inscription réussie', 
                'user_id' => $userId,
                'has_referral_bonus' => $hasReferralBonus
            ];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Erreur lors de l\'inscription'];
        }
    }
    
    private function processReferral($newUserId, $referralCode) {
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
        
        // Créer la table des parrainages si elle n'existe pas
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS referrals (
                id INT AUTO_INCREMENT PRIMARY KEY,
                referrer_id INT NOT NULL,
                referred_id INT NOT NULL,
                referral_code VARCHAR(50) NOT NULL,
                referrer_bonus_given TINYINT(1) DEFAULT 0,
                referred_bonus_given TINYINT(1) DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (referrer_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (referred_id) REFERENCES users(id) ON DELETE CASCADE
            )
        ");
        
        // Trouver le parrain (celui qui a ce code)
        $stmt = $this->db->prepare("SELECT user_id FROM user_referral_codes WHERE referral_code = ?");
        $stmt->execute([$referralCode]);
        $referrer = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($referrer && $referrer['user_id'] != $newUserId) {
            // Enregistrer le parrainage
            $stmt = $this->db->prepare("
                INSERT INTO referrals (referrer_id, referred_id, referral_code)
                VALUES (?, ?, ?)
            ");
            $stmt->execute([$referrer['user_id'], $newUserId, $referralCode]);
            
            // Créer la table des crédits si elle n'existe pas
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
            
            // Attribuer la remise de bienvenue de 35€ à la nouvelle utilisatrice
            $stmt = $this->db->prepare("
                INSERT INTO user_credits (user_id, amount, reason, expires_at)
                VALUES (?, 35.00, 'Remise de bienvenue - Parrainage', DATE_ADD(CURDATE(), INTERVAL 12 MONTH))
            ");
            $stmt->execute([$newUserId]);
            
            return true;
        }
        
        return false;
    }
    
    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? AND is_active = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $this->loginUser($user['id'], $user['email']);
            return ['success' => true, 'message' => 'Connexion réussie', 'user' => $user];
        }
        
        return ['success' => false, 'message' => 'Email ou mot de passe incorrect'];
    }
    
    private function loginUser($userId, $email) {
        Session::set('user_id', $userId);
        Session::set('user_email', $email);
        Session::set('logged_in', true);
        
        // Enregistrer la session en base
        $sessionId = session_id();
        $stmt = $this->db->prepare("
            INSERT INTO sessions (id, user_id, ip_address, user_agent)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE last_activity = CURRENT_TIMESTAMP
        ");
        $stmt->execute([
            $sessionId,
            $userId,
            $_SERVER['REMOTE_ADDR'] ?? null,
            $_SERVER['HTTP_USER_AGENT'] ?? null
        ]);
    }
    
    /**
     * Méthode publique pour connecter un utilisateur (utilisée par AdminController)
     */
    public function loginUserDirect($user) {
        if (is_array($user) && isset($user['id']) && isset($user['email'])) {
            $this->loginUser($user['id'], $user['email']);
        }
    }
    
    public function logout() {
        // Supprimer la session de la base
        $sessionId = session_id();
        $stmt = Database::getInstance()->getConnection()->prepare("DELETE FROM sessions WHERE id = ?");
        $stmt->execute([$sessionId]);
        
        Session::destroy();
    }
    
    public function check() {
        return Session::has('logged_in') && Session::get('logged_in') === true;
    }
    
    public function user() {
        if (!$this->check()) {
            return null;
        }
        
        $userId = Session::get('user_id');
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ? AND is_active = 1");
        $stmt->execute([$userId]);
        
        return $stmt->fetch();
    }
}

