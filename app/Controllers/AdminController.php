<?php

require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/../Session.php';

class AdminController {
    private $auth;
    private $db;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Vérifie si l'utilisateur est admin
     */
    private function checkAdmin() {
        $user = $this->auth->user();
        if (!$user || $user['role'] !== 'admin') {
            Session::flash('error', 'Accès refusé. Vous devez être administrateur.');
            header('Location: ' . APP_URL . '/admin/login');
            exit;
        }
        return $user;
    }
    
    /**
     * Page de connexion admin
     */
    public function login() {
        // Si déjà connecté en tant qu'admin, rediriger vers le dashboard
        $user = $this->auth->user();
        if ($user && $user['role'] === 'admin') {
            header('Location: ' . APP_URL . '/admin');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if (empty($email) || empty($password)) {
                Session::flash('error', 'Veuillez remplir tous les champs');
            } else {
                $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? AND role = 'admin'");
                $stmt->execute([$email]);
                $user = $stmt->fetch();
                
                if ($user && password_verify($password, $user['password'])) {
                    $this->auth->loginUserDirect($user);
                    Session::flash('success', 'Connexion réussie !');
                    header('Location: ' . APP_URL . '/admin');
                    exit;
                } else {
                    Session::flash('error', 'Email ou mot de passe incorrect');
                }
            }
        }
        
        $this->render('admin/login', []);
    }
    
    /**
     * Déconnexion admin
     */
    public function logout() {
        $this->auth->logout();
        Session::flash('success', 'Déconnexion réussie');
        header('Location: ' . APP_URL . '/admin/login');
        exit;
    }
    
    /**
     * Dashboard admin principal
     */
    public function index() {
        $user = $this->checkAdmin();
        
        // Statistiques générales
        $stats = [
            'total_users' => $this->getTotalUsers(),
            'total_trips' => $this->getTotalTrips(),
            'total_reservations' => $this->getTotalReservations(),
            'pending_reservations' => $this->getPendingReservations(),
            'total_revenue' => $this->getTotalRevenue(),
            'recent_reservations' => $this->getRecentReservations(10)
        ];
        
        $this->render('admin/index', [
            'user' => $user,
            'stats' => $stats
        ]);
    }
    
    /**
     * Gestion des utilisateurs
     */
    public function users() {
        $user = $this->checkAdmin();
        
        $search = $_GET['search'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        
        $users = $this->getUsers($search, $offset, $perPage);
        $totalUsers = $this->getUsersCount($search);
        $totalPages = ceil($totalUsers / $perPage);
        
        $this->render('admin/users', [
            'user' => $user,
            'users' => $users,
            'search' => $search,
            'page' => $page,
            'totalPages' => $totalPages
        ]);
    }
    
    /**
     * Détails d'un utilisateur
     */
    public function userDetails() {
        $user = $this->checkAdmin();
        
        $userId = $_GET['id'] ?? 0;
        if (!$userId) {
            Session::flash('error', 'ID utilisateur manquant');
            header('Location: ' . APP_URL . '/admin/users');
            exit;
        }
        
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $userDetails = $stmt->fetch();
        
        if (!$userDetails) {
            Session::flash('error', 'Utilisateur introuvable');
            header('Location: ' . APP_URL . '/admin/users');
            exit;
        }
        
        // Récupérer les statistiques de l'utilisateur
        $stats = [
            'reservations_count' => $this->getUserReservationsCount($userId),
            'favorites_count' => $this->getUserFavoritesCount($userId),
            'discussions_count' => $this->getUserDiscussionsCount($userId)
        ];
        
        // Récupérer les réservations récentes
        $recentReservations = $this->getUserRecentReservations($userId, 5);
        
        $this->render('admin/user-details', [
            'user' => $user,
            'userDetails' => $userDetails,
            'stats' => $stats,
            'recentReservations' => $recentReservations
        ]);
    }
    
    /**
     * Gestion des voyages
     */
    public function trips() {
        $user = $this->checkAdmin();
        
        $search = $_GET['search'] ?? '';
        $category = $_GET['category'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        
        $trips = $this->getTrips($search, $category, $offset, $perPage);
        $totalTrips = $this->getTripsCount($search, $category);
        $totalPages = ceil($totalTrips / $perPage);
        
        require_once __DIR__ . '/../Models/Category.php';
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();
        
        $this->render('admin/trips', [
            'user' => $user,
            'trips' => $trips,
            'categories' => $categories,
            'search' => $search,
            'category' => $category,
            'page' => $page,
            'totalPages' => $totalPages
        ]);
    }
    
    /**
     * Gestion des réservations
     */
    public function reservations() {
        $user = $this->checkAdmin();
        
        $status = $_GET['status'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        
        $reservations = $this->getReservations($status, $offset, $perPage);
        $totalReservations = $this->getReservationsCount($status);
        $totalPages = ceil($totalReservations / $perPage);
        
        $this->render('admin/reservations', [
            'user' => $user,
            'reservations' => $reservations,
            'status' => $status,
            'page' => $page,
            'totalPages' => $totalPages
        ]);
    }
    
    /**
     * Mettre à jour le statut d'une réservation
     */
    public function updateReservationStatus() {
        $user = $this->checkAdmin();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Session::flash('error', 'Méthode non autorisée');
            header('Location: ' . APP_URL . '/admin/reservations');
            exit;
        }
        
        $reservationId = intval($_POST['reservation_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $paymentStatus = $_POST['payment_status'] ?? '';
        
        if (!$reservationId || !$status) {
            Session::flash('error', 'Données manquantes');
            header('Location: ' . APP_URL . '/admin/reservations');
            exit;
        }
        
        // Vérifier que le statut est valide
        $validStatuses = ['pending', 'confirmed', 'cancelled', 'completed'];
        if (!in_array($status, $validStatuses)) {
            Session::flash('error', 'Statut invalide');
            header('Location: ' . APP_URL . '/admin/reservations');
            exit;
        }
        
        // Vérifier que le statut de paiement est valide
        $validPaymentStatuses = ['pending', 'paid', 'refunded'];
        if (!in_array($paymentStatus, $validPaymentStatuses)) {
            Session::flash('error', 'Statut de paiement invalide');
            header('Location: ' . APP_URL . '/admin/reservations');
            exit;
        }
        
        // Vérifier que la réservation existe
        $stmt = $this->db->prepare("SELECT id FROM reservations WHERE id = ?");
        $stmt->execute([$reservationId]);
        if (!$stmt->fetch()) {
            Session::flash('error', 'Réservation introuvable');
            header('Location: ' . APP_URL . '/admin/reservations');
            exit;
        }
        
        // Mettre à jour le statut
        $stmt = $this->db->prepare("
            UPDATE reservations 
            SET status = ?, payment_status = ?, updated_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$status, $paymentStatus, $reservationId]);
        
        // Email client quand la réservation est confirmée
        if ($status === 'confirmed') {
            $this->sendReservationConfirmedEmailToClient($reservationId);
        }
        
        $statusLabels = [
            'pending' => 'en attente',
            'confirmed' => 'confirmée',
            'cancelled' => 'annulée',
            'completed' => 'terminée'
        ];
        
        Session::flash('success', 'Réservation marquée comme ' . ($statusLabels[$status] ?? $status));
        header('Location: ' . APP_URL . '/admin/reservations');
        exit;
    }
    
    private function sendReservationConfirmedEmailToClient($reservationId) {
        $stmt = $this->db->prepare("
            SELECT r.passenger_email, r.passenger_first_name, r.user_id, r.total_price, t.title as trip_title
            FROM reservations r
            LEFT JOIN trips t ON r.trip_id = t.id
            WHERE r.id = ?
        ");
        $stmt->execute([$reservationId]);
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$r) return;
        $email = $r['passenger_email'];
        if (!$email) {
            $stmt = $this->db->prepare("SELECT email FROM users WHERE id = ?");
            $stmt->execute([$r['user_id']]);
            $email = $stmt->fetchColumn();
        }
        if (!$email) return;
        try {
            require_once __DIR__ . '/../Mailer.php';
            $mailer = new Mailer();
            $firstName = $r['passenger_first_name'] ?: 'Voyageuse';
            $tripTitle = $r['trip_title'] ?? 'Votre voyage';
            $mailer->sendTemplate(
                $email,
                'Votre réservation est confirmée - Copines de Voyage',
                'Réservation confirmée',
                [
                    'Bonjour ' . $firstName . ',',
                    'Bonne nouvelle : votre réservation pour « ' . $tripTitle . ' » est confirmée.',
                    'Nous vous retrouvons très bientôt pour ce voyage !',
                    'L\'équipe Copines de Voyage'
                ],
                ''
            );
        } catch (Throwable $e) {
            error_log('Mail reservation confirmed: ' . $e->getMessage());
        }
    }
    
    /**
     * Gestion des catégories
     */
    public function categories() {
        $user = $this->checkAdmin();
        
        // Récupérer toutes les catégories (actives et inactives) pour l'admin
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY sort_order, name");
        $categories = $stmt->fetchAll();
        
        $this->render('admin/categories', [
            'user' => $user,
            'categories' => $categories
        ]);
    }
    
    /**
     * Formulaire d'ajout/modification de catégorie
     */
    public function categoryForm() {
        $user = $this->checkAdmin();
        
        $categoryId = $_GET['id'] ?? 0;
        $category = null;
        
        if ($categoryId) {
            require_once __DIR__ . '/../Models/Category.php';
            $categoryModel = new Category();
            $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
            $stmt->execute([$categoryId]);
            $category = $stmt->fetch();
            
            if (!$category) {
                Session::flash('error', 'Catégorie introuvable');
                header('Location: ' . APP_URL . '/admin/categories');
                exit;
            }
        }
        
        // Gérer la soumission du formulaire
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->saveCategory($categoryId);
        }
        
        $this->render('admin/category-form', [
            'user' => $user,
            'category' => $category
        ]);
    }
    
    /**
     * Sauvegarder une catégorie
     */
    private function saveCategory($categoryId = 0) {
        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'slug' => $this->generateSlug($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'icon' => trim($_POST['icon'] ?? 'fa-tag'),
            'sort_order' => intval($_POST['sort_order'] ?? 0),
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];
        
        if (empty($data['name'])) {
            Session::flash('error', 'Le nom de la catégorie est obligatoire');
            header('Location: ' . APP_URL . '/admin/category-form' . ($categoryId ? '?id=' . $categoryId : ''));
            exit;
        }
        
        // Vérifier si le slug existe déjà (pour une autre catégorie)
        if ($categoryId) {
            $stmt = $this->db->prepare("SELECT id FROM categories WHERE slug = ? AND id != ?");
            $stmt->execute([$data['slug'], $categoryId]);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM categories WHERE slug = ?");
            $stmt->execute([$data['slug']]);
        }
        
        if ($stmt->fetch()) {
            // Si le slug existe, ajouter un numéro
            $originalSlug = $data['slug'];
            $counter = 1;
            do {
                $data['slug'] = $originalSlug . '-' . $counter;
                if ($categoryId) {
                    $stmt = $this->db->prepare("SELECT id FROM categories WHERE slug = ? AND id != ?");
                    $stmt->execute([$data['slug'], $categoryId]);
                } else {
                    $stmt = $this->db->prepare("SELECT id FROM categories WHERE slug = ?");
                    $stmt->execute([$data['slug']]);
                }
                $counter++;
            } while ($stmt->fetch() && $counter < 100);
        }
        
        if ($categoryId) {
            // Mise à jour
            $stmt = $this->db->prepare("
                UPDATE categories SET 
                    name = ?, slug = ?, description = ?, icon = ?, sort_order = ?, is_active = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $data['name'], $data['slug'], $data['description'], $data['icon'],
                $data['sort_order'], $data['is_active'], $categoryId
            ]);
            
            Session::flash('success', 'Catégorie mise à jour avec succès');
        } else {
            // Création
            $stmt = $this->db->prepare("
                INSERT INTO categories (name, slug, description, icon, sort_order, is_active)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $data['name'], $data['slug'], $data['description'], $data['icon'],
                $data['sort_order'], $data['is_active']
            ]);
            
            Session::flash('success', 'Catégorie créée avec succès');
        }
        
        header('Location: ' . APP_URL . '/admin/categories');
        exit;
    }
    
    /**
     * Supprimer une catégorie
     */
    public function deleteCategory() {
        $user = $this->checkAdmin();
        
        $categoryId = $_GET['id'] ?? 0;
        if (!$categoryId) {
            Session::flash('error', 'ID de catégorie manquant');
            header('Location: ' . APP_URL . '/admin/categories');
            exit;
        }
        
        // Vérifier si la catégorie est utilisée par des voyages
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM trip_categories WHERE category_id = ?");
        $stmt->execute([$categoryId]);
        $count = $stmt->fetch()['count'];
        
        if ($count > 0) {
            Session::flash('error', 'Impossible de supprimer cette catégorie car elle est associée à ' . $count . ' voyage(s)');
            header('Location: ' . APP_URL . '/admin/categories');
            exit;
        }
        
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$categoryId]);
        
        Session::flash('success', 'Catégorie supprimée avec succès');
        header('Location: ' . APP_URL . '/admin/categories');
        exit;
    }
    
    /**
     * Ajouter/Modifier un voyage
     */
    public function tripForm() {
        $user = $this->checkAdmin();
        
        $tripId = $_GET['id'] ?? 0;
        $trip = null;
        
        if ($tripId) {
            require_once __DIR__ . '/../Models/Trip.php';
            $tripModel = new Trip();
            $trip = $tripModel->getById($tripId, false); // Permettre de modifier les voyages inactifs
            if (!$trip) {
                Session::flash('error', 'Voyage introuvable');
                header('Location: ' . APP_URL . '/admin/trips');
                exit;
            }
        }
        
        require_once __DIR__ . '/../Models/Category.php';
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();
        
        // Récupérer les continents et pays
        $continents = $this->getAllContinents();
        $countries = $this->getAllCountries();
        
        // Récupérer les pays associés au voyage si le voyage existe
        $tripCountries = [];
        if ($tripId) {
            // Créer la table si elle n'existe pas
            try {
                $this->db->exec("CREATE TABLE IF NOT EXISTS trip_countries (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    trip_id INT NOT NULL,
                    country_name VARCHAR(100) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
                    UNIQUE KEY unique_trip_country (trip_id, country_name),
                    INDEX idx_trip_id (trip_id),
                    INDEX idx_country_name (country_name)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            } catch (PDOException $e) {
                // Table peut déjà exister
            }
            
            $stmt = $this->db->prepare("SELECT country_name FROM trip_countries WHERE trip_id = ? ORDER BY country_name");
            $stmt->execute([$tripId]);
            $tripCountries = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            // Si aucun pays dans trip_countries mais qu'il y a un pays dans la colonne country (ancien format)
            if (empty($tripCountries) && !empty($trip['country'])) {
                $tripCountries = [$trip['country']];
            }
        }
        
        // Récupérer les images de galerie si le voyage existe
        $tripImages = [];
        if ($tripId) {
            $stmt = $this->db->prepare("SELECT * FROM trip_images WHERE trip_id = ? ORDER BY sort_order ASC, id ASC");
            $stmt->execute([$tripId]);
            $allImages = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Supprimer les doublons basés sur image_url ET vérifier que le fichier existe
            $seenUrls = [];
            $basePath = dirname(dirname(__DIR__)); // Racine du projet
            foreach ($allImages as $img) {
                // Vérifier que le fichier existe avant de l'inclure
                $fullPath = $basePath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $img['image_url']);
                $fileExists = file_exists($fullPath);
                
                // Ne garder que les images uniques ET qui existent
                if (!in_array($img['image_url'], $seenUrls) && $fileExists) {
                    $tripImages[] = $img;
                    $seenUrls[] = $img['image_url'];
                } elseif (!$fileExists) {
                    // Log pour les fichiers manquants
                    error_log("Image manquante pour trip_id={$tripId}: {$img['image_url']} (chemin: {$fullPath})");
                }
            }
        }
        
        // Récupérer les départs existants si le voyage existe
        $tripDepartures = [];
        if ($tripId) {
            $tripDepartures = $this->getDepartures($tripId);
        }
        
        // Récupérer les vols existants si le voyage existe
        $tripFlights = [];
        if ($tripId) {
            $tripFlights = $this->getFlights($tripId);
        }
        
        // Récupérer les assurances existantes si le voyage existe
        $tripInsurances = [];
        if ($tripId) {
            $tripInsurances = $this->getTripInsurances($tripId);
        }
        
        // Gérer la soumission du formulaire
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->saveTrip($tripId);
        }
        
        $this->render('admin/trip-form', [
            'user' => $user,
            'trip' => $trip,
            'categories' => $categories,
            'continents' => $continents,
            'countries' => $countries,
            'tripCountries' => $tripCountries,
            'tripImages' => $tripImages,
            'tripDepartures' => $tripDepartures,
            'tripFlights' => $tripFlights,
            'tripInsurances' => $tripInsurances
        ]);
    }
    
    /**
     * Sauvegarder un voyage
     */
    private function saveTrip($tripId = 0) {
        // DEBUG RAPIDE
        file_put_contents(__DIR__ . '/../../debug_post.log', date('Y-m-d H:i:s') . " - POST DATA:\n" . print_r($_POST, true) . "\n\n", FILE_APPEND);
        
        // Créer la table trip_images si elle n'existe pas
        $this->createTripImagesTable();
        
        // Créer la table trip_countries si elle n'existe pas
        $this->createTripCountriesTable();
        
        // Ajouter les colonnes continent et country si elles n'existent pas
        try {
            $this->db->exec("ALTER TABLE trips ADD COLUMN continent VARCHAR(100) DEFAULT ''");
        } catch (PDOException $e) {
            // Colonne peut déjà exister
        }
        try {
            $this->db->exec("ALTER TABLE trips ADD COLUMN country VARCHAR(100) DEFAULT ''");
        } catch (PDOException $e) {
            // Colonne peut déjà exister
        }
        try {
            $this->db->exec("ALTER TABLE trips ADD COLUMN duration_custom VARCHAR(100) DEFAULT NULL");
        } catch (PDOException $e) {
            // Colonne peut déjà exister
        }
        
        // Gérer l'upload de l'image principale
        $imageUrl = $_POST['current_main_image'] ?? 'img/blog-1.jpg';
        if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
            $uploadedImage = $this->uploadImage($_FILES['main_image'], 'trips');
            if ($uploadedImage) {
                // Supprimer l'ancienne image si elle existe et n'est pas l'image par défaut
                $oldImagePath = __DIR__ . '/../' . str_replace('/', DIRECTORY_SEPARATOR, $imageUrl);
                if (!empty($imageUrl) && $imageUrl !== 'img/blog-1.jpg' && file_exists($oldImagePath)) {
                    @unlink($oldImagePath);
                }
                $imageUrl = $uploadedImage;
            }
        }
        
        $data = [
            'title' => $_POST['title'] ?? '',
            'slug' => $this->generateSlug($_POST['title'] ?? ''),
            'destination' => $_POST['destination'] ?? '',
            'description' => $this->sanitizeHtml(trim($_POST['description'] ?? '')),
            'short_description' => $_POST['short_description'] ?? '',
            'price_from' => floatval($_POST['price_from'] ?? 0),
            'duration_days' => intval($_POST['duration_days'] ?? 0),
            'duration_custom' => trim($_POST['duration_custom'] ?? ''),
            'min_travelers' => intval($_POST['min_travelers'] ?? 3),
            'max_travelers' => intval($_POST['max_travelers'] ?? 12),
            'image_url' => $imageUrl,
            'flight_included' => isset($_POST['flight_included']) ? 1 : 0,
            'guaranteed_departure' => isset($_POST['guaranteed_departure']) ? 1 : 0,
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'featured' => isset($_POST['is_featured']) ? 1 : 0,
            'rating' => floatval($_POST['rating'] ?? 4.5),
            'travelers_count' => intval($_POST['travelers_count'] ?? 0),
            'continent' => $_POST['continent'] ?? '',
            'country' => $_POST['country'] ?? '' // Garder pour compatibilité, mais utiliser trip_countries maintenant
        ];
        
        if (empty($data['title']) || empty($data['destination'])) {
            Session::flash('error', 'Le titre et la destination sont obligatoires');
            return;
        }
        
        // Récupérer les pays sélectionnés (peut être un tableau ou une chaîne)
        $selectedCountries = $_POST['countries'] ?? [];
        if (!is_array($selectedCountries)) {
            // Si c'est une chaîne (ancien format), convertir en tableau
            $selectedCountries = !empty($selectedCountries) ? [$selectedCountries] : [];
        }
        // Filtrer les valeurs vides
        $selectedCountries = array_filter($selectedCountries, function($country) {
            return !empty(trim($country));
        });
        
        if ($tripId) {
            // Mise à jour
            $stmt = $this->db->prepare("
                UPDATE trips SET 
                    title = ?, slug = ?, destination = ?, description = ?, short_description = ?,
                    price_from = ?, duration_days = ?, duration_custom = ?, min_travelers = ?, max_travelers = ?,
                    image_url = ?, flight_included = ?, guaranteed_departure = ?, is_active = ?,
                    featured = ?, rating = ?, travelers_count = ?, continent = ?, country = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $data['title'], $data['slug'], $data['destination'], $data['description'],
                $data['short_description'], $data['price_from'], $data['duration_days'],
                $data['duration_custom'], $data['min_travelers'], $data['max_travelers'], $data['image_url'],
                $data['flight_included'], $data['guaranteed_departure'], $data['is_active'],
                $data['featured'], $data['rating'], $data['travelers_count'],
                $data['continent'], $data['country'], $tripId
            ]);
            
            // Gérer les pays (many-to-many)
            $this->updateTripCountries($tripId, $selectedCountries);
            
            // Gérer les catégories
            $this->updateTripCategories($tripId, $_POST['categories'] ?? []);
            
            // Gérer les images de galerie (upload multiple + images individuelles)
            $this->updateTripImages($tripId, $_POST['gallery_images'] ?? [], $_FILES['gallery_images'] ?? [], $_FILES['gallery_files'] ?? []);
            
            // Vols - sauvegarde directe depuis le formulaire
            $flights = $this->buildFlightsArrayFromPost();
            if (!empty($flights)) {
                Session::flash('success', 'Voyage mis à jour avec succès (' . count($flights) . ' vol(s) sauvegardé(s))');
            }
            $this->updateTripFlights($tripId, $flights);
            
            // Assurances du voyage (prix et options par voyage)
            $this->updateTripInsurances($tripId, $_POST['insurances'] ?? []);
        } else {
            // Création
            $stmt = $this->db->prepare("
                INSERT INTO trips (
                    title, slug, destination, description, short_description,
                    price_from, duration_days, duration_custom, min_travelers, max_travelers,
                    image_url, flight_included, guaranteed_departure, is_active,
                    featured, rating, travelers_count, continent, country
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $data['title'], $data['slug'], $data['destination'], $data['description'],
                $data['short_description'], $data['price_from'], $data['duration_days'],
                $data['duration_custom'], $data['min_travelers'], $data['max_travelers'], $data['image_url'],
                $data['flight_included'], $data['guaranteed_departure'], $data['is_active'],
                $data['featured'], $data['rating'], $data['travelers_count'],
                $data['continent'], $data['country']
            ]);
            
            $tripId = $this->db->lastInsertId();
            
            // Gérer les pays (many-to-many)
            $this->updateTripCountries($tripId, $selectedCountries);
            
            // Gérer les catégories
            $this->updateTripCategories($tripId, $_POST['categories'] ?? []);
            
            // Gérer les images de galerie (upload multiple + images individuelles)
            $this->updateTripImages($tripId, $_POST['gallery_images'] ?? [], $_FILES['gallery_images'] ?? [], $_FILES['gallery_files'] ?? []);
            
            // Vols - sauvegarde directe depuis le formulaire
            $flights = $this->buildFlightsArrayFromPost();
            if (!empty($flights)) {
                Session::flash('success', 'Voyage créé avec succès (' . count($flights) . ' vol(s) sauvegardé(s))');
            }
            $this->updateTripFlights($tripId, $flights);
            
            // Gérer les assurances du voyage (nom, prix, description)
            $this->updateTripInsurances($tripId, $_POST['insurances'] ?? []);
        }
        
        header('Location: ' . APP_URL . '/admin/trips');
        exit;
    }
    
    /**
     * Créer la table trip_images
     */
    private function createTripImagesTable() {
        $this->db->exec("CREATE TABLE IF NOT EXISTS trip_images (
            id INT AUTO_INCREMENT PRIMARY KEY,
            trip_id INT NOT NULL,
            image_url VARCHAR(255) NOT NULL,
            alt_text VARCHAR(255) DEFAULT '',
            sort_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
            INDEX idx_trip_id (trip_id),
            INDEX idx_sort_order (sort_order)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }
    
    /**
     * Créer la table trip_countries pour la relation many-to-many
     */
    private function createTripCountriesTable() {
        $this->db->exec("CREATE TABLE IF NOT EXISTS trip_countries (
            id INT AUTO_INCREMENT PRIMARY KEY,
            trip_id INT NOT NULL,
            country_name VARCHAR(100) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
            UNIQUE KEY unique_trip_country (trip_id, country_name),
            INDEX idx_trip_id (trip_id),
            INDEX idx_country_name (country_name)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }
    
    /**
     * Mettre à jour les pays associés à un voyage
     */
    private function updateTripCountries($tripId, $countries) {
        // Supprimer les anciennes associations
        $stmt = $this->db->prepare("DELETE FROM trip_countries WHERE trip_id = ?");
        $stmt->execute([$tripId]);
        
        // Ajouter les nouvelles associations
        if (!empty($countries)) {
            $stmt = $this->db->prepare("INSERT INTO trip_countries (trip_id, country_name) VALUES (?, ?)");
            foreach ($countries as $country) {
                $country = trim($country);
                if (!empty($country)) {
                    try {
                        $stmt->execute([$tripId, $country]);
                    } catch (PDOException $e) {
                        // Ignorer les doublons (devrait être géré par UNIQUE KEY, mais au cas où)
                        error_log("Erreur lors de l'ajout du pays {$country} au voyage {$tripId}: " . $e->getMessage());
                    }
                }
            }
        }
    }
    
    /**
     * Mettre à jour les images de galerie d'un voyage
     */
    private function updateTripImages($tripId, $images, $uploadedFiles = [], $multipleFiles = []) {
        // Récupérer les images existantes avant suppression (avec leurs chemins complets)
        $existingImages = [];
        $stmt = $this->db->prepare("SELECT id, image_url FROM trip_images WHERE trip_id = ?");
        $stmt->execute([$tripId]);
        $existingImagesData = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $existingImages = array_column($existingImagesData, 'image_url');
        
        // Supprimer toutes les images existantes de la base de données
        $stmt = $this->db->prepare("DELETE FROM trip_images WHERE trip_id = ?");
        $stmt->execute([$tripId]);
        
        // Préparer la requête d'insertion
        $stmt = $this->db->prepare("
            INSERT INTO trip_images (trip_id, image_url, alt_text, sort_order) 
            VALUES (?, ?, ?, ?)
        ");
        $sortOrder = 0;
        $keptImages = []; // Images conservées (non supprimées)
        
        // D'abord, gérer les images existantes (modifiées ou conservées)
        if (!empty($images) && is_array($images)) {
            foreach ($images as $index => $image) {
                $imageUrl = $image['current_url'] ?? '';
                
                // Si un nouveau fichier a été uploadé pour cette image existante
                if (isset($uploadedFiles[$index]['file']) && $uploadedFiles[$index]['file']['error'] === UPLOAD_ERR_OK) {
                    $uploadedImage = $this->uploadImage($uploadedFiles[$index]['file'], 'trips/gallery');
                    if ($uploadedImage) {
                        // Supprimer l'ancienne image si elle existe
                        $oldImagePath = __DIR__ . '/../' . str_replace('/', DIRECTORY_SEPARATOR, $imageUrl);
                        if (!empty($imageUrl) && file_exists($oldImagePath)) {
                            @unlink($oldImagePath);
                        }
                        $imageUrl = $uploadedImage;
                    }
                }
                
                // Si on a une URL (soit existante, soit nouvellement uploadée)
                if (!empty($imageUrl)) {
                    $keptImages[] = $imageUrl; // Marquer comme conservée
                    $stmt->execute([
                        $tripId,
                        $imageUrl,
                        $image['alt'] ?? '',
                        $sortOrder++
                    ]);
                }
            }
        }
        
        // Ensuite, gérer l'upload multiple de nouvelles images
        if (!empty($multipleFiles) && isset($multipleFiles['name']) && is_array($multipleFiles['name'])) {
            $fileCount = count($multipleFiles['name']);
            for ($i = 0; $i < $fileCount; $i++) {
                if ($multipleFiles['error'][$i] === UPLOAD_ERR_OK) {
                    $file = [
                        'name' => $multipleFiles['name'][$i],
                        'type' => $multipleFiles['type'][$i],
                        'tmp_name' => $multipleFiles['tmp_name'][$i],
                        'error' => $multipleFiles['error'][$i],
                        'size' => $multipleFiles['size'][$i]
                    ];
                    
                    // Passer l'index pour garantir l'unicité
                    $uploadedImage = $this->uploadImage($file, 'trips/gallery', $i);
                    if ($uploadedImage) {
                        // Vérifier que le fichier existe vraiment avant de l'enregistrer
                        $fullPath = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $uploadedImage);
                        if (!file_exists($fullPath)) {
                            error_log("ERREUR CRITIQUE: Fichier uploadé mais n'existe pas: {$fullPath}");
                            continue; // Passer au suivant
                        }
                        
                        // Générer un texte alternatif basé sur le nom du fichier
                        $altText = pathinfo($file['name'], PATHINFO_FILENAME);
                        $altText = str_replace(['_', '-'], ' ', $altText);
                        $altText = ucwords($altText);
                        
                        $stmt->execute([
                            $tripId,
                            $uploadedImage,
                            $altText,
                            $sortOrder++
                        ]);
                        
                        error_log("Image enregistrée dans DB: trip_id={$tripId}, url={$uploadedImage}, path={$fullPath}, exists=" . (file_exists($fullPath) ? 'yes' : 'no'));
                    } else {
                        error_log("Échec upload image {$i}: " . ($file['name'] ?? 'unknown'));
                    }
                }
            }
        }
        
        // Supprimer les fichiers d'images qui ne sont plus utilisées
        foreach ($existingImages as $oldImageUrl) {
            if (!in_array($oldImageUrl, $keptImages) && !empty($oldImageUrl)) {
                $oldImagePath = __DIR__ . '/../' . str_replace('/', DIRECTORY_SEPARATOR, $oldImageUrl);
                if (file_exists($oldImagePath)) {
                    @unlink($oldImagePath);
                }
            }
        }
    }
    
    /**
     * Mettre à jour les vols d'un voyage
     */
    private function updateTripFlights($tripId, $flights) {
        // Supprimer tous les vols existants
        $stmt = $this->db->prepare("DELETE FROM flights WHERE trip_id = ?");
        $stmt->execute([$tripId]);
        
        // Insérer les nouveaux vols
        if (!empty($flights) && is_array($flights)) {
            $stmt = $this->db->prepare("
                INSERT INTO flights (
                    trip_id, departure_airport, arrival_airport, departure_date, return_date,
                    departure_time, arrival_time, return_departure_time, return_arrival_time,
                    airline, flight_number, price, available_seats, is_active
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            foreach ($flights as $flight) {
                if (empty($flight['departure_date'])) {
                    continue; // Ignorer les vols sans date
                }
                
                $departureDate = $flight['departure_date'] ?? null;
                $returnDate = !empty($flight['return_date']) ? $flight['return_date'] : null;
                $departureTime = !empty($flight['departure_time']) ? $flight['departure_time'] : null;
                $arrivalTime = !empty($flight['arrival_time']) ? $flight['arrival_time'] : null;
                $returnDepartureTime = !empty($flight['return_departure_time']) ? $flight['return_departure_time'] : null;
                $returnArrivalTime = !empty($flight['return_arrival_time']) ? $flight['return_arrival_time'] : null;
                
                // Gérer le prix : si vide ou non défini, mettre 0 (vol gratuit)
                $price = !empty($flight['price']) && $flight['price'] !== '' ? floatval(str_replace(',', '.', $flight['price'])) : 0;
                
                // Gérer l'aéroport d'arrivée : peut être vide
                $arrivalAirport = !empty($flight['arrival_airport']) ? $flight['arrival_airport'] : '';
                
                $stmt->execute([
                    $tripId,
                    $flight['departure_airport'] ?? '',
                    $arrivalAirport,
                    $departureDate,
                    $returnDate,
                    $departureTime,
                    $arrivalTime,
                    $returnDepartureTime,
                    $returnArrivalTime,
                    $flight['airline'] ?? '',
                    $flight['flight_number'] ?? '',
                    $price,
                    intval($flight['available_seats'] ?? 0),
                    isset($flight['is_active']) ? 1 : 1
                ]);
            }
        }
    }
    
    /**
     * Uploader une image - VERSION SIMPLIFIÉE ET ROBUSTE
     */
    private function uploadImage($file, $subfolder = '', $index = null) {
        // Vérifier les erreurs d'upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            Session::flash('error', 'Erreur lors de l\'upload de l\'image (code: ' . $file['error'] . ')');
            return false;
        }
        
        // Vérifier la taille (max 5MB)
        if ($file['size'] > 5 * 1024 * 1024) {
            Session::flash('error', 'L\'image est trop volumineuse (max 5MB)');
            return false;
        }
        
        // Vérifier le type MIME
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($mimeType, $allowedTypes)) {
            Session::flash('error', 'Type de fichier non autorisé. Formats acceptés : JPG, PNG, GIF, WEBP');
            return false;
        }
        
        // CHEMIN ABSOLU SIMPLE ET DIRECT - Remonter de 2 niveaux depuis app/Controllers
        $basePath = dirname(dirname(__DIR__)); // Racine du projet
        $uploadDir = $basePath . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $subfolder);
        
        // Créer le dossier si nécessaire
        if (!is_dir($uploadDir)) {
            if (!@mkdir($uploadDir, 0755, true)) {
                Session::flash('error', 'Impossible de créer le dossier: ' . $uploadDir);
                return false;
            }
        }
        
        // Vérifier les permissions
        if (!is_writable($uploadDir)) {
            Session::flash('error', 'Le dossier n\'est pas accessible en écriture: ' . $uploadDir);
            return false;
        }
        
        // NOM DE FICHIER UNIQUE SIMPLE
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) ?: ($mimeType === 'image/jpeg' ? 'jpg' : 'png');
        $uniqueName = 'img_' . time() . '_' . ($index !== null ? $index . '_' : '') . uniqid('', true) . '_' . rand(1000, 9999) . '.' . $extension;
        $destination = $uploadDir . DIRECTORY_SEPARATOR . $uniqueName;
        
        // S'assurer que le nom est unique
        $counter = 0;
        while (file_exists($destination) && $counter < 1000) {
            $uniqueName = 'img_' . time() . '_' . ($index !== null ? $index . '_' : '') . uniqid('', true) . '_' . rand(1000, 9999) . '_' . $counter . '.' . $extension;
            $destination = $uploadDir . DIRECTORY_SEPARATOR . $uniqueName;
            $counter++;
        }
        
        // COPIER LE FICHIER - MÉTHODE LA PLUS SIMPLE ET FIABLE
        if (!file_exists($file['tmp_name']) || !is_readable($file['tmp_name'])) {
            Session::flash('error', 'Le fichier temporaire n\'est pas accessible');
            return false;
        }
        
        // Copier le fichier
        $copySuccess = @copy($file['tmp_name'], $destination);
        
        if (!$copySuccess) {
            $error = error_get_last();
            Session::flash('error', 'Impossible de copier le fichier: ' . ($error['message'] ?? 'erreur inconnue'));
            return false;
        }
        
        // VÉRIFIER QUE LE FICHIER EXISTE RÉELLEMENT
        clearstatcache(true, $destination);
        if (!file_exists($destination)) {
            Session::flash('error', 'Le fichier n\'a pas été créé');
            return false;
        }
        
        // Vérifier la taille
        $fileSize = filesize($destination);
        if ($fileSize === 0) {
            @unlink($destination);
            Session::flash('error', 'Le fichier créé est vide');
            return false;
        }
        
        // Supprimer le fichier temporaire si c'était un vrai upload
        if (is_uploaded_file($file['tmp_name'])) {
            @unlink($file['tmp_name']);
        }
        
        // RETOURNER LE CHEMIN RELATIF (toujours avec / pour web)
        $relativePath = 'uploads/' . str_replace('\\', '/', $subfolder) . '/' . $uniqueName;
        
        return $relativePath;
    }
    
    /**
     * Supprimer un voyage
     */
    public function deleteTrip() {
        $user = $this->checkAdmin();
        
        $tripId = $_GET['id'] ?? 0;
        if (!$tripId) {
            Session::flash('error', 'ID de voyage manquant');
            header('Location: ' . APP_URL . '/admin/trips');
            exit;
        }
        
        $stmt = $this->db->prepare("DELETE FROM trips WHERE id = ?");
        $stmt->execute([$tripId]);
        
        Session::flash('success', 'Voyage supprimé avec succès');
        header('Location: ' . APP_URL . '/admin/trips');
        exit;
    }
    
    /**
     * Gestion des vols pour un voyage
     */
    public function flights() {
        $user = $this->checkAdmin();
        
        $tripId = $_GET['trip_id'] ?? 0;
        if (!$tripId) {
            Session::flash('error', 'ID de voyage manquant');
            header('Location: ' . APP_URL . '/admin/trips');
            exit;
        }
        
        require_once __DIR__ . '/../Models/Trip.php';
        $tripModel = new Trip();
        $trip = $tripModel->getById($tripId, false); // Permettre de voir les voyages inactifs
        
        if (!$trip) {
            Session::flash('error', 'Voyage introuvable');
            header('Location: ' . APP_URL . '/admin/trips');
            exit;
        }
        
        // Gérer la soumission du formulaire
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->saveFlight($_POST);
        }
        
        // Récupérer les vols
        $flights = $this->getFlights($tripId);
        
        $this->render('admin/flights', [
            'user' => $user,
            'trip' => $trip,
            'flights' => $flights
        ]);
    }
    
    /**
     * Gestion des dates de départ pour un voyage
     */
    public function departures() {
        $user = $this->checkAdmin();
        
        $tripId = $_GET['trip_id'] ?? 0;
        if (!$tripId) {
            Session::flash('error', 'ID de voyage manquant');
            header('Location: ' . APP_URL . '/admin/trips');
            exit;
        }
        
        require_once __DIR__ . '/../Models/Trip.php';
        $tripModel = new Trip();
        $trip = $tripModel->getById($tripId, false); // Permettre de voir les voyages inactifs
        
        if (!$trip) {
            Session::flash('error', 'Voyage introuvable');
            header('Location: ' . APP_URL . '/admin/trips');
            exit;
        }
        
        // Gérer la soumission du formulaire
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->saveDeparture($_POST);
        }
        
        // Récupérer les dates de départ
        $departures = $this->getDepartures($tripId);
        
        $this->render('admin/departures', [
            'user' => $user,
            'trip' => $trip,
            'departures' => $departures
        ]);
    }
    
    /**
     * Gestion des paramètres système
     */
    public function settings() {
        $user = $this->checkAdmin();
        
        // Gérer la soumission du formulaire
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->saveSettings($_POST);
        }
        
        $settings = $this->getAllSettings();
        
        $this->render('admin/settings', [
            'user' => $user,
            'settings' => $settings
        ]);
    }
    
    /**
     * Gestion des collections
     */
    public function collections() {
        $user = $this->checkAdmin();
        
        // Gérer l'import des données existantes
        if (isset($_GET['import'])) {
            $this->importCollectionsFromHeader();
        }
        
        // Gérer la soumission du formulaire
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->saveCollection($_POST);
        }
        
        // Gérer la suppression
        if (isset($_GET['delete'])) {
            $this->deleteCollection($_GET['delete']);
        }
        
        $collections = $this->getAllCollections();
        
        $this->render('admin/collections', [
            'user' => $user,
            'collections' => $collections
        ]);
    }
    
    /**
     * Gestion des continents
     */
    public function continents() {
        $user = $this->checkAdmin();
        
        // Gérer l'import des données existantes
        if (isset($_GET['import'])) {
            $this->importContinentsFromHeader();
        }
        
        // Gérer la soumission du formulaire
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->saveContinent($_POST);
        }
        
        // Gérer la suppression
        if (isset($_GET['delete'])) {
            $this->deleteContinent($_GET['delete']);
        }
        
        $continents = $this->getAllContinents();
        
        $this->render('admin/continents', [
            'user' => $user,
            'continents' => $continents
        ]);
    }
    
    /**
     * Gestion des pays
     */
    public function countries() {
        $user = $this->checkAdmin();
        
        // Gérer l'import des données existantes
        if (isset($_GET['import'])) {
            $this->importCountriesFromHeader();
        }
        
        // Gérer la soumission du formulaire
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->saveCountry($_POST);
        }
        
        // Gérer la suppression
        if (isset($_GET['delete'])) {
            $this->deleteCountry($_GET['delete']);
        }
        
        $countries = $this->getAllCountries();
        $continents = $this->getAllContinents();
        
        $this->render('admin/countries', [
            'user' => $user,
            'countries' => $countries,
            'continents' => $continents
        ]);
    }
    
    // Méthodes privées supplémentaires
    
    private function generateSlug($text) {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9-]/', '-', $text);
        $text = preg_replace('/-+/', '-', $text);
        return trim($text, '-');
    }
    
    private function updateTripCategories($tripId, $categoryIds) {
        // Supprimer les associations existantes
        $stmt = $this->db->prepare("DELETE FROM trip_categories WHERE trip_id = ?");
        $stmt->execute([$tripId]);
        
        // Ajouter les nouvelles associations
        if (!empty($categoryIds)) {
            $stmt = $this->db->prepare("INSERT INTO trip_categories (trip_id, category_id) VALUES (?, ?)");
            foreach ($categoryIds as $categoryId) {
                $stmt->execute([$tripId, $categoryId]);
            }
        }
    }
    
    private function saveFlight($data) {
        $flightId = intval($data['flight_id'] ?? 0);
        $tripId = intval($data['trip_id'] ?? 0);
        
        $flightData = [
            'trip_id' => $tripId,
            'departure_airport' => $data['departure_airport'] ?? '',
            'arrival_airport' => $data['arrival_airport'] ?? '',
            'departure_date' => $data['departure_date'] ?? '',
            'return_date' => $data['return_date'] ?? null,
            'departure_time' => $data['departure_time'] ?? null,
            'arrival_time' => $data['arrival_time'] ?? null,
            'return_departure_time' => $data['return_departure_time'] ?? null,
            'return_arrival_time' => $data['return_arrival_time'] ?? null,
            'airline' => $data['airline'] ?? '',
            'flight_number' => $data['flight_number'] ?? '',
            'price' => floatval($data['price'] ?? 0),
            'available_seats' => intval($data['available_seats'] ?? 0),
            'is_active' => isset($data['is_active']) ? 1 : 0
        ];
        
        if (empty($flightData['departure_airport']) || empty($flightData['arrival_airport']) || !$tripId) {
            Session::flash('error', 'Les champs obligatoires sont manquants');
            return;
        }
        
        if ($flightId) {
            $stmt = $this->db->prepare("
                UPDATE flights SET 
                    departure_airport = ?, arrival_airport = ?, departure_date = ?, return_date = ?,
                    departure_time = ?, arrival_time = ?, return_departure_time = ?, return_arrival_time = ?,
                    airline = ?, flight_number = ?, price = ?, available_seats = ?, is_active = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $flightData['departure_airport'], $flightData['arrival_airport'], $flightData['departure_date'],
                $flightData['return_date'], $flightData['departure_time'], $flightData['arrival_time'],
                $flightData['return_departure_time'], $flightData['return_arrival_time'],
                $flightData['airline'], $flightData['flight_number'], $flightData['price'],
                $flightData['available_seats'], $flightData['is_active'], $flightId
            ]);
            Session::flash('success', 'Vol mis à jour avec succès');
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO flights (
                    trip_id, departure_airport, arrival_airport, departure_date, return_date,
                    departure_time, arrival_time, return_departure_time, return_arrival_time,
                    airline, flight_number, price, available_seats, is_active
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $flightData['trip_id'], $flightData['departure_airport'], $flightData['arrival_airport'],
                $flightData['departure_date'], $flightData['return_date'], $flightData['departure_time'],
                $flightData['arrival_time'], $flightData['return_departure_time'], $flightData['return_arrival_time'],
                $flightData['airline'], $flightData['flight_number'], $flightData['price'],
                $flightData['available_seats'], $flightData['is_active']
            ]);
            Session::flash('success', 'Vol créé avec succès');
        }
        
        header('Location: ' . APP_URL . '/admin/flights?trip_id=' . $tripId);
        exit;
    }
    
    private function saveDeparture($data) {
        $departureId = intval($data['departure_id'] ?? 0);
        $tripId = intval($data['trip_id'] ?? 0);
        
        $departureData = [
            'trip_id' => $tripId,
            'departure_date' => $data['departure_date'] ?? '',
            'return_date' => $data['return_date'] ?? null,
            'price' => floatval($data['price'] ?? 0),
            'available_spots' => intval($data['available_spots'] ?? 0),
            'is_guaranteed' => isset($data['is_guaranteed']) ? 1 : 0
        ];
        
        if (empty($departureData['departure_date']) || !$tripId) {
            Session::flash('error', 'Les champs obligatoires sont manquants');
            return;
        }
        
        if ($departureId) {
            $stmt = $this->db->prepare("
                UPDATE trip_departures SET 
                    departure_date = ?, return_date = ?, price = ?, available_spots = ?, is_guaranteed = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $departureData['departure_date'], $departureData['return_date'], $departureData['price'],
                $departureData['available_spots'], $departureData['is_guaranteed'], $departureId
            ]);
            Session::flash('success', 'Date de départ mise à jour avec succès');
        } else {
            $stmt = $this->db->prepare("
                INSERT INTO trip_departures (trip_id, departure_date, return_date, price, available_spots, is_guaranteed)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $departureData['trip_id'], $departureData['departure_date'], $departureData['return_date'],
                $departureData['price'], $departureData['available_spots'], $departureData['is_guaranteed']
            ]);
            Session::flash('success', 'Date de départ créée avec succès');
        }
        
        header('Location: ' . APP_URL . '/admin/departures?trip_id=' . $tripId);
        exit;
    }
    
    private function saveSettings($data) {
        foreach ($data as $key => $value) {
            if (strpos($key, 'setting_') === 0) {
                $settingKey = str_replace('setting_', '', $key);
                $stmt = $this->db->prepare("
                    INSERT INTO settings (setting_key, setting_value)
                    VALUES (?, ?)
                    ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
                ");
                $stmt->execute([$settingKey, $value]);
            }
        }
        Session::flash('success', 'Paramètres mis à jour avec succès');
        header('Location: ' . APP_URL . '/admin/settings');
        exit;
    }
    
    private function getFlights($tripId) {
        $stmt = $this->db->prepare("
            SELECT * FROM flights 
            WHERE trip_id = ?
            ORDER BY departure_date, departure_time
        ");
        $stmt->execute([$tripId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Créer la table trip_insurances si elle n'existe pas
     */
    private function createTripInsurancesTable() {
        $this->db->exec("CREATE TABLE IF NOT EXISTS trip_insurances (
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
            FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
            INDEX idx_trip_id (trip_id),
            INDEX idx_active (is_active)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }
    
    /**
     * Récupérer les assurances d'un voyage
     */
    private function getTripInsurances($tripId) {
        $this->createTripInsurancesTable();
        $stmt = $this->db->prepare("
            SELECT * FROM trip_insurances 
            WHERE trip_id = ?
            ORDER BY sort_order ASC, id ASC
        ");
        $stmt->execute([$tripId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Mettre à jour les assurances d'un voyage
     */
    private function updateTripInsurances($tripId, $insurances) {
        $this->createTripInsurancesTable();
        
        // DEBUG - Écrire dans un fichier pour vérifier
        file_put_contents(__DIR__ . '/../debug_insurances.log', 
            date('Y-m-d H:i:s') . " === UPDATE INSURANCES TRIP $tripId ===\n" .
            "Données reçues: " . json_encode($insurances) . "\n\n", 
            FILE_APPEND);
        
        // Récupérer les IDs des assurances existantes
        $existingInsurances = [];
        $stmt = $this->db->prepare("SELECT id FROM trip_insurances WHERE trip_id = ?");
        $stmt->execute([$tripId]);
        foreach ($stmt->fetchAll() as $row) {
            $existingInsurances[$row['id']] = true;
        }
        
        file_put_contents(__DIR__ . '/../debug_insurances.log', 
            "IDs existants: " . json_encode(array_keys($existingInsurances)) . "\n", 
            FILE_APPEND);
        
        $submittedIds = [];
        $sortOrder = 0;
        
        if (!empty($insurances) && is_array($insurances)) {
            foreach ($insurances as $index => $insurance) {
                file_put_contents(__DIR__ . '/../debug_insurances.log', 
                    "Index $index: " . json_encode($insurance) . "\n", 
                    FILE_APPEND);
                
                if (empty($insurance['name'])) {
                    file_put_contents(__DIR__ . '/../debug_insurances.log', 
                        "  -> Ignoré (pas de nom)\n", 
                        FILE_APPEND);
                    continue; // Ignorer les assurances sans nom
                }
                
                $insuranceId = !empty($insurance['id']) ? intval($insurance['id']) : null;
                file_put_contents(__DIR__ . '/../debug_insurances.log', 
                    "  -> Insurance ID: " . ($insuranceId ?? 'null') . "\n", 
                    FILE_APPEND);
                
                $price = !empty($insurance['price']) && $insurance['price'] !== '' ? floatval(str_replace(',', '.', $insurance['price'])) : 0;
                $features = !empty($insurance['features']) ? implode("\n", is_array($insurance['features']) ? $insurance['features'] : [$insurance['features']]) : '';
                
                if ($insuranceId && isset($existingInsurances[$insuranceId])) {
                    // UPDATE assurance existante
                    file_put_contents(__DIR__ . '/../debug_insurances.log', 
                        "  -> UPDATE ID $insuranceId: " . $insurance['name'] . " - Price: $price\n", 
                        FILE_APPEND);
                    
                    $stmt = $this->db->prepare("
                        UPDATE trip_insurances SET
                            name = ?, description = ?, price = ?, logo_url = ?, features = ?, sort_order = ?
                        WHERE id = ? AND trip_id = ?
                    ");
                    $result = $stmt->execute([
                        $insurance['name'] ?? '',
                        $insurance['description'] ?? '',
                        $price,
                        $insurance['logo_url'] ?? '',
                        $features,
                        $sortOrder,
                        $insuranceId,
                        $tripId
                    ]);
                    
                    file_put_contents(__DIR__ . '/../debug_insurances.log', 
                        "     UPDATE " . ($result ? 'SUCCESS' : 'FAILED') . "\n", 
                        FILE_APPEND);
                    
                    $submittedIds[$insuranceId] = true;
                } else {
                    // INSERT nouvelle assurance
                    file_put_contents(__DIR__ . '/../debug_insurances.log', 
                        "  -> INSERT nouvelle: " . $insurance['name'] . "\n", 
                        FILE_APPEND);
                    
                    $stmt = $this->db->prepare("
                        INSERT INTO trip_insurances (
                            trip_id, name, description, price, logo_url, features, is_active, sort_order
                        ) VALUES (?, ?, ?, ?, ?, ?, 1, ?)
                    ");
                    $result = $stmt->execute([
                        $tripId,
                        $insurance['name'] ?? '',
                        $insurance['description'] ?? '',
                        $price,
                        $insurance['logo_url'] ?? '',
                        $features,
                        $sortOrder
                    ]);
                    
                    file_put_contents(__DIR__ . '/../debug_insurances.log', 
                        "     INSERT " . ($result ? 'SUCCESS' : 'FAILED') . "\n", 
                        FILE_APPEND);
                }
                
                $sortOrder++;
            }
        }
        
        // Supprimer les assurances qui ne sont plus dans le formulaire
        foreach ($existingInsurances as $existingId => $bool) {
            if (!isset($submittedIds[$existingId])) {
                file_put_contents(__DIR__ . '/../debug_insurances.log', 
                    "DELETE ID $existingId\n", 
                    FILE_APPEND);
                
                $stmt = $this->db->prepare("DELETE FROM trip_insurances WHERE id = ? AND trip_id = ?");
                $stmt->execute([$existingId, $tripId]);
            }
        }
        
        file_put_contents(__DIR__ . '/../debug_insurances.log', 
            "=== FIN UPDATE ===\n\n", 
            FILE_APPEND);
    }
    
    private function getDepartures($tripId) {
        $stmt = $this->db->prepare("
            SELECT * FROM trip_departures 
            WHERE trip_id = ?
            ORDER BY departure_date
        ");
        $stmt->execute([$tripId]);
        return $stmt->fetchAll();
    }
    
    private function getAllSettings() {
        $stmt = $this->db->query("SELECT * FROM settings ORDER BY setting_key");
        $settings = $stmt->fetchAll();
        $result = [];
        foreach ($settings as $setting) {
            $result[$setting['setting_key']] = $setting;
        }
        return $result;
    }
    
    private function getUserReservationsCount($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM reservations WHERE user_id = ? AND status != 'draft'");
        $stmt->execute([$userId]);
        return $stmt->fetch()['count'];
    }
    
    private function getUserFavoritesCount($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM favorites WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch()['count'];
    }
    
    private function getUserDiscussionsCount($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT CONCAT(trip_id, '-', departure_id)) as count FROM discussions WHERE user_id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch()['count'];
    }
    
    private function getUserRecentReservations($userId, $limit = 5) {
        $stmt = $this->db->prepare("
            SELECT r.*, t.title as trip_title, t.destination
            FROM reservations r
            LEFT JOIN trips t ON r.trip_id = t.id
            WHERE r.user_id = ? AND r.status != 'draft'
            ORDER BY r.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll();
    }
    
    // Méthodes privées pour récupérer les données
    
    private function getTotalUsers() {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
        return $stmt->fetch()['count'];
    }
    
    private function getTotalTrips() {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM trips");
        return $stmt->fetch()['count'];
    }
    
    private function getTotalReservations() {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM reservations WHERE status != 'draft'");
        return $stmt->fetch()['count'];
    }
    
    private function getPendingReservations() {
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM reservations WHERE status = 'pending'");
        return $stmt->fetch()['count'];
    }
    
    private function getTotalRevenue() {
        $stmt = $this->db->query("SELECT SUM(total_price) as total FROM reservations WHERE payment_status = 'paid'");
        $result = $stmt->fetch();
        return $result['total'] ?? 0;
    }
    
    private function getRecentReservations($limit = 10) {
        $stmt = $this->db->prepare("
            SELECT r.*, t.title as trip_title, u.first_name, u.last_name, u.email
            FROM reservations r
            LEFT JOIN trips t ON r.trip_id = t.id
            LEFT JOIN users u ON r.user_id = u.id
            WHERE r.status != 'draft'
            ORDER BY r.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    
    private function getUsers($search, $offset, $limit) {
        if ($search) {
            $stmt = $this->db->prepare("
                SELECT * FROM users 
                WHERE role = 'user' AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)
                ORDER BY created_at DESC
                LIMIT ? OFFSET ?
            ");
            $searchTerm = "%$search%";
            $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $limit, $offset]);
        } else {
            $stmt = $this->db->prepare("
                SELECT * FROM users 
                WHERE role = 'user'
                ORDER BY created_at DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$limit, $offset]);
        }
        return $stmt->fetchAll();
    }
    
    private function getUsersCount($search) {
        if ($search) {
            $stmt = $this->db->prepare("
                SELECT COUNT(*) as count FROM users 
                WHERE role = 'user' AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)
            ");
            $searchTerm = "%$search%";
            $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        } else {
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
        }
        return $stmt->fetch()['count'];
    }
    
    private function getTrips($search, $category, $offset, $limit) {
        $query = "
            SELECT t.*, GROUP_CONCAT(c.name) as category_names
            FROM trips t
            LEFT JOIN trip_categories tc ON t.id = tc.trip_id
            LEFT JOIN categories c ON tc.category_id = c.id
            WHERE 1=1
        ";
        $params = [];
        
        if ($search) {
            $query .= " AND (t.title LIKE ? OR t.destination LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if ($category) {
            $query .= " AND EXISTS (SELECT 1 FROM trip_categories WHERE trip_id = t.id AND category_id = ?)";
            $params[] = $category;
        }
        
        $query .= " GROUP BY t.id ORDER BY t.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    private function getTripsCount($search, $category) {
        $query = "SELECT COUNT(DISTINCT t.id) as count FROM trips t WHERE 1=1";
        $params = [];
        
        if ($search) {
            $query .= " AND (t.title LIKE ? OR t.destination LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if ($category) {
            $query .= " AND EXISTS (SELECT 1 FROM trip_categories WHERE trip_id = t.id AND category_id = ?)";
            $params[] = $category;
        }
        
        try {
            $stmt = $this->db->prepare($query);
            $stmt->execute($params);
            return $stmt->fetch()['count'];
        } catch (PDOException $e) {
            error_log("Erreur getAlertsCount: " . $e->getMessage());
            return 0;
        }
    }
    
    private function getReservations($status, $offset, $limit) {
        $query = "
            SELECT r.*, t.title as trip_title, t.destination, u.first_name, u.last_name, u.email as user_email
            FROM reservations r
            LEFT JOIN trips t ON r.trip_id = t.id
            LEFT JOIN users u ON r.user_id = u.id
            WHERE r.status != 'draft'
        ";
        $params = [];
        
        if ($status) {
            $query .= " AND r.status = ?";
            $params[] = $status;
        }
        
        $query .= " ORDER BY r.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    private function getReservationsCount($status) {
        $query = "SELECT COUNT(*) as count FROM reservations WHERE status != 'draft'";
        $params = [];
        
        if ($status) {
            $query .= " AND status = ?";
            $params[] = $status;
        }
        
        try {
            $stmt = $this->db->prepare($query);
            $stmt->execute($params);
            return $stmt->fetch()['count'];
        } catch (PDOException $e) {
            error_log("Erreur getAlertsCount: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Supprimer un vol
     */
    public function deleteFlight() {
        $user = $this->checkAdmin();
        
        $flightId = $_GET['id'] ?? 0;
        $tripId = $_GET['trip_id'] ?? 0;
        
        if (!$flightId) {
            Session::flash('error', 'ID de vol manquant');
            header('Location: ' . APP_URL . '/admin/trips');
            exit;
        }
        
        $stmt = $this->db->prepare("DELETE FROM flights WHERE id = ?");
        $stmt->execute([$flightId]);
        
        Session::flash('success', 'Vol supprimé avec succès');
        header('Location: ' . APP_URL . '/admin/flights?trip_id=' . $tripId);
        exit;
    }
    
    /**
     * Supprimer une date de départ
     */
    public function deleteDeparture() {
        $user = $this->checkAdmin();
        
        $departureId = $_GET['id'] ?? 0;
        $tripId = $_GET['trip_id'] ?? 0;
        
        if (!$departureId) {
            Session::flash('error', 'ID de date manquant');
            header('Location: ' . APP_URL . '/admin/trips');
            exit;
        }
        
        $stmt = $this->db->prepare("DELETE FROM trip_departures WHERE id = ?");
        $stmt->execute([$departureId]);
        
        Session::flash('success', 'Date de départ supprimée avec succès');
        header('Location: ' . APP_URL . '/admin/departures?trip_id=' . $tripId);
        exit;
    }
    
    // Méthodes pour gérer les continents, pays et collections
    
    private function getAllContinents() {
        // Créer la table si elle n'existe pas
        try {
            $this->createContinentsTable();
            $stmt = $this->db->query("SELECT * FROM continents ORDER BY name ASC");
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result ? $result : [];
        } catch (PDOException $e) {
            error_log("Erreur getAllContinents: " . $e->getMessage());
            return [];
        }
    }
    
    private function saveContinent($data) {
        $this->createContinentsTable();
        
        $id = intval($data['id'] ?? 0);
        $name = trim($data['name'] ?? '');
        $slug = $this->generateSlug($name);
        $icon = trim($data['icon'] ?? 'fa-globe');
        $description = trim($data['description'] ?? '');
        
        if (empty($name)) {
            Session::flash('error', 'Le nom du continent est requis');
            return;
        }
        
        if ($id > 0) {
            // Mise à jour
            $stmt = $this->db->prepare("UPDATE continents SET name = ?, slug = ?, icon = ?, description = ? WHERE id = ?");
            $stmt->execute([$name, $slug, $icon, $description, $id]);
            Session::flash('success', 'Continent mis à jour avec succès');
        } else {
            // Création
            $stmt = $this->db->prepare("INSERT INTO continents (name, slug, icon, description) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $slug, $icon, $description]);
            Session::flash('success', 'Continent créé avec succès');
        }
        
        header('Location: ' . APP_URL . '/admin/continents');
        exit;
    }
    
    private function deleteContinent($id) {
        $id = intval($id);
        $stmt = $this->db->prepare("DELETE FROM continents WHERE id = ?");
        $stmt->execute([$id]);
        Session::flash('success', 'Continent supprimé avec succès');
        header('Location: ' . APP_URL . '/admin/continents');
        exit;
    }
    
    private function createContinentsTable() {
        $this->db->exec("CREATE TABLE IF NOT EXISTS continents (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            slug VARCHAR(100) NOT NULL,
            icon VARCHAR(100) DEFAULT 'fa-globe',
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_continent_name (name),
            UNIQUE KEY unique_continent_slug (slug)
        )");
    }
    
    private function getAllCountries() {
        try {
            $this->createCountriesTable();
            $stmt = $this->db->query("
                SELECT c.*, cont.name as continent_name 
                FROM countries c 
                LEFT JOIN continents cont ON c.continent_id = cont.id 
                ORDER BY cont.name ASC, c.name ASC
            ");
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result ? $result : [];
        } catch (PDOException $e) {
            error_log("Erreur getAllCountries: " . $e->getMessage());
            return [];
        }
    }
    
    private function saveCountry($data) {
        $this->createCountriesTable();
        
        $id = intval($data['id'] ?? 0);
        $name = trim($data['name'] ?? '');
        $slug = $this->generateSlug($name);
        $continentId = intval($data['continent_id'] ?? 0);
        $description = trim($data['description'] ?? '');
        
        if (empty($name) || $continentId <= 0) {
            Session::flash('error', 'Le nom du pays et le continent sont requis');
            return;
        }
        
        if ($id > 0) {
            $stmt = $this->db->prepare("UPDATE countries SET name = ?, slug = ?, continent_id = ?, description = ? WHERE id = ?");
            $stmt->execute([$name, $slug, $continentId, $description, $id]);
            Session::flash('success', 'Pays mis à jour avec succès');
        } else {
            $stmt = $this->db->prepare("INSERT INTO countries (name, slug, continent_id, description) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $slug, $continentId, $description]);
            Session::flash('success', 'Pays créé avec succès');
        }
        
        header('Location: ' . APP_URL . '/admin/countries');
        exit;
    }
    
    private function deleteCountry($id) {
        $id = intval($id);
        $stmt = $this->db->prepare("DELETE FROM countries WHERE id = ?");
        $stmt->execute([$id]);
        Session::flash('success', 'Pays supprimé avec succès');
        header('Location: ' . APP_URL . '/admin/countries');
        exit;
    }
    
    private function createCountriesTable() {
        $this->db->exec("CREATE TABLE IF NOT EXISTS countries (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            slug VARCHAR(100) NOT NULL,
            continent_id INT,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_country_slug (slug),
            FOREIGN KEY (continent_id) REFERENCES continents(id) ON DELETE SET NULL
        )");
    }
    
    private function getAllCollections() {
        try {
            $this->createCollectionsTable();
            $stmt = $this->db->query("SELECT * FROM collections ORDER BY sort_order ASC, name ASC");
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result ? $result : [];
        } catch (PDOException $e) {
            error_log("Erreur getAllCollections: " . $e->getMessage());
            return [];
        }
    }
    
    private function saveCollection($data) {
        $this->createCollectionsTable();
        
        $id = intval($data['id'] ?? 0);
        $name = trim($data['name'] ?? '');
        $slug = $this->generateSlug($name);
        $icon = trim($data['icon'] ?? 'fa-th');
        $description = trim($data['description'] ?? '');
        $image = trim($data['image'] ?? '');
        $sortOrder = intval($data['sort_order'] ?? 0);
        
        if (empty($name)) {
            Session::flash('error', 'Le nom de la collection est requis');
            return;
        }
        
        if ($id > 0) {
            $stmt = $this->db->prepare("UPDATE collections SET name = ?, slug = ?, icon = ?, description = ?, image = ?, sort_order = ? WHERE id = ?");
            $stmt->execute([$name, $slug, $icon, $description, $image, $sortOrder, $id]);
            Session::flash('success', 'Collection mise à jour avec succès');
        } else {
            $stmt = $this->db->prepare("INSERT INTO collections (name, slug, icon, description, image, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $slug, $icon, $description, $image, $sortOrder]);
            Session::flash('success', 'Collection créée avec succès');
        }
        
        header('Location: ' . APP_URL . '/admin/collections');
        exit;
    }
    
    private function deleteCollection($id) {
        $id = intval($id);
        $stmt = $this->db->prepare("DELETE FROM collections WHERE id = ?");
        $stmt->execute([$id]);
        Session::flash('success', 'Collection supprimée avec succès');
        header('Location: ' . APP_URL . '/admin/collections');
        exit;
    }
    
    private function createCollectionsTable() {
        $this->db->exec("CREATE TABLE IF NOT EXISTS collections (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            slug VARCHAR(100) NOT NULL,
            icon VARCHAR(100) DEFAULT 'fa-th',
            description TEXT,
            image VARCHAR(255),
            sort_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_collection_name (name),
            UNIQUE KEY unique_collection_slug (slug)
        )");
    }
    
    /**
     * Importer les collections depuis le header
     */
    private function importCollectionsFromHeader() {
        $this->createCollectionsTable();
        
        $collections = [
            'Les élaireuses' => [
                'slug' => 'elaireuses',
                'icon' => 'fa-route',
                'description' => 'Sillonner le monde sur les plus beaux circuits.',
                'image' => 'elaireuses.jpg',
                'sort_order' => 1
            ],
            'Les urbaines' => [
                'slug' => 'urbaines',
                'icon' => 'fa-city',
                'description' => 'Explorer une ville mythique, en toute liberté.',
                'image' => 'urbaines.jpg',
                'sort_order' => 2
            ],
            'Les solaires' => [
                'slug' => 'solaires',
                'icon' => 'fa-sun',
                'description' => 'Chiller et profiter des destinations ensoleillées.',
                'image' => 'solaire.jpg',
                'sort_order' => 3
            ],
            'Les polaires' => [
                'slug' => 'polaires',
                'icon' => 'fa-snowflake',
                'description' => 'S\'émerveiller du froid, dans un cocon chaleureux.',
                'image' => 'polaire.jpg',
                'sort_order' => 4
            ]
        ];
        
        $imported = 0;
        $stmt = $this->db->prepare("INSERT IGNORE INTO collections (name, slug, icon, description, image, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
        
        foreach ($collections as $name => $data) {
            $stmt->execute([
                $name,
                $data['slug'],
                $data['icon'],
                $data['description'],
                $data['image'],
                $data['sort_order']
            ]);
            if ($stmt->rowCount() > 0) {
                $imported++;
            }
        }
        
        Session::flash('success', "$imported collection(s) importée(s) depuis le menu");
        header('Location: ' . APP_URL . '/admin/collections');
        exit;
    }
    
    /**
     * Importer les continents depuis le header
     */
    private function importContinentsFromHeader() {
        $this->createContinentsTable();
        
        $geography = [
            'AFRIQUE' => ['icon' => 'fa-globe-africa'],
            'AMERIQUE' => ['icon' => 'fa-globe-americas'],
            'ASIE' => ['icon' => 'fa-globe-asia'],
            'EUROPE' => ['icon' => 'fa-globe-europe'],
            'Les Îles' => ['icon' => 'fa-water'],
            'Moyen Orient' => ['icon' => 'fa-mosque'],
            'Océanie' => ['icon' => 'fa-water']
        ];
        
        $imported = 0;
        $stmt = $this->db->prepare("INSERT IGNORE INTO continents (name, slug, icon) VALUES (?, ?, ?)");
        
        foreach ($geography as $continent => $data) {
            $slug = $this->generateSlug($continent);
            $stmt->execute([$continent, $slug, $data['icon']]);
            if ($stmt->rowCount() > 0) {
                $imported++;
            }
        }
        
        Session::flash('success', "$imported continent(s) importé(s) depuis le menu");
        header('Location: ' . APP_URL . '/admin/continents');
        exit;
    }
    
    /**
     * Importer les pays depuis le header
     */
    private function importCountriesFromHeader() {
        $this->createCountriesTable();
        $this->createContinentsTable();
        
        // D'abord s'assurer que les continents existent (sans redirection)
        $geographyContinents = [
            'AFRIQUE' => ['icon' => 'fa-globe-africa'],
            'AMERIQUE' => ['icon' => 'fa-globe-americas'],
            'ASIE' => ['icon' => 'fa-globe-asia'],
            'EUROPE' => ['icon' => 'fa-globe-europe'],
            'Les Îles' => ['icon' => 'fa-water'],
            'Moyen Orient' => ['icon' => 'fa-mosque'],
            'Océanie' => ['icon' => 'fa-water']
        ];
        
        $stmtContinent = $this->db->prepare("INSERT IGNORE INTO continents (name, slug, icon) VALUES (?, ?, ?)");
        foreach ($geographyContinents as $continent => $data) {
            $slug = $this->generateSlug($continent);
            $stmtContinent->execute([$continent, $slug, $data['icon']]);
        }
        
        $geography = [
            'AFRIQUE' => ['icon' => 'fa-globe-africa', 'countries' => ['Afrique du Sud', 'Île Maurice, Rodrigues', 'Kenya', 'Madagascar', 'Maroc', 'Namibie', 'Réunion', 'Sénégal', 'Tanzanie', 'Tunisie', 'Zanzibar']],
            'AMERIQUE' => ['icon' => 'fa-globe-americas', 'countries' => ['Bolivie', 'Brésil', 'Colombie', 'Costa Rica', 'Cuba', 'États-Unis', 'Guadeloupe', 'Mexique', 'République Dominicaine']],
            'ASIE' => ['icon' => 'fa-globe-asia', 'countries' => ['Cambodge', 'Corée du Sud', 'Inde', 'Indonésie', 'Japon', 'Maldives', 'Mongolie', 'Ouzbékistan', 'Sri Lanka', 'Thaïlande', 'Vietnam']],
            'EUROPE' => ['icon' => 'fa-globe-europe', 'countries' => ['Albanie', 'Espagne', 'Estonie', 'Finlande', 'France', 'Grèce', 'Hongrie', 'Islande', 'Italie', 'Lettonie', 'Madère', 'Norvège', 'Portugal', 'Suède']],
            'Les Îles' => ['icon' => 'fa-water', 'countries' => ['Cuba', 'Guadeloupe', 'Île Maurice, Rodrigues', 'Indonésie', 'Islande', 'Japon', 'Madagascar', 'Madère', 'Maldives', 'Polynésie française', 'République Dominicaine', 'Réunion', 'Sri Lanka', 'Zanzibar']],
            'Moyen Orient' => ['icon' => 'fa-mosque', 'countries' => ['Égypte', 'Jordanie', 'Oman']],
            'Océanie' => ['icon' => 'fa-water', 'countries' => ['Polynésie française']]
        ];
        
        // Récupérer les IDs des continents
        $continentIds = [];
        $stmt = $this->db->query("SELECT id, name FROM continents");
        $continents = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($continents as $continent) {
            $continentIds[$continent['name']] = $continent['id'];
        }
        
        $imported = 0;
        $stmt = $this->db->prepare("INSERT IGNORE INTO countries (name, slug, continent_id) VALUES (?, ?, ?)");
        
        foreach ($geography as $continentName => $data) {
            $continentId = $continentIds[$continentName] ?? null;
            if (!$continentId) {
                continue;
            }
            
            foreach ($data['countries'] as $country) {
                $slug = $this->generateSlug($country);
                $stmt->execute([$country, $slug, $continentId]);
                if ($stmt->rowCount() > 0) {
                    $imported++;
                }
            }
        }
        
        Session::flash('success', "$imported pays importé(s) depuis le menu");
        header('Location: ' . APP_URL . '/admin/countries');
        exit;
    }
    
    /**
     * Gestion des alertes utilisateurs
     */
    public function alerts() {
        $user = $this->checkAdmin();
        
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        
        // Gérer les actions (activer/désactiver/supprimer)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleAlertAction();
        }
        
        try {
            $alerts = $this->getAlerts($search, $status, $offset, $perPage);
            $totalAlerts = $this->getAlertsCount($search, $status);
            $totalPages = max(1, ceil($totalAlerts / $perPage));
        } catch (Exception $e) {
            error_log("Erreur dans alerts(): " . $e->getMessage());
            $alerts = [];
            $totalAlerts = 0;
            $totalPages = 1;
        }
        
        $this->render('admin/alerts', [
            'user' => $user,
            'alerts' => $alerts ?? [],
            'search' => $search,
            'status' => $status,
            'page' => $page,
            'totalPages' => $totalPages ?? 1
        ]);
    }
    
    /**
     * Gestion des avoirs/credits utilisateurs
     */
    public function credits() {
        $user = $this->checkAdmin();
        
        $search = $_GET['search'] ?? '';
        $type = $_GET['type'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        
        // Gérer l'ajout manuel de crédit
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_credit'])) {
            $this->addManualCredit();
        }
        
        try {
            $credits = $this->getCredits($search, $type, $offset, $perPage);
            $totalCredits = $this->getCreditsCount($search, $type);
            $totalPages = max(1, ceil($totalCredits / $perPage));
            
            // Statistiques
            $stats = [
                'total_credits' => $this->getTotalCredits(),
                'used_credits' => $this->getUsedCredits(),
                'available_credits' => $this->getAvailableCredits()
            ];
        } catch (Exception $e) {
            error_log("Erreur dans credits(): " . $e->getMessage());
            $credits = [];
            $totalCredits = 0;
            $totalPages = 1;
            $stats = [
                'total_credits' => 0,
                'used_credits' => 0,
                'available_credits' => 0
            ];
        }
        
        $this->render('admin/credits', [
            'user' => $user,
            'credits' => $credits ?? [],
            'stats' => $stats ?? ['total_credits' => 0, 'used_credits' => 0, 'available_credits' => 0],
            'search' => $search,
            'type' => $type,
            'page' => $page,
            'totalPages' => $totalPages ?? 1
        ]);
    }
    
    /**
     * Gestion des cartes cadeaux
     */
    public function giftCards() {
        $user = $this->checkAdmin();
        
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        
        // Gérer la création de carte cadeau
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_gift_card'])) {
            $this->createGiftCard();
        }
        
        try {
            $giftCards = $this->getGiftCards($search, $status, $offset, $perPage);
            $totalGiftCards = $this->getGiftCardsCount($search, $status);
            $totalPages = max(1, ceil($totalGiftCards / $perPage));
            
            // Statistiques
            $stats = [
                'total_cards' => $this->getTotalGiftCards(),
                'used_cards' => $this->getUsedGiftCards(),
                'available_cards' => $this->getAvailableGiftCards(),
                'total_value' => $this->getTotalGiftCardsValue()
            ];
        } catch (Exception $e) {
            error_log("Erreur dans giftCards(): " . $e->getMessage());
            $giftCards = [];
            $totalGiftCards = 0;
            $totalPages = 1;
            $stats = [
                'total_cards' => 0,
                'used_cards' => 0,
                'available_cards' => 0,
                'total_value' => 0
            ];
        }
        
        $this->render('admin/gift-cards', [
            'user' => $user,
            'giftCards' => $giftCards ?? [],
            'stats' => $stats ?? ['total_cards' => 0, 'used_cards' => 0, 'available_cards' => 0, 'total_value' => 0],
            'search' => $search,
            'status' => $status,
            'page' => $page,
            'totalPages' => $totalPages ?? 1
        ]);
    }
    
    /**
     * Gestion des parrainages
     */
    public function referrals() {
        $user = $this->checkAdmin();
        
        $search = $_GET['search'] ?? '';
        $status = $_GET['status'] ?? '';
        $page = max(1, intval($_GET['page'] ?? 1));
        $perPage = 20;
        $offset = ($page - 1) * $perPage;
        
        try {
            $referrals = $this->getReferrals($search, $status, $offset, $perPage);
            $totalReferrals = $this->getReferralsCount($search, $status);
            $totalPages = max(1, ceil($totalReferrals / $perPage));
            
            // Statistiques
            $stats = [
                'total_referrals' => $this->getTotalReferrals(),
                'completed_referrals' => $this->getCompletedReferrals(),
                'pending_referrals' => $this->getPendingReferrals(),
                'total_bonus_paid' => $this->getTotalBonusPaid()
            ];
        } catch (Exception $e) {
            error_log("Erreur dans referrals(): " . $e->getMessage());
            $referrals = [];
            $totalReferrals = 0;
            $totalPages = 1;
            $stats = [
                'total_referrals' => 0,
                'completed_referrals' => 0,
                'pending_referrals' => 0,
                'total_bonus_paid' => 0
            ];
        }
        
        $this->render('admin/referrals', [
            'user' => $user,
            'referrals' => $referrals ?? [],
            'stats' => $stats ?? ['total_referrals' => 0, 'completed_referrals' => 0, 'pending_referrals' => 0, 'total_bonus_paid' => 0],
            'search' => $search,
            'status' => $status,
            'page' => $page,
            'totalPages' => $totalPages ?? 1
        ]);
    }
    
    // Méthodes privées pour les alertes
    private function getAlerts($search, $status, $offset, $limit) {
        $this->createAlertsTable();
        
        $query = "
            SELECT ua.id, ua.user_id, ua.trip_id, ua.destination, ua.max_price, ua.departure_date, 
                   ua.is_active, ua.created_at, ua.updated_at,
                   u.first_name, u.last_name, u.email, 
                   t.title as trip_title, t.destination as trip_destination
            FROM user_alerts ua
            LEFT JOIN users u ON ua.user_id = u.id
            LEFT JOIN trips t ON ua.trip_id = t.id
            WHERE 1=1
        ";
        $params = [];
        
        if ($search) {
            $query .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR t.title LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if ($status) {
            $query .= " AND ua.is_active = ?";
            $params[] = $status === 'active' ? 1 : 0;
        }
        
        $query .= " ORDER BY ua.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        try {
            $stmt = $this->db->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Erreur getAlerts: " . $e->getMessage());
            return [];
        }
    }
    
    private function getAlertsCount($search, $status) {
        $this->createAlertsTable();
        
        $query = "SELECT COUNT(*) as count FROM user_alerts ua LEFT JOIN users u ON ua.user_id = u.id LEFT JOIN trips t ON ua.trip_id = t.id WHERE 1=1";
        $params = [];
        
        if ($search) {
            $query .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR t.title LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if ($status) {
            $query .= " AND ua.is_active = ?";
            $params[] = $status === 'active' ? 1 : 0;
        }
        
        try {
            $stmt = $this->db->prepare($query);
            $stmt->execute($params);
            return $stmt->fetch()['count'];
        } catch (PDOException $e) {
            error_log("Erreur getAlertsCount: " . $e->getMessage());
            return 0;
        }
    }
    
    private function handleAlertAction() {
        $action = $_POST['action'] ?? '';
        $alertId = intval($_POST['alert_id'] ?? 0);
        
        if (!$alertId) {
            Session::flash('error', 'ID d\'alerte manquant');
            return;
        }
        
        switch ($action) {
            case 'toggle':
                $stmt = $this->db->prepare("UPDATE user_alerts SET is_active = NOT is_active WHERE id = ?");
                $stmt->execute([$alertId]);
                Session::flash('success', 'Statut de l\'alerte modifié');
                break;
            case 'delete':
                $stmt = $this->db->prepare("DELETE FROM user_alerts WHERE id = ?");
                $stmt->execute([$alertId]);
                Session::flash('success', 'Alerte supprimée');
                break;
        }
    }
    
    private function createAlertsTable() {
        try {
            $this->db->exec("CREATE TABLE IF NOT EXISTS user_alerts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                trip_id INT,
                destination VARCHAR(255),
                max_price DECIMAL(10,2),
                departure_date DATE,
                is_active TINYINT(1) DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        } catch (PDOException $e) {
            error_log("Erreur création table user_alerts: " . $e->getMessage());
        }
    }
    
    // Méthodes privées pour les crédits
    private function getCredits($search, $type, $offset, $limit) {
        $this->createCreditsTable();
        
        $query = "
            SELECT uc.*, u.first_name, u.last_name, u.email
            FROM user_credits uc
            LEFT JOIN users u ON uc.user_id = u.id
            WHERE 1=1
        ";
        $params = [];
        
        if ($search) {
            $query .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if ($type) {
            $query .= " AND uc.type = ?";
            $params[] = $type;
        }
        
        $query .= " ORDER BY uc.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    private function getCreditsCount($search, $type) {
        $this->createCreditsTable();
        
        $query = "SELECT COUNT(*) as count FROM user_credits uc LEFT JOIN users u ON uc.user_id = u.id WHERE 1=1";
        $params = [];
        
        if ($search) {
            $query .= " AND (u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if ($type) {
            $query .= " AND uc.type = ?";
            $params[] = $type;
        }
        
        try {
            $stmt = $this->db->prepare($query);
            $stmt->execute($params);
            return $stmt->fetch()['count'];
        } catch (PDOException $e) {
            error_log("Erreur getAlertsCount: " . $e->getMessage());
            return 0;
        }
    }
    
    private function addManualCredit() {
        $userEmail = trim($_POST['user_email'] ?? '');
        $amount = floatval($_POST['amount'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        
        if (empty($userEmail) || $amount <= 0) {
            Session::flash('error', 'Données invalides');
            return;
        }
        
        // Rechercher l'utilisateur par email
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$userEmail]);
        $user = $stmt->fetch();
        
        if (!$user) {
            Session::flash('error', 'Utilisateur introuvable');
            return;
        }
        
        $this->createCreditsTable();
        
        $stmt = $this->db->prepare("INSERT INTO user_credits (user_id, amount, description, type) VALUES (?, ?, ?, 'manual')");
        $stmt->execute([$user['id'], $amount, $description]);
        
        Session::flash('success', 'Crédit ajouté avec succès');
    }
    
    private function getTotalCredits() {
        $this->createCreditsTable();
        $stmt = $this->db->query("SELECT SUM(amount) as total FROM user_credits");
        return $stmt->fetch()['total'] ?? 0;
    }
    
    private function getUsedCredits() {
        $this->createCreditsTable();
        $stmt = $this->db->query("SELECT SUM(amount) as total FROM user_credits WHERE used_at IS NOT NULL");
        return $stmt->fetch()['total'] ?? 0;
    }
    
    private function getAvailableCredits() {
        $this->createCreditsTable();
        $stmt = $this->db->query("SELECT SUM(amount) as total FROM user_credits WHERE used_at IS NULL");
        return $stmt->fetch()['total'] ?? 0;
    }
    
    private function createCreditsTable() {
        try {
            $this->db->exec("CREATE TABLE IF NOT EXISTS user_credits (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                amount DECIMAL(10,2) NOT NULL,
                description TEXT,
                type VARCHAR(50) DEFAULT 'manual',
                used_at TIMESTAMP NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        } catch (PDOException $e) {
            error_log("Erreur création table user_credits: " . $e->getMessage());
        }
    }
    
    // Méthodes privées pour les cartes cadeaux
    private function getGiftCards($search, $status, $offset, $limit) {
        $this->createGiftCardsTable();
        
        $query = "
            SELECT gc.*, u.first_name, u.last_name, u.email as owner_email,
                   u2.first_name as buyer_first_name, u2.last_name as buyer_last_name, u2.email as buyer_email
            FROM gift_cards gc
            LEFT JOIN users u ON gc.user_id = u.id
            LEFT JOIN users u2 ON gc.bought_by_user_id = u2.id
            WHERE 1=1
        ";
        $params = [];
        
        if ($search) {
            $query .= " AND (gc.code LIKE ? OR u.email LIKE ? OR u2.email LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if ($status) {
            if ($status === 'used') {
                $query .= " AND gc.used_at IS NOT NULL";
            } elseif ($status === 'available') {
                $query .= " AND gc.used_at IS NULL";
            }
        }
        
        $query .= " ORDER BY gc.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    private function getGiftCardsCount($search, $status) {
        $this->createGiftCardsTable();
        
        $query = "SELECT COUNT(*) as count FROM gift_cards gc LEFT JOIN users u ON gc.user_id = u.id LEFT JOIN users u2 ON gc.bought_by_user_id = u2.id WHERE 1=1";
        $params = [];
        
        if ($search) {
            $query .= " AND (gc.code LIKE ? OR u.email LIKE ? OR u2.email LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if ($status) {
            if ($status === 'used') {
                $query .= " AND gc.used_at IS NOT NULL";
            } elseif ($status === 'available') {
                $query .= " AND gc.used_at IS NULL";
            }
        }
        
        try {
            $stmt = $this->db->prepare($query);
            $stmt->execute($params);
            return $stmt->fetch()['count'];
        } catch (PDOException $e) {
            error_log("Erreur getAlertsCount: " . $e->getMessage());
            return 0;
        }
    }
    
    private function createGiftCard() {
        $userEmail = trim($_POST['user_email'] ?? '');
        $amount = floatval($_POST['amount'] ?? 0);
        $message = trim($_POST['message'] ?? '');
        
        if (empty($userEmail) || $amount <= 0) {
            Session::flash('error', 'Données invalides');
            return;
        }
        
        // Rechercher l'utilisateur par email
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$userEmail]);
        $user = $stmt->fetch();
        
        if (!$user) {
            Session::flash('error', 'Utilisateur introuvable');
            return;
        }
        
        $this->createGiftCardsTable();
        
        // Générer un code unique
        $code = strtoupper(substr(md5(uniqid(rand(), true)), 0, 12));
        
        // Vérifier que le code n'existe pas déjà
        $stmt = $this->db->prepare("SELECT id FROM gift_cards WHERE code = ?");
        $stmt->execute([$code]);
        while ($stmt->fetch()) {
            $code = strtoupper(substr(md5(uniqid(rand(), true)), 0, 12));
            $stmt->execute([$code]);
        }
        
        $stmt = $this->db->prepare("INSERT INTO gift_cards (code, user_id, amount, message, bought_by_user_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$code, $user['id'], $amount, $message, $user['id']]);
        
        Session::flash('success', 'Carte cadeau créée avec succès. Code: ' . $code);
    }
    
    private function getTotalGiftCards() {
        $this->createGiftCardsTable();
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM gift_cards");
        return $stmt->fetch()['count'];
    }
    
    private function getUsedGiftCards() {
        $this->createGiftCardsTable();
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM gift_cards WHERE used_at IS NOT NULL");
        return $stmt->fetch()['count'];
    }
    
    private function getAvailableGiftCards() {
        $this->createGiftCardsTable();
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM gift_cards WHERE used_at IS NULL");
        return $stmt->fetch()['count'];
    }
    
    private function getTotalGiftCardsValue() {
        $this->createGiftCardsTable();
        $stmt = $this->db->query("SELECT SUM(amount) as total FROM gift_cards");
        return $stmt->fetch()['total'] ?? 0;
    }
    
    private function createGiftCardsTable() {
        try {
            $this->db->exec("CREATE TABLE IF NOT EXISTS gift_cards (
                id INT AUTO_INCREMENT PRIMARY KEY,
                code VARCHAR(20) UNIQUE NOT NULL,
                user_id INT NOT NULL,
                amount DECIMAL(10,2) NOT NULL,
                message TEXT,
                bought_by_user_id INT,
                used_at TIMESTAMP NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (bought_by_user_id) REFERENCES users(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        } catch (PDOException $e) {
            error_log("Erreur création table gift_cards: " . $e->getMessage());
        }
    }
    
    // Méthodes privées pour les parrainages
    private function getReferrals($search, $status, $offset, $limit) {
        $this->createReferralsTables();
        
        $query = "
            SELECT r.*, 
                   u1.first_name as referrer_first_name, u1.last_name as referrer_last_name, u1.email as referrer_email,
                   u2.first_name as referred_first_name, u2.last_name as referred_last_name, u2.email as referred_email,
                   urc.code as referral_code
            FROM referrals r
            LEFT JOIN users u1 ON r.referrer_id = u1.id
            LEFT JOIN users u2 ON r.referred_user_id = u2.id
            LEFT JOIN user_referral_codes urc ON r.referrer_id = urc.user_id
            WHERE 1=1
        ";
        $params = [];
        
        if ($search) {
            $query .= " AND (u1.email LIKE ? OR u2.email LIKE ? OR urc.code LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if ($status) {
            if ($status === 'completed') {
                $query .= " AND r.bonus_paid_at IS NOT NULL";
            } elseif ($status === 'pending') {
                $query .= " AND r.bonus_paid_at IS NULL";
            }
        }
        
        $query .= " ORDER BY r.created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    private function getReferralsCount($search, $status) {
        $this->createReferralsTables();
        
        $query = "SELECT COUNT(*) as count FROM referrals r LEFT JOIN users u1 ON r.referrer_id = u1.id LEFT JOIN users u2 ON r.referred_user_id = u2.id LEFT JOIN user_referral_codes urc ON r.referrer_id = urc.user_id WHERE 1=1";
        $params = [];
        
        if ($search) {
            $query .= " AND (u1.email LIKE ? OR u2.email LIKE ? OR urc.code LIKE ?)";
            $searchTerm = "%$search%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if ($status) {
            if ($status === 'completed') {
                $query .= " AND r.bonus_paid_at IS NOT NULL";
            } elseif ($status === 'pending') {
                $query .= " AND r.bonus_paid_at IS NULL";
            }
        }
        
        try {
            $stmt = $this->db->prepare($query);
            $stmt->execute($params);
            return $stmt->fetch()['count'];
        } catch (PDOException $e) {
            error_log("Erreur getAlertsCount: " . $e->getMessage());
            return 0;
        }
    }
    
    private function getTotalReferrals() {
        $this->createReferralsTables();
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM referrals");
        return $stmt->fetch()['count'];
    }
    
    private function getCompletedReferrals() {
        $this->createReferralsTables();
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM referrals WHERE bonus_paid_at IS NOT NULL");
        return $stmt->fetch()['count'];
    }
    
    private function getPendingReferrals() {
        $this->createReferralsTables();
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM referrals WHERE bonus_paid_at IS NULL");
        return $stmt->fetch()['count'];
    }
    
    private function getTotalBonusPaid() {
        $this->createReferralsTables();
        // Calculer le total des bonus payés (75€ par parrainage complété)
        $stmt = $this->db->query("SELECT COUNT(*) * 75 as total FROM referrals WHERE bonus_paid_at IS NOT NULL");
        return $stmt->fetch()['total'] ?? 0;
    }
    
    private function createReferralsTables() {
        try {
            // Table des codes de parrainage
            $this->db->exec("CREATE TABLE IF NOT EXISTS user_referral_codes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL UNIQUE,
                code VARCHAR(20) UNIQUE NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            
            // Table des parrainages
            $this->db->exec("CREATE TABLE IF NOT EXISTS referrals (
                id INT AUTO_INCREMENT PRIMARY KEY,
                referrer_id INT NOT NULL,
                referred_user_id INT NOT NULL,
                referral_code VARCHAR(20) NOT NULL,
                bonus_paid_at TIMESTAMP NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (referrer_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (referred_user_id) REFERENCES users(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        } catch (PDOException $e) {
            error_log("Erreur création tables referrals: " . $e->getMessage());
        }
    }
    
    /**
     * Nettoyer le HTML tout en préservant le formatage
     */
    private function sanitizeHtml($html) {
        if (empty($html)) {
            return '';
        }
        
        // Liste des balises autorisées
        $allowedTags = '<p><br><strong><b><em><i><u><s><strike><h1><h2><h3><h4><h5><h6><ul><ol><li><a><img><blockquote><div><span>';
        
        // Nettoyer le HTML en gardant seulement les balises autorisées
        $html = strip_tags($html, $allowedTags);
        
        // Nettoyer les attributs dangereux mais garder href, src, alt, title, style, class
        $html = preg_replace_callback('/<([a-z][a-z0-9]*)[^>]*>/i', function($matches) {
            $tag = $matches[1];
            $attributes = $matches[0];
            
            // Extraire les attributs autorisés
            $allowedAttrs = ['href', 'src', 'alt', 'title', 'style', 'class', 'target', 'rel'];
            $cleanAttrs = [];
            
            foreach ($allowedAttrs as $attr) {
                if (preg_match('/\s' . preg_quote($attr, '/') . '\s*=\s*["\']([^"\']*)["\']/i', $attributes, $attrMatches)) {
                    $value = htmlspecialchars($attrMatches[1], ENT_QUOTES, 'UTF-8');
                    $cleanAttrs[] = $attr . '="' . $value . '"';
                }
            }
            
            $cleanAttrsStr = !empty($cleanAttrs) ? ' ' . implode(' ', $cleanAttrs) : '';
            return '<' . $tag . $cleanAttrsStr . '>';
        }, $html);
        
        return $html;
    }
    
    /**
     * AJAX: Ajouter un départ
     */
    public function addDeparture() {
        $this->checkAdmin();
        header('Content-Type: application/json');
        
        try {
            $tripId = intval($_POST['trip_id'] ?? 0);
            if (!$tripId) {
                echo json_encode(['success' => false, 'message' => 'ID de voyage manquant']);
                exit;
            }
            
            $departureDate = $_POST['departure_date'] ?? '';
            $returnDate = $_POST['return_date'] ?? null;
            $price = !empty($_POST['price']) ? floatval(str_replace(',', '.', $_POST['price'])) : null;
            $availableSpots = intval($_POST['available_spots'] ?? 12);
            $isGuaranteed = isset($_POST['is_guaranteed']) ? 1 : 0;
            
            $stmt = $this->db->prepare("
                INSERT INTO trip_departures (trip_id, departure_date, return_date, price, available_spots, is_guaranteed, is_active)
                VALUES (?, ?, ?, ?, ?, ?, 1)
            ");
            $stmt->execute([$tripId, $departureDate, $returnDate, $price, $availableSpots, $isGuaranteed]);
            
            $departureId = $this->db->lastInsertId();
            
            // Créer automatiquement les vols pour les villes par défaut
            $this->createDefaultFlightsForDeparture($tripId, $departureId, $departureDate, $returnDate);
            
            echo json_encode(['success' => true, 'id' => $departureId]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }
    
    /**
     * Créer les vols par défaut pour un nouveau départ
     */
    private function createDefaultFlightsForDeparture($tripId, $departureId, $departureDate, $returnDate) {
        // Villes par défaut avec leurs prix
        $cities = [
            'Marseille' => ['airport' => 'MRS', 'price' => 3125.00],
            'Bruxelles' => ['airport' => 'BRU', 'price' => 3145.00],
            'Nice' => ['airport' => 'NCE', 'price' => 3145.00],
            'Lyon' => ['airport' => 'LYS', 'price' => 3155.00],
            'Genève' => ['airport' => 'GVA', 'price' => 3335.00],
            'Bâle-Mûlhouse' => ['airport' => 'BSL', 'price' => 3420.00],
            'Toulouse' => ['airport' => 'TLS', 'price' => 3475.00],
            'Paris' => ['airport' => 'CDG', 'price' => 3490.00],
            'Bordeaux' => ['airport' => 'BOD', 'price' => 3840.00],
            // Nantes exclu (prix non disponible)
        ];
        
        foreach ($cities as $cityName => $cityData) {
            $airport = $cityData['airport'];
            $price = $cityData['price'];
            
            // Calculer les dates de vol (vol aller la veille du départ, retour le jour du retour)
            $flightDepartureDate = date('Y-m-d', strtotime($departureDate . ' -1 day'));
            $flightReturnDate = $returnDate;
            
            $stmt = $this->db->prepare("
                INSERT INTO flights (
                    trip_id, departure_airport, arrival_airport, departure_date, return_date,
                    departure_time, arrival_time, return_departure_time, return_arrival_time,
                    airline, flight_number, price, available_seats, is_active
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $tripId,
                "$cityName ($airport)",
                'Destination',
                $flightDepartureDate,
                $flightReturnDate,
                '10:00:00',
                '12:00:00',
                '15:00:00',
                '17:00:00',
                'Compagnie Aérienne',
                'FL' . rand(1000, 9999),
                $price,
                20,
                1
            ]);
        }
    }
    
    /**
     * AJAX: Modifier un départ
     */
    public function updateDeparture() {
        $this->checkAdmin();
        header('Content-Type: application/json');
        
        try {
            $departureId = intval($_POST['departure_id'] ?? 0);
            if (!$departureId) {
                echo json_encode(['success' => false, 'message' => 'ID de départ manquant']);
                exit;
            }
            
            $departureDate = $_POST['departure_date'] ?? '';
            $returnDate = $_POST['return_date'] ?? null;
            $price = !empty($_POST['price']) ? floatval(str_replace(',', '.', $_POST['price'])) : null;
            $availableSpots = intval($_POST['available_spots'] ?? 12);
            $isGuaranteed = isset($_POST['is_guaranteed']) ? 1 : 0;
            
            $stmt = $this->db->prepare("
                UPDATE trip_departures 
                SET departure_date = ?, return_date = ?, price = ?, available_spots = ?, is_guaranteed = ?
                WHERE id = ?
            ");
            $stmt->execute([$departureDate, $returnDate, $price, $availableSpots, $isGuaranteed, $departureId]);
            
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }
    
    /**
     * AJAX: Supprimer un départ
     */
    public function deleteDepartureAjax() {
        $this->checkAdmin();
        header('Content-Type: application/json');
        
        try {
            $departureId = intval($_POST['departure_id'] ?? 0);
            if (!$departureId) {
                echo json_encode(['success' => false, 'message' => 'ID de départ manquant']);
                exit;
            }
            
            $stmt = $this->db->prepare("DELETE FROM trip_departures WHERE id = ?");
            $stmt->execute([$departureId]);
            
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }
    
    /**
     * AJAX: Ajouter un vol
     */
    public function addFlight() {
        $this->checkAdmin();
        header('Content-Type: application/json');
        
        try {
            $tripId = intval($_POST['trip_id'] ?? 0);
            if (!$tripId) {
                echo json_encode(['success' => false, 'message' => 'ID de voyage manquant']);
                exit;
            }
            
            $departureAirport = $_POST['departure_airport'] ?? '';
            $arrivalAirport = $_POST['arrival_airport'] ?? '';
            $departureDate = $_POST['departure_date'] ?? '';
            $returnDate = $_POST['return_date'] ?? null;
            $departureTime = $_POST['departure_time'] ?? null;
            $arrivalTime = $_POST['arrival_time'] ?? null;
            $returnDepartureTime = $_POST['return_departure_time'] ?? null;
            $returnArrivalTime = $_POST['return_arrival_time'] ?? null;
            $airline = $_POST['airline'] ?? null;
            $flightNumber = $_POST['flight_number'] ?? null;
            $price = !empty($_POST['price']) ? floatval(str_replace(',', '.', $_POST['price'])) : 0;
            $availableSeats = intval($_POST['available_seats'] ?? 0);
            
            $stmt = $this->db->prepare("
                INSERT INTO flights (trip_id, departure_airport, arrival_airport, departure_date, return_date,
                                    departure_time, arrival_time, return_departure_time, return_arrival_time,
                                    airline, flight_number, price, available_seats, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
            ");
            $stmt->execute([
                $tripId, $departureAirport, $arrivalAirport, $departureDate, $returnDate,
                $departureTime, $arrivalTime, $returnDepartureTime, $returnArrivalTime,
                $airline, $flightNumber, $price, $availableSeats
            ]);
            
            $flightId = $this->db->lastInsertId();
            echo json_encode(['success' => true, 'id' => $flightId]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }
    
    /**
     * AJAX: Modifier un vol
     */
    public function updateFlight() {
        $this->checkAdmin();
        header('Content-Type: application/json');
        
        try {
            $flightId = intval($_POST['flight_id'] ?? 0);
            if (!$flightId) {
                echo json_encode(['success' => false, 'message' => 'ID de vol manquant']);
                exit;
            }
            
            $departureAirport = $_POST['departure_airport'] ?? '';
            $arrivalAirport = $_POST['arrival_airport'] ?? '';
            $departureDate = $_POST['departure_date'] ?? '';
            $returnDate = $_POST['return_date'] ?? null;
            $departureTime = $_POST['departure_time'] ?? null;
            $arrivalTime = $_POST['arrival_time'] ?? null;
            $returnDepartureTime = $_POST['return_departure_time'] ?? null;
            $returnArrivalTime = $_POST['return_arrival_time'] ?? null;
            $airline = $_POST['airline'] ?? null;
            $flightNumber = $_POST['flight_number'] ?? null;
            $price = !empty($_POST['price']) ? floatval(str_replace(',', '.', $_POST['price'])) : 0;
            $availableSeats = intval($_POST['available_seats'] ?? 0);
            
            $stmt = $this->db->prepare("
                UPDATE flights 
                SET departure_airport = ?, arrival_airport = ?, departure_date = ?, return_date = ?,
                    departure_time = ?, arrival_time = ?, return_departure_time = ?, return_arrival_time = ?,
                    airline = ?, flight_number = ?, price = ?, available_seats = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $departureAirport, $arrivalAirport, $departureDate, $returnDate,
                $departureTime, $arrivalTime, $returnDepartureTime, $returnArrivalTime,
                $airline, $flightNumber, $price, $availableSeats, $flightId
            ]);
            
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }
    
    /**
     * AJAX: Modifier un vol (version simplifiée pour AJAX)
     */
    public function updateFlightAjax() {
        $this->checkAdmin();
        header('Content-Type: application/json');
        
        try {
            $flightId = intval($_POST['flight_id'] ?? 0);
            if (!$flightId) {
                echo json_encode(['success' => false, 'message' => 'ID de vol manquant']);
                exit;
            }
            
            $departureAirport = $_POST['departure_airport'] ?? '';
            $arrivalAirport = $_POST['arrival_airport'] ?? 'Destination';
            $departureDate = $_POST['departure_date'] ?? '';
            $returnDate = $_POST['return_date'] ?? null;
            $departureTime = $_POST['departure_time'] ?? null;
            $returnDepartureTime = $_POST['return_departure_time'] ?? null;
            $returnArrivalTime = $_POST['return_arrival_time'] ?? null;
            $airline = $_POST['airline'] ?? null;
            $flightNumber = $_POST['flight_number'] ?? null;
            $price = !empty($_POST['price']) ? floatval(str_replace(',', '.', $_POST['price'])) : 0;
            $availableSeats = intval($_POST['available_seats'] ?? 20);
            
            $stmt = $this->db->prepare("
                UPDATE flights 
                SET departure_airport = ?, arrival_airport = ?, departure_date = ?, return_date = ?,
                    departure_time = ?, return_departure_time = ?, return_arrival_time = ?,
                    airline = ?, flight_number = ?, price = ?, available_seats = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $departureAirport, $arrivalAirport, $departureDate, $returnDate,
                $departureTime, $returnDepartureTime, $returnArrivalTime,
                $airline, $flightNumber, $price, $availableSeats, $flightId
            ]);
            
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }
    
    /**
     * AJAX: Sauvegarder tous les vols d'un voyage (remplacement complet)
     */
    public function saveTripFlightsAjax() {
        $this->checkAdmin();
        header('Content-Type: application/json');
        
        try {
            // Récupérer les données JSON
            $input = file_get_contents('php://input');
            $data = json_decode($input, true);
            
            if (!$data || !isset($data['trip_id']) || !isset($data['flights'])) {
                echo json_encode(['success' => false, 'message' => 'Données JSON invalides']);
                exit;
            }
            
            $tripId = intval($data['trip_id']);
            $flights = $data['flights'];
            
            if (!$tripId) {
                echo json_encode(['success' => false, 'message' => 'ID de voyage manquant']);
                exit;
            }
            
            // Supprimer tous les vols existants
            $stmt = $this->db->prepare("DELETE FROM flights WHERE trip_id = ?");
            $stmt->execute([$tripId]);
            
            // Insérer les nouveaux vols
            if (!empty($flights)) {
                $stmt = $this->db->prepare("
                    INSERT INTO flights (
                        trip_id, departure_airport, arrival_airport, departure_date, return_date,
                        departure_time, return_departure_time, return_arrival_time,
                        airline, flight_number, price, available_seats, is_active
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
                ");
                
                foreach ($flights as $flight) {
                    if (empty($flight['departure_date'])) {
                        continue; // Ignorer les vols sans date
                    }
                    
                    $departureDate = $flight['departure_date'];
                    $returnDate = !empty($flight['return_date']) ? $flight['return_date'] : null;
                    $departureTime = !empty($flight['departure_time']) ? $flight['departure_time'] : null;
                    $returnDepartureTime = !empty($flight['return_departure_time']) ? $flight['return_departure_time'] : null;
                    $returnArrivalTime = !empty($flight['return_arrival_time']) ? $flight['return_arrival_time'] : null;
                    $price = !empty($flight['price']) ? floatval(str_replace(',', '.', $flight['price'])) : 0;
                    $availableSeats = !empty($flight['available_seats']) ? intval($flight['available_seats']) : 20;
                    
                    $stmt->execute([
                        $tripId,
                        $flight['departure_airport'] ?? '',
                        $flight['arrival_airport'] ?? '',
                        $departureDate,
                        $returnDate,
                        $departureTime,
                        $returnDepartureTime,
                        $returnArrivalTime,
                        $flight['airline'] ?? '',
                        $flight['flight_number'] ?? '',
                        $price,
                        $availableSeats
                    ]);
                }
            }
            
            echo json_encode(['success' => true, 'message' => count($flights) . ' vol(s) sauvegardé(s)']);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
    }
    
    /**
     * AJAX: Supprimer un vol
     */
    public function deleteFlightAjax() {
        $this->checkAdmin();
        header('Content-Type: application/json');
        
        try {
            $flightId = intval($_POST['flight_id'] ?? 0);
            if (!$flightId) {
                echo json_encode(['success' => false, 'message' => 'ID de vol manquant']);
                exit;
            }
            
            $stmt = $this->db->prepare("DELETE FROM flights WHERE id = ?");
            $stmt->execute([$flightId]);
            
            echo json_encode(['success' => true]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit;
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
    
    /**
     * Construit un tableau de vols à partir des données POST du formulaire
     * Version utilisant les données JSON du champ caché
     */
    private function buildFlightsArrayFromPost() {
        $flights = [];
        
        // Essayer d'abord les données JSON du champ caché
        if (isset($_POST['flights_data']) && !empty($_POST['flights_data'])) {
            $jsonData = json_decode($_POST['flights_data'], true);
            if (is_array($jsonData)) {
                foreach ($jsonData as $flight) {
                    // Nettoyer et valider les données
                    $cleanFlight = [
                        'departure_airport' => trim($flight['departure_airport'] ?? ''),
                        'arrival_airport' => trim($flight['arrival_airport'] ?? ''),
                        'departure_date' => trim($flight['departure_date'] ?? ''),
                        'return_date' => !empty(trim($flight['return_date'] ?? '')) ? trim($flight['return_date']) : null,
                        'departure_time' => !empty(trim($flight['departure_time'] ?? '')) ? trim($flight['departure_time']) : null,
                        'return_departure_time' => !empty(trim($flight['return_departure_time'] ?? '')) ? trim($flight['return_departure_time']) : null,
                        'return_arrival_time' => !empty(trim($flight['return_arrival_time'] ?? '')) ? trim($flight['return_arrival_time']) : null,
                        'price' => !empty(trim($flight['price'] ?? '')) ? floatval(str_replace(',', '.', $flight['price'])) : 0,
                        'airline' => trim($flight['airline'] ?? ''),
                        'flight_number' => trim($flight['flight_number'] ?? ''),
                        'available_seats' => !empty(trim($flight['available_seats'] ?? '')) ? intval($flight['available_seats']) : 20,
                        'is_active' => 1
                    ];
                    
                    // N'ajouter que si la date de départ est présente
                    if (!empty($cleanFlight['departure_date'])) {
                        $flights[] = $cleanFlight;
                    }
                }
            }
        }
        
        // Fallback: utiliser l'ancienne méthode si les données JSON ne sont pas disponibles
        if (empty($flights) && isset($_POST['flight_departure_date']) && is_array($_POST['flight_departure_date'])) {
            $departureDates = $_POST['flight_departure_date'];
            
            foreach ($departureDates as $index => $departureDate) {
                if (!empty(trim($departureDate))) {
                    $flights[] = [
                        'departure_airport' => $_POST['flight_departure_airport'][$index] ?? '',
                        'arrival_airport' => $_POST['flight_return_airport'][$index] ?? '',
                        'departure_date' => $departureDate,
                        'return_date' => $_POST['flight_return_date'][$index] ?? null,
                        'departure_time' => $_POST['flight_departure_time'][$index] ?? null,
                        'return_departure_time' => $_POST['flight_return_time'][$index] ?? null,
                        'return_arrival_time' => $_POST['flight_return_arrival_time'][$index] ?? null,
                        'price' => $_POST['flight_price'][$index] ?? 0,
                        'airline' => $_POST['flight_airline'][$index] ?? '',
                        'flight_number' => $_POST['flight_number'][$index] ?? '',
                        'available_seats' => $_POST['flight_seats'][$index] ?? 20,
                        'is_active' => 1
                    ];
                }
            }
        }
        
        return $flights;
    }
}

