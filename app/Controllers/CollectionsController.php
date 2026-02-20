<?php

class CollectionsController {
    private $tripModel;
    private $categoryModel;
    
    public function __construct() {
        require_once __DIR__ . '/../Models/Trip.php';
        require_once __DIR__ . '/../Models/Category.php';
        $this->tripModel = new Trip();
        $this->categoryModel = new Category();
    }
    
    public function index() {
        $collectionSlug = $_GET['collection'] ?? '';
        
        // Si aucune collection spécifique, afficher toutes les collections
        if (empty($collectionSlug)) {
            $collections = $this->getCollections();
            $this->render('collections/index', [
                'collections' => $collections,
                'view_mode' => 'list'
            ]);
            return;
        }
        
        // Afficher les voyages de la collection sélectionnée
        $collection = $this->getCollectionBySlug($collectionSlug);
        if (!$collection) {
            header('Location: ' . APP_URL . '/collections');
            exit;
        }
        
        // Récupérer les voyages de cette collection (par catégorie)
        $trips = $this->getTripsByCollection($collectionSlug);
        
        $this->render('collections/index', [
            'collection' => $collection,
            'trips' => $trips,
            'view_mode' => 'trips'
        ]);
    }
    
    public function show() {
        // Cette méthode peut être utilisée pour afficher les détails d'une collection
        $this->index();
    }
    
    private function getCollections() {
        require_once __DIR__ . '/../Database.php';
        $db = Database::getInstance()->getConnection();
        
        try {
            // Créer la table si elle n'existe pas
            $db->exec("CREATE TABLE IF NOT EXISTS collections (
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
            
            $stmt = $db->query("SELECT * FROM collections ORDER BY sort_order ASC, name ASC");
            $collections = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Convertir au format attendu
            $result = [];
            foreach ($collections as $collection) {
                $result[$collection['name']] = [
                    'slug' => $collection['slug'],
                    'icon' => $collection['icon'],
                    'description' => $collection['description'] ?? '',
                    'image' => $collection['image'] ?? ''
                ];
            }
            
            // Si aucune collection en base, retourner les collections par défaut
            if (empty($result)) {
                return [
                    'Les élaireuses' => [
                        'slug' => 'elaireuses',
                        'icon' => 'fa-route',
                        'description' => 'Sillonner le monde sur les plus beaux circuits.',
                        'image' => 'elaireuses.jpg'
                    ],
                    'Les urbaines' => [
                        'slug' => 'urbaines',
                        'icon' => 'fa-city',
                        'description' => 'Explorer une ville mythique, en toute liberté.',
                        'image' => 'urbaines.jpg'
                    ],
                    'Les solaires' => [
                        'slug' => 'solaires',
                        'icon' => 'fa-sun',
                        'description' => 'Chiller et profiter des destinations ensoleillées.',
                        'image' => 'solaire.jpg'
                    ],
                    'Les polaires' => [
                        'slug' => 'polaires',
                        'icon' => 'fa-snowflake',
                        'description' => 'S\'émerveiller du froid, dans un cocon chaleureux.',
                        'image' => 'polaire.jpg'
                    ]
                ];
            }
            
            return $result;
        } catch (PDOException $e) {
            error_log("Erreur getCollections: " . $e->getMessage());
            // Retourner les collections par défaut en cas d'erreur
            return [
                'Les élaireuses' => ['slug' => 'elaireuses', 'icon' => 'fa-route', 'description' => 'Sillonner le monde sur les plus beaux circuits.', 'image' => 'elaireuses.jpg'],
                'Les urbaines' => ['slug' => 'urbaines', 'icon' => 'fa-city', 'description' => 'Explorer une ville mythique, en toute liberté.', 'image' => 'urbaines.jpg'],
                'Les solaires' => ['slug' => 'solaires', 'icon' => 'fa-sun', 'description' => 'Chiller et profiter des destinations ensoleillées.', 'image' => 'solaire.jpg'],
                'Les polaires' => ['slug' => 'polaires', 'icon' => 'fa-snowflake', 'description' => 'S\'émerveiller du froid, dans un cocon chaleureux.', 'image' => 'polaire.jpg']
            ];
        }
    }
    
    private function getCollectionBySlug($slug) {
        require_once __DIR__ . '/../Database.php';
        $db = Database::getInstance()->getConnection();
        
        try {
            // Créer la table si elle n'existe pas
            $db->exec("CREATE TABLE IF NOT EXISTS collections (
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
            
            $stmt = $db->prepare("SELECT * FROM collections WHERE slug = ?");
            $stmt->execute([$slug]);
            $collection = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($collection) {
                return [
                    'name' => $collection['name'],
                    'slug' => $collection['slug'],
                    'icon' => $collection['icon'],
                    'description' => $collection['description'] ?? '',
                    'image' => $collection['image'] ?? ''
                ];
            }
            
            // Si pas trouvé en base, chercher dans les collections par défaut
            $collections = $this->getCollections();
            foreach ($collections as $name => $data) {
                if ($data['slug'] === $slug) {
                    return array_merge($data, ['name' => $name]);
                }
            }
            
            return null;
        } catch (PDOException $e) {
            error_log("Erreur getCollectionBySlug: " . $e->getMessage());
            // Fallback sur les collections par défaut
            $collections = $this->getCollections();
            foreach ($collections as $name => $data) {
                if ($data['slug'] === $slug) {
                    return array_merge($data, ['name' => $name]);
                }
            }
            return null;
        }
    }
    
    private function getTripsByCollection($collectionSlug) {
        // Récupérer les voyages de la collection via les catégories
        require_once __DIR__ . '/../Database.php';
        $db = Database::getInstance()->getConnection();
        
        // Trouver la catégorie correspondant à la collection
        $stmt = $db->prepare("SELECT id FROM categories WHERE slug = ?");
        $stmt->execute([$collectionSlug]);
        $category = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($category) {
            // Récupérer les voyages de cette catégorie
            $stmt = $db->prepare("
                SELECT DISTINCT t.* 
                FROM trips t
                INNER JOIN trip_categories tc ON t.id = tc.trip_id
                WHERE tc.category_id = ? AND t.is_active = 1
                ORDER BY t.featured DESC, t.rating DESC, t.travelers_count DESC
            ");
            $stmt->execute([$category['id']]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
        
        // Si pas de catégorie trouvée, retourner un tableau vide
        return [];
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

