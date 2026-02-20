<?php

require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/../Session.php';

class DiscussionsController {
    private $auth;
    private $db;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Affiche les discussions pour un voyage et une date de départ spécifiques
     */
    public function show() {
        if (!$this->auth->check()) {
            Session::flash('error', 'Vous devez être connecté pour accéder aux discussions');
            header('Location: ' . APP_URL . '/connexion');
            exit;
        }
        
        $user = $this->auth->user();
        $tripId = $_GET['trip_id'] ?? 0;
        $departureId = $_GET['departure_id'] ?? null;
        
        if (!$tripId) {
            Session::flash('error', 'Voyage introuvable');
            header('Location: ' . APP_URL . '/destinations');
            exit;
        }
        
        // Récupérer les informations du voyage
        require_once __DIR__ . '/../Models/Trip.php';
        $tripModel = new Trip();
        $trip = $tripModel->getById($tripId);
        
        if (!$trip) {
            Session::flash('error', 'Voyage introuvable');
            header('Location: ' . APP_URL . '/destinations');
            exit;
        }
        
        // Récupérer les dates de départ si departure_id est fourni
        $departure = null;
        if ($departureId) {
            $stmt = $this->db->prepare("SELECT * FROM trip_departures WHERE id = ? AND trip_id = ?");
            $stmt->execute([$departureId, $tripId]);
            $departure = $stmt->fetch();
        }
        
        // Récupérer tous les messages pour ce voyage/départ
        $messages = $this->getMessages($tripId, $departureId);
        
        // Gérer l'envoi d'un nouveau message
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['message'])) {
            $this->postMessage($user['id'], $tripId, $departureId, $_POST['message']);
            header('Location: ' . APP_URL . '/discussions?trip_id=' . $tripId . ($departureId ? '&departure_id=' . $departureId : ''));
            exit;
        }
        
        $this->render('discussions/show', [
            'user' => $user,
            'trip' => $trip,
            'departure' => $departure,
            'messages' => $messages
        ]);
    }
    
    /**
     * Récupère tous les messages pour un voyage/départ
     */
    private function getMessages($tripId, $departureId = null) {
        if ($departureId) {
            $stmt = $this->db->prepare("
                SELECT d.*, u.first_name, u.last_name, u.email, u.avatar
                FROM discussions d
                JOIN users u ON d.user_id = u.id
                WHERE d.trip_id = ? AND d.departure_id = ?
                ORDER BY d.created_at ASC
            ");
            $stmt->execute([$tripId, $departureId]);
        } else {
            $stmt = $this->db->prepare("
                SELECT d.*, u.first_name, u.last_name, u.email, u.avatar
                FROM discussions d
                JOIN users u ON d.user_id = u.id
                WHERE d.trip_id = ? AND d.departure_id IS NULL
                ORDER BY d.created_at ASC
            ");
            $stmt->execute([$tripId]);
        }
        return $stmt->fetchAll();
    }
    
    /**
     * Poste un nouveau message
     */
    private function postMessage($userId, $tripId, $departureId, $message) {
        $message = trim($message);
        
        if (empty($message)) {
            Session::flash('error', 'Le message ne peut pas être vide');
            return;
        }
        
        $stmt = $this->db->prepare("
            INSERT INTO discussions (trip_id, departure_id, user_id, message)
            VALUES (?, ?, ?, ?)
        ");
        
        $stmt->execute([$tripId, $departureId, $userId, $message]);
        
        Session::flash('success', 'Votre message a été envoyé !');
    }
    
    /**
     * Liste toutes les discussions de l'utilisateur (groupées par voyage/départ)
     */
    public function index() {
        if (!$this->auth->check()) {
            Session::flash('error', 'Vous devez être connecté pour accéder aux discussions');
            header('Location: ' . APP_URL . '/connexion');
            exit;
        }
        
        $user = $this->auth->user();
        $discussions = $this->getUserDiscussions($user['id']);
        
        $this->render('discussions/index', [
            'user' => $user,
            'discussions' => $discussions
        ]);
    }
    
    /**
     * Récupère toutes les discussions de l'utilisateur groupées par voyage/départ
     */
    private function getUserDiscussions($userId) {
        $stmt = $this->db->prepare("
            SELECT 
                d.trip_id,
                d.departure_id,
                t.title as trip_title,
                t.slug as trip_slug,
                t.destination,
                t.image_url,
                td.departure_date,
                COUNT(DISTINCT d.id) as message_count,
                MAX(d.created_at) as last_message_date
            FROM discussions d
            INNER JOIN trips t ON d.trip_id = t.id
            LEFT JOIN trip_departures td ON d.departure_id = td.id
            WHERE d.user_id = ?
            GROUP BY d.trip_id, d.departure_id
            ORDER BY last_message_date DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    private function render($view, $data = []) {
        extract($data);
        $viewFile = __DIR__ . '/../../views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("Vue non trouvée : $view");
        }
    }
}

