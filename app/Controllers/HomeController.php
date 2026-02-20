<?php

class HomeController {
    private function requireSession() {
        require_once __DIR__ . '/../Session.php';
    }
    
    public function index() {
        require_once __DIR__ . '/../Models/Trip.php';
        require_once __DIR__ . '/../Models/Category.php';
        
        $tripModel = new Trip();
        $categoryModel = new Category();
        
        // Récupérer les best-sellers (featured ou les plus populaires)
        $bestSellers = $tripModel->getFeatured(3);
        // Si pas assez de featured, compléter avec les plus populaires
        if (count($bestSellers) < 3) {
            $bestSellers = $tripModel->getBestSellers(3);
        }
        
        // Récupérer les voyages récemment réservés ou les derniers ajoutés
        $recentReservations = $tripModel->getRecentReservations(10);
        
        // Récupérer les catégories
        $categories = $categoryModel->getAll();
        
        $this->render('home/index', [
            'best_sellers' => $bestSellers,
            'recent_reservations' => $recentReservations,
            'categories' => $categories
        ]);
    }
    
    private function render($view, $data = []) {
        extract($data);
        $viewFile = __DIR__ . '/../../views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            // Fallback vers index.html si la vue n'existe pas
            require_once __DIR__ . '/../../index.html';
        }
    }
    
    public function about() {
        $this->render('home/about', []);
    }
    
    public function contact() {
        // Gérer l'envoi du formulaire de contact si POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requireSession();
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $subject = trim($_POST['subject'] ?? '');
            $message = trim($_POST['message'] ?? '');
            $subjects = ['info' => 'Demande d\'information', 'reservation' => 'Réservation', 'annulation' => 'Annulation', 'autre' => 'Autre'];
            $subjectLabel = $subjects[$subject] ?? $subject;
            if ($email && $name && $message) {
                $this->sendContactEmails($name, $email, $phone, $subjectLabel, $message);
            }
            Session::flash('success', 'Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.');
            header('Location: ' . APP_URL . '/contact');
            exit;
        }
        
        $this->render('home/contact', ['currentPage' => 'contact']);
    }
    
    private function sendContactEmails($name, $email, $phone, $subjectLabel, $message) {
        try {
            require_once __DIR__ . '/../Mailer.php';
            $mailer = new Mailer();
            $mailer->sendTemplate(
                $email,
                'Nous avons bien reçu votre message - Copines de Voyage',
                'Message reçu',
                [
                    'Bonjour ' . $name . ',',
                    'Nous avons bien reçu votre message concernant : ' . $subjectLabel . '.',
                    'Nous vous répondrons dans les plus brefs délais.',
                    'L\'équipe Copines de Voyage'
                ],
                ''
            );
            if (defined('MAIL_ADMIN_EMAIL') || file_exists(__DIR__ . '/../../config/mail.php')) {
                if (!defined('MAIL_ADMIN_EMAIL')) require_once __DIR__ . '/../../config/mail.php';
                $adminBody = '<h2 style="color:#7D61D1;">Nouveau message de contact</h2>'
                    . '<p><strong>De :</strong> ' . htmlspecialchars($name) . ' &lt;' . htmlspecialchars($email) . '&gt;</p>'
                    . '<p><strong>Téléphone :</strong> ' . htmlspecialchars($phone ?: '—') . '</p>'
                    . '<p><strong>Sujet :</strong> ' . htmlspecialchars($subjectLabel) . '</p>'
                    . '<p><strong>Message :</strong></p><p>' . nl2br(htmlspecialchars($message)) . '</p>';
                $mailer->send(MAIL_ADMIN_EMAIL, '[Copines de Voyage] Contact : ' . $subjectLabel . ' - ' . $name, $adminBody);
            }
        } catch (Throwable $e) {
            error_log('Mail contact: ' . $e->getMessage());
        }
    }
    
    public function conditionsGenerales() {
        $this->render('home/conditions-generales', []);
    }
    
    public function charte() {
        $this->render('home/charte', []);
    }
    
    public function faq() {
        $this->render('home/faq', []);
    }
    
    public function politiqueConfidentialite() {
        $this->render('home/politique-confidentialite', []);
    }
    
    public function conditionsParrainage() {
        $this->render('home/conditions-parrainage', []);
    }
}

