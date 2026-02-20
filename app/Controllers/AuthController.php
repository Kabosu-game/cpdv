<?php

class AuthController {
    private $auth;
    
    public function __construct() {
        $this->auth = new Auth();
    }
    
    public function register() {
        // Récupérer le code de parrainage depuis l'URL
        $referralCode = $_GET['ref'] ?? Session::get('referral_code');
        if ($referralCode) {
            Session::set('referral_code', $referralCode);
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'email' => $_POST['email'] ?? '',
                'password' => $_POST['password'] ?? '',
                'first_name' => $_POST['first_name'] ?? '',
                'last_name' => $_POST['last_name'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'birth_date' => $_POST['birth_date'] ?? null,
                'city' => $_POST['city'] ?? '',
                'country' => $_POST['country'] ?? 'France',
                'referral_code' => Session::get('referral_code')
            ];
            
            // Validation
            $errors = $this->validateRegister($data);
            
            if (empty($errors)) {
                $result = $this->auth->register($data);
                
                if ($result['success']) {
                    // Supprimer le code de parrainage de la session
                    Session::forget('referral_code');
                    
                    // Email de bienvenue au client
                    $this->sendWelcomeEmail($data);
                    // Notification admin : nouveau compte
                    $this->sendAdminNewUserNotification($data);
                    
                    $message = 'Inscription réussie ! Bienvenue chez Copines de Voyage.';
                    if ($result['has_referral_bonus']) {
                        $message .= ' Vous bénéficiez d\'une remise de bienvenue de 35 € !';
                    }
                    Session::flash('success', $message);
                    
                    // Rediriger vers la réservation si un voyage était sélectionné
                    $tripId = Session::get('reservation_trip_id');
                    if ($tripId) {
                        Session::forget('reservation_trip_id');
                        header('Location: ' . APP_URL . '/reservation?trip=' . $tripId);
                    } else {
                        header('Location: ' . APP_URL . '/dashboard');
                    }
                    exit;
                } else {
                    Session::flash('error', $result['message']);
                }
            } else {
                Session::flash('errors', $errors);
            }
        }
        
        $this->render('auth/register', ['referral_code' => $referralCode]);
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if (empty($email) || empty($password)) {
                Session::flash('error', 'Veuillez remplir tous les champs');
            } else {
                $result = $this->auth->login($email, $password);
                
                if ($result['success']) {
                    Session::flash('success', 'Connexion réussie !');
                    // Rediriger vers la réservation si un voyage était sélectionné
                    $tripId = Session::get('reservation_trip_id');
                    if ($tripId) {
                        Session::forget('reservation_trip_id');
                        header('Location: ' . APP_URL . '/reservation?trip=' . $tripId);
                    } else {
                        header('Location: ' . APP_URL . '/dashboard');
                    }
                    exit;
                } else {
                    Session::flash('error', $result['message']);
                }
            }
        }
        
        $this->render('auth/login');
    }
    
    public function logout() {
        $this->auth->logout();
        Session::flash('success', 'Vous avez été déconnecté avec succès');
        header('Location: ' . APP_URL . '/');
        exit;
    }
    
    public function forgotPassword() {
        // TODO: Implémenter la réinitialisation de mot de passe
        $this->render('auth/forgot-password');
    }
    
    private function sendWelcomeEmail($data) {
        try {
            require_once __DIR__ . '/../Mailer.php';
            $mailer = new Mailer();
            $mailer->sendTemplate(
                $data['email'],
                'Bienvenue sur Copines de Voyage',
                'Bienvenue ' . $data['first_name'] . ' !',
                [
                    'Votre compte a bien été créé.',
                    'Vous pouvez dès à présent découvrir nos voyages et réserver en ligne.',
                    'À très bientôt sur copineenvoyage.com !'
                ],
                'L\'équipe Copines de Voyage'
            );
        } catch (Throwable $e) {
            error_log('Mail welcome: ' . $e->getMessage());
        }
    }
    
    private function sendAdminNewUserNotification($data) {
        try {
            if (!defined('MAIL_ADMIN_EMAIL')) {
                require_once __DIR__ . '/../../config/mail.php';
            }
            require_once __DIR__ . '/../Mailer.php';
            $mailer = new Mailer();
            $body = '<h2 style="color:#7D61D1;">Nouvelle inscription</h2><p><strong>Nom :</strong> ' . htmlspecialchars($data['first_name'] . ' ' . $data['last_name']) . '</p>'
                . '<p><strong>Email :</strong> ' . htmlspecialchars($data['email']) . '</p>'
                . '<p><strong>Téléphone :</strong> ' . htmlspecialchars($data['phone'] ?? '—') . '</p>';
            $mailer->send(MAIL_ADMIN_EMAIL, '[Copines de Voyage] Nouvelle inscription', $body);
        } catch (Throwable $e) {
            error_log('Mail admin new user: ' . $e->getMessage());
        }
    }
    
    private function validateRegister($data) {
        $errors = [];
        
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email invalide';
        }
        
        if (empty($data['password']) || strlen($data['password']) < PASSWORD_MIN_LENGTH) {
            $errors['password'] = 'Le mot de passe doit contenir au moins ' . PASSWORD_MIN_LENGTH . ' caractères';
        }
        
        if (empty($data['first_name'])) {
            $errors['first_name'] = 'Le prénom est requis';
        }
        
        if (empty($data['last_name'])) {
            $errors['last_name'] = 'Le nom est requis';
        }
        
        return $errors;
    }
    
    private function render($view, $data = []) {
        $auth = new Auth();
        $user = $auth->user();
        
        extract($data);
        
        $viewFile = __DIR__ . '/../../views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("Vue $view non trouvée");
        }
    }
}

