<?php

class DestinationsController {
    private $tripModel;
    private $categoryModel;
    
    public function __construct() {
        require_once __DIR__ . '/../Models/Trip.php';
        require_once __DIR__ . '/../Models/Category.php';
        $this->tripModel = new Trip();
        $this->categoryModel = new Category();
    }
    
    public function index() {
        // Vérifier si c'est une recherche avec filtres
        $destination = $_GET['destination'] ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo = $_GET['date_to'] ?? '';
        $collection = $_GET['collection'] ?? '';
        $rythme = $_GET['rythme'] ?? '';
        
        // Si des filtres de recherche sont présents, afficher les résultats
        if (!empty($destination) || !empty($dateFrom) || !empty($dateTo) || !empty($collection) || !empty($rythme)) {
            $filters = [];
            
            if (!empty($destination)) {
                $filters['destination'] = $destination;
            }
            
            if (!empty($collection)) {
                // Convertir le slug de collection en catégorie
                $filters['category'] = $collection;
            }
            
            if (!empty($rythme)) {
                $filters['pace'] = $rythme; // detente, modere, dynamique
            }
            
            // Récupérer les voyages avec les filtres
            $trips = $this->tripModel->getAll($filters);
            
            // Filtrer par dates si spécifiées
            if (!empty($dateFrom) || !empty($dateTo)) {
                $trips = $this->filterTripsByDates($trips, $dateFrom, $dateTo);
            }
            
            $geography = $this->getGeographyStructure();
            $countryCounts = $this->getCountriesCounts();
            $this->render('destinations/index', [
                'geography' => $geography,
                'countryCounts' => $countryCounts,
                'trips' => $trips,
                'view_mode' => 'trips',
                'search_filters' => [
                    'destination' => $destination,
                    'date_from' => $dateFrom,
                    'date_to' => $dateTo,
                    'collection' => $collection,
                    'rythme' => $rythme
                ]
            ]);
            return;
        }
        
        // Récupérer les paramètres de navigation hiérarchique
        $continent = $_GET['continent'] ?? '';
        $country = $_GET['pays'] ?? '';
        $city = $_GET['ville'] ?? '';
        
        // Si aucun paramètre, afficher le menu principal des continents
        if (empty($continent) && empty($country) && empty($city)) {
            $geography = $this->getGeographyStructure();
            $countryCounts = $this->getCountriesCounts();
            $this->render('destinations/index', [
                'geography' => $geography,
                'countryCounts' => $countryCounts,
                'view_mode' => 'continents'
            ]);
            return;
        }
        
        // Si continent sélectionné, afficher les pays
        if (!empty($continent) && empty($country) && empty($city)) {
            $geography = $this->getGeographyStructure();
            // Utiliser la structure géographique pour obtenir les pays
            $countries = $geography[$continent] ?? [];
            
            // Si "Les Îles" est sélectionné, utiliser la liste fixe des pays
            if ($continent === 'Les Îles') {
                $countries = [
                    'Cuba',
                    'Guadeloupe',
                    'Île Maurice, Rodrigues',
                    'Indonésie',
                    'Islande',
                    'Japon',
                    'Madagascar',
                    'Madère',
                    'Maldives',
                    'Panama',
                    'Polynésie française',
                    'République Dominicaine',
                    'Réunion',
                    'Sri Lanka',
                    'Zanzibar'
                ];
            }
            // Si aucun pays trouvé, essayer de récupérer depuis la base de données
            else if (empty($countries)) {
                require_once __DIR__ . '/../Database.php';
                $db = Database::getInstance()->getConnection();
                try {
                    // Créer la table trip_countries si elle n'existe pas
                    $db->exec("CREATE TABLE IF NOT EXISTS trip_countries (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        trip_id INT NOT NULL,
                        country_name VARCHAR(100) NOT NULL,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
                        UNIQUE KEY unique_trip_country (trip_id, country_name),
                        INDEX idx_trip_id (trip_id),
                        INDEX idx_country_name (country_name)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
                    
                    // Récupérer les pays depuis trip_countries ET la colonne country (pour compatibilité)
                    $stmt = $db->prepare("
                        SELECT DISTINCT tc.country_name as country
                        FROM trip_countries tc
                        INNER JOIN trips t ON tc.trip_id = t.id
                        WHERE t.continent = ? AND t.is_active = 1
                        UNION
                        SELECT DISTINCT t.country
                        FROM trips t
                        WHERE t.continent = ? AND t.country IS NOT NULL AND t.country != '' AND t.is_active = 1
                        ORDER BY country
                    ");
                    $stmt->execute([$continent, $continent]);
                    $countries = $stmt->fetchAll(PDO::FETCH_COLUMN);
                } catch (PDOException $e) {
                    $countries = [];
                }
            }
            
            $this->render('destinations/index', [
                'geography' => $geography,
                'selected_continent' => $continent,
                'countries' => $countries,
                'view_mode' => 'countries'
            ]);
            return;
        }
        
        // Si pays sélectionné, afficher directement les voyages (pas de villes intermédiaires)
        if (!empty($continent) && !empty($country) && empty($city)) {
            $geography = $this->getGeographyStructure();
            // Afficher directement les voyages du pays
            $trips = $this->getTripsByCountry($continent, $country);
            
            // Récupérer les catégories pour chaque voyage
            $db = Database::getInstance()->getConnection();
            foreach ($trips as &$trip) {
                $stmt = $db->prepare("
                    SELECT c.name, c.slug, c.icon
                    FROM categories c
                    INNER JOIN trip_categories tc ON c.id = tc.category_id
                    WHERE tc.trip_id = ?
                    ORDER BY c.name
                ");
                $stmt->execute([$trip['id']]);
                $trip['categories'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            unset($trip);
            
            $this->render('destinations/index', [
                'geography' => $geography,
                'selected_continent' => $continent,
                'selected_country' => $country,
                'selected_city' => $country,
                'trips' => $trips,
                'view_mode' => 'trips'
            ]);
            return;
        }
        
        // Si ville sélectionnée, afficher les voyages
        if (!empty($continent) && !empty($country) && !empty($city)) {
            $geography = $this->getGeographyStructure();
            $trips = $this->getTripsByCity($continent, $country, $city);
            $this->render('destinations/index', [
                'geography' => $geography,
                'selected_continent' => $continent,
                'selected_country' => $country,
                'selected_city' => $city,
                'trips' => $trips,
                'view_mode' => 'trips'
            ]);
            return;
        }
    }
    
    private function getGeographyStructure() {
        require_once __DIR__ . '/../Database.php';
        $db = Database::getInstance()->getConnection();
        
        try {
            // Créer les tables si elles n'existent pas
            $db->exec("CREATE TABLE IF NOT EXISTS continents (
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
            
            $db->exec("CREATE TABLE IF NOT EXISTS countries (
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
            
            // Récupérer les continents avec leurs pays
            $stmt = $db->query("
                SELECT c.name, 
                       GROUP_CONCAT(co.name ORDER BY co.name SEPARATOR '|||') as countries
                FROM continents c
                LEFT JOIN countries co ON c.id = co.continent_id
                GROUP BY c.id, c.name
                ORDER BY c.name ASC
            ");
            $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $geography = [];
            foreach ($results as $row) {
                $countries = !empty($row['countries']) ? explode('|||', $row['countries']) : [];
                $geography[$row['name']] = $countries;
            }
            
            // Si aucune donnée en base, retourner la structure par défaut
            if (empty($geography)) {
                return [
                    'AFRIQUE' => ['Afrique du Sud', 'Île Maurice, Rodrigues', 'Kenya', 'Madagascar', 'Maroc', 'Namibie', 'Réunion', 'Sénégal', 'Tanzanie', 'Tunisie', 'Zanzibar'],
                    'AMERIQUE' => ['Bolivie', 'Brésil', 'Colombie', 'Costa Rica', 'Cuba', 'États-Unis', 'Guadeloupe', 'Mexique', 'République Dominicaine'],
                    'ASIE' => ['Cambodge', 'Corée du Sud', 'Inde', 'Indonésie', 'Japon', 'Maldives', 'Mongolie', 'Ouzbékistan', 'Sri Lanka', 'Thaïlande', 'Vietnam'],
                    'EUROPE' => ['Albanie', 'Espagne', 'Estonie', 'Finlande', 'France', 'Grèce', 'Hongrie', 'Islande', 'Italie', 'Lettonie', 'Madère', 'Norvège', 'Portugal', 'Suède'],
                    'Les Îles' => ['Cuba', 'Guadeloupe', 'Île Maurice, Rodrigues', 'Indonésie', 'Islande', 'Japon', 'Madagascar', 'Madère', 'Maldives', 'Polynésie française', 'République Dominicaine', 'Réunion', 'Sri Lanka', 'Zanzibar'],
                    'Moyen Orient' => ['Égypte', 'Jordanie', 'Oman'],
                    'Océanie' => ['Polynésie française']
                ];
            }
            
            return $geography;
        } catch (PDOException $e) {
            error_log("Erreur getGeographyStructure: " . $e->getMessage());
            // Retourner la structure par défaut en cas d'erreur
            return [
                'AFRIQUE' => ['Afrique du Sud', 'Île Maurice, Rodrigues', 'Kenya', 'Madagascar', 'Maroc', 'Namibie', 'Réunion', 'Sénégal', 'Tanzanie', 'Tunisie', 'Zanzibar'],
                'AMERIQUE' => ['Bolivie', 'Brésil', 'Colombie', 'Costa Rica', 'Cuba', 'États-Unis', 'Guadeloupe', 'Mexique', 'République Dominicaine'],
                'ASIE' => ['Cambodge', 'Corée du Sud', 'Inde', 'Indonésie', 'Japon', 'Maldives', 'Mongolie', 'Ouzbékistan', 'Sri Lanka', 'Thaïlande', 'Vietnam'],
                'EUROPE' => ['Albanie', 'Espagne', 'Estonie', 'Finlande', 'France', 'Grèce', 'Hongrie', 'Islande', 'Italie', 'Lettonie', 'Madère', 'Norvège', 'Portugal', 'Suède'],
                'Les Îles' => ['Cuba', 'Guadeloupe', 'Île Maurice, Rodrigues', 'Indonésie', 'Islande', 'Japon', 'Madagascar', 'Madère', 'Maldives', 'Polynésie française', 'République Dominicaine', 'Réunion', 'Sri Lanka', 'Zanzibar'],
                'Moyen Orient' => ['Égypte', 'Jordanie', 'Oman'],
                'Océanie' => ['Polynésie française']
            ];
        }
    }
    
    private function getCitiesByCountry($continent, $country) {
        require_once __DIR__ . '/../Database.php';
        $db = Database::getInstance()->getConnection();
        // Vérifier si la colonne city existe
        try {
            $stmt = $db->prepare("
                SELECT DISTINCT city 
                FROM trips 
                WHERE continent = ? AND country = ? AND city IS NOT NULL AND city != '' AND is_active = 1 
                ORDER BY city
            ");
            $stmt->execute([$continent, $country]);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            // Si la colonne n'existe pas encore, retourner un tableau vide
            return [];
        }
    }
    
    private function getTripsByCountry($continent, $country) {
        require_once __DIR__ . '/../Database.php';
        $db = Database::getInstance()->getConnection();
        try {
            // Créer la table trip_countries si elle n'existe pas
            $db->exec("CREATE TABLE IF NOT EXISTS trip_countries (
                id INT AUTO_INCREMENT PRIMARY KEY,
                trip_id INT NOT NULL,
                country_name VARCHAR(100) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
                UNIQUE KEY unique_trip_country (trip_id, country_name),
                INDEX idx_trip_id (trip_id),
                INDEX idx_country_name (country_name)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            
            // Si "Les Îles" est sélectionné, chercher par pays uniquement (sans filtre de continent)
            // car les voyages des îles peuvent avoir différents continents géographiques
            if ($continent === 'Les Îles') {
                $stmt = $db->prepare("
                    SELECT DISTINCT t.* 
                    FROM trips t
                    LEFT JOIN trip_countries tc ON t.id = tc.trip_id
                    WHERE t.is_active = 1 
                    AND (
                        tc.country_name = ? 
                        OR t.country = ?
                    )
                    ORDER BY t.title
                ");
                $stmt->execute([$country, $country]);
            } else {
                // Rechercher les voyages qui ont ce pays dans trip_countries OU dans la colonne country (pour compatibilité)
                $stmt = $db->prepare("
                    SELECT DISTINCT t.* 
                    FROM trips t
                    LEFT JOIN trip_countries tc ON t.id = tc.trip_id
                    WHERE t.continent = ? 
                    AND t.is_active = 1 
                    AND (
                        tc.country_name = ? 
                        OR t.country = ?
                    )
                    ORDER BY t.title
                ");
                $stmt->execute([$continent, $country, $country]);
            }
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getTripsByCountry: " . $e->getMessage());
            return [];
        }
    }
    
    private function getTripsByCity($continent, $country, $city) {
        require_once __DIR__ . '/../Database.php';
        $db = Database::getInstance()->getConnection();
        try {
            // Si city est vide ou égal au country, chercher par country
            if (empty($city) || $city === $country) {
                return $this->getTripsByCountry($continent, $country);
            }
            $stmt = $db->prepare("
                SELECT * 
                FROM trips 
                WHERE continent = ? AND country = ? AND (city = ? OR city IS NULL OR city = '') AND is_active = 1 
                ORDER BY title
            ");
            $stmt->execute([$continent, $country, $city]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    public function category() {
        $categorySlug = $_GET['slug'] ?? '';
        $category = $this->categoryModel->getBySlug($categorySlug);
        
        if (!$category) {
            header('Location: ' . APP_URL . '/destinations');
            exit;
        }
        
        $filters = [
            'category' => $categorySlug,
            'sort' => $_GET['tri'] ?? 'popular'
        ];
        
        $trips = $this->tripModel->getAll($filters);
        $categories = $this->categoryModel->getAll();
        $destinations = $this->getUniqueDestinations();
        
        $this->render('destinations/category', [
            'category' => $category,
            'categories' => $categories,
            'trips' => $trips,
            'destinations' => $destinations,
            'filters' => $filters
        ]);
    }
    
    public function show() {
        $tripSlug = $_GET['slug'] ?? '';
        $trip = $this->tripModel->getBySlug($tripSlug);
        
        if (!$trip) {
            http_response_code(404);
            require_once __DIR__ . '/../../views/errors/404.php';
            return;
        }
        
        $categories = $this->tripModel->getCategories($trip['id']);
        $departures = $this->tripModel->getDepartures($trip['id']);
        $options = $this->tripModel->getOptions($trip['id']);
        $countries = $this->tripModel->getCountries($trip['id']);

        // Récupérer les images de galerie
        require_once __DIR__ . '/../Database.php';
        $db = Database::getInstance()->getConnection();

        $flightsByDeparture = [];
        $cityPricesByDeparture = [];

        try {
            $checkTable = $db->query("SHOW TABLES LIKE 'trip_departure_city_prices'");
            $hasCityPricesTable = $checkTable->rowCount() > 0;
        } catch (PDOException $e) {
            $hasCityPricesTable = false;
        }

        if ($hasCityPricesTable) {
            try {
                $stmt = $db->prepare("SELECT * FROM trip_departure_city_prices WHERE trip_id = ? ORDER BY total_price ASC, city_name ASC");
                $stmt->execute([$trip['id']]);
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                foreach ($rows as $row) {
                    $depId = intval($row['trip_departure_id'] ?? 0);
                    if (!$depId) {
                        continue;
                    }
                    $cityName = trim($row['city_name'] ?? '');
                    if ($cityName === '') {
                        continue;
                    }
                    $cityPricesByDeparture[$depId][] = $row;
                }
            } catch (PDOException $e) {
                $cityPricesByDeparture = [];
            }
        }

        try {
            $stmt = $db->prepare("SELECT * FROM flights WHERE trip_id = ? AND is_active = 1 ORDER BY departure_date ASC, price ASC, departure_time ASC");
            $stmt->execute([$trip['id']]);
            $tripFlights = $stmt->fetchAll(PDO::FETCH_ASSOC);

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

            foreach ($departures as $departure) {
                $departureId = intval($departure['id']);
                $departureDate = $departure['departure_date'] ?? null;
                if (!$departureDate) {
                    continue;
                }

                $dateObj = new DateTime($departureDate);
                $dateMinus1 = (clone $dateObj)->modify('-1 day')->format('Y-m-d');
                $dateMinus2 = (clone $dateObj)->modify('-2 day')->format('Y-m-d');
                $allowedDates = [$departureDate, $dateMinus1, $dateMinus2];

                $departureFlights = array_values(array_filter($tripFlights, function ($flight) use ($departureId, $allowedDates) {
                    $flightDate = $flight['departure_date'] ?? null;
                    $byDate = $flightDate && in_array($flightDate, $allowedDates, true);
                    $byDepartureId = isset($flight['trip_departure_id']) && intval($flight['trip_departure_id']) === $departureId;
                    return $byDepartureId || $byDate;
                }));

                if (empty($departureFlights)) {
                    continue;
                }

                foreach ($departureFlights as $flight) {
                    $airportCode = trim($flight['departure_airport'] ?? '');
                    $cityName = $airportToCity[$airportCode] ?? ($airportCode !== '' ? $airportCode : '');
                    if ($cityName === '') {
                        continue;
                    }
                    $flightsByDeparture[$departureId][$cityName][] = $flight;
                }

                if (isset($flightsByDeparture[$departureId])) {
                    ksort($flightsByDeparture[$departureId]);
                }
            }
        } catch (PDOException $e) {
            $flightsByDeparture = [];
        }
        
        // Créer la table si elle n'existe pas
        try {
            $db->exec("CREATE TABLE IF NOT EXISTS trip_images (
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
        } catch (PDOException $e) {
            // Table peut déjà exister
        }
        
        // Récupérer les images uniques (éviter les doublons)
        $stmt = $db->prepare("SELECT DISTINCT id, trip_id, image_url, alt_text, sort_order, created_at 
                              FROM trip_images 
                              WHERE trip_id = ? 
                              ORDER BY sort_order ASC, id ASC");
        $stmt->execute([$trip['id']]);
        $galleryImages = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Supprimer les doublons basés sur image_url ET vérifier que le fichier existe
        $uniqueImages = [];
        $seenUrls = [];
        $basePath = dirname(dirname(__DIR__)); // Racine du projet
        foreach ($galleryImages as $img) {
            // Vérifier que le fichier existe avant de l'inclure
            $fullPath = $basePath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $img['image_url']);
            $fileExists = file_exists($fullPath);
            
            // Ne garder que les images uniques ET qui existent
            if (!in_array($img['image_url'], $seenUrls) && $fileExists) {
                $uniqueImages[] = $img;
                $seenUrls[] = $img['image_url'];
            }
        }
        $galleryImages = $uniqueImages;
        
        // Vérifier si l'utilisateur est connecté et si le voyage est en favoris
        require_once __DIR__ . '/../Auth.php';
        $auth = new Auth();
        $user = $auth->check() ? $auth->user() : null;
        
        $isFavorite = false;
        if ($user) {
            $stmt = $db->prepare("SELECT id FROM favorites WHERE user_id = ? AND trip_id = ?");
            $stmt->execute([$user['id'], $trip['id']]);
            $isFavorite = $stmt->fetch() !== false;
        }
        
        $this->render('destinations/show', [
            'trip' => $trip,
            'categories' => $categories,
            'departures' => $departures,
            'options' => $options,
            'gallery_images' => $galleryImages,
            'user' => $user,
            'is_favorite' => $isFavorite,
            'countries' => $countries,
            'flights_by_departure' => $flightsByDeparture,
            'city_prices_by_departure' => $cityPricesByDeparture
        ]);
    }
    
    private function filterTripsByDates($trips, $dateFrom, $dateTo) {
        require_once __DIR__ . '/../Database.php';
        $db = Database::getInstance()->getConnection();
        $filteredTrips = [];
        
        foreach ($trips as $trip) {
            // Récupérer les départs du voyage
            $stmt = $db->prepare("
                SELECT departure_date 
                FROM departures 
                WHERE trip_id = ? 
                AND is_active = 1 
                AND available_seats > 0
                AND departure_date >= CURDATE()
            ");
            $stmt->execute([$trip['id']]);
            $departures = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            $hasValidDeparture = false;
            foreach ($departures as $departureDate) {
                $depDate = new DateTime($departureDate);
                $valid = true;
                
                if (!empty($dateFrom)) {
                    $fromDate = new DateTime($dateFrom);
                    if ($depDate < $fromDate) {
                        $valid = false;
                    }
                }
                
                if (!empty($dateTo)) {
                    $toDate = new DateTime($dateTo);
                    // Calculer la date de retour approximative (départ + durée)
                    $returnDate = clone $depDate;
                    $returnDate->modify('+' . $trip['duration_days'] . ' days');
                    if ($returnDate > $toDate) {
                        $valid = false;
                    }
                }
                
                if ($valid) {
                    $hasValidDeparture = true;
                    break;
                }
            }
            
            if ($hasValidDeparture || (empty($dateFrom) && empty($dateTo))) {
                $filteredTrips[] = $trip;
            }
        }
        
        return $filteredTrips;
    }
    
    private function getUniqueDestinations() {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT DISTINCT destination FROM trips WHERE is_active = 1 ORDER BY destination");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
    
    private function getCountriesCounts() {
        require_once __DIR__ . '/../Database.php';
        $db = Database::getInstance()->getConnection();
        
        try {
            // Créer la table trip_countries si elle n'existe pas
            $db->exec("CREATE TABLE IF NOT EXISTS trip_countries (
                id INT AUTO_INCREMENT PRIMARY KEY,
                trip_id INT NOT NULL,
                country_name VARCHAR(100) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
                UNIQUE KEY unique_trip_country (trip_id, country_name),
                INDEX idx_trip_id (trip_id),
                INDEX idx_country_name (country_name)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
            
            $counts = [];
            
            // Récupérer les continents depuis la table ou par défaut
            $continents = [
                'AFRIQUE', 'AMERIQUE', 'ASIE', 'EUROPE', 'Les Îles', 'Moyen Orient', 'Océanie'
            ];
            
            foreach ($continents as $continent) {
                // Compter les pays distincts pour ce continent
                $stmt = $db->prepare("
                    SELECT COUNT(DISTINCT country_name) as count
                    FROM (
                        SELECT DISTINCT tc.country_name as country_name
                        FROM trip_countries tc
                        INNER JOIN trips t ON tc.trip_id = t.id
                        WHERE t.continent = ? AND t.is_active = 1
                        UNION
                        SELECT DISTINCT t.country
                        FROM trips t
                        WHERE t.continent = ? AND t.country IS NOT NULL AND t.country != '' AND t.is_active = 1
                    ) as distinct_countries
                ");
                $stmt->execute([$continent, $continent]);
                $result = $stmt->fetch(PDO::FETCH_ASSOC);
                $counts[$continent] = $result['count'] ?? 0;
            }
            
            return $counts;
        } catch (PDOException $e) {
            error_log("Erreur getCountriesCounts: " . $e->getMessage());
            // Retourner des zéros en cas d'erreur
            $continents = ['AFRIQUE', 'AMERIQUE', 'ASIE', 'EUROPE', 'Les Îles', 'Moyen Orient', 'Océanie'];
            return array_fill_keys($continents, 0);
        }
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

