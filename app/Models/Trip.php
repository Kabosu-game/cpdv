<?php

class Trip {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function getAll($filters = []) {
        $sql = "SELECT DISTINCT t.* FROM trips t";
        $conditions = ["t.is_active = 1"];
        $params = [];
        
        // Filtre par catégorie
        if (!empty($filters['category'])) {
            $sql .= " INNER JOIN trip_categories tc ON t.id = tc.trip_id 
                      INNER JOIN categories c ON tc.category_id = c.id";
            $conditions[] = "c.slug = ?";
            $params[] = $filters['category'];
        }
        
        // Filtre par destination
        if (!empty($filters['destination'])) {
            $conditions[] = "t.destination LIKE ?";
            $params[] = '%' . $filters['destination'] . '%';
        }
        
        // Filtre par prix max
        if (!empty($filters['price_max'])) {
            $conditions[] = "t.price_from <= ?";
            $params[] = $filters['price_max'];
        }
        
        // Filtre par durée
        if (!empty($filters['duration_min'])) {
            $conditions[] = "t.duration_days >= ?";
            $params[] = $filters['duration_min'];
        }
        
        if (!empty($filters['duration_max'])) {
            $conditions[] = "t.duration_days <= ?";
            $params[] = $filters['duration_max'];
        }
        
        // Filtre vol inclus
        if (isset($filters['flight_included']) && $filters['flight_included'] !== '') {
            $conditions[] = "t.flight_included = ?";
            $params[] = $filters['flight_included'];
        }
        
        // Filtre départs garantis
        if (isset($filters['guaranteed']) && $filters['guaranteed'] == 1) {
            $conditions[] = "t.guaranteed_departure = 1";
        }
        
        // Filtre par rythme (pace)
        if (!empty($filters['pace'])) {
            // Mapper les valeurs du formulaire aux valeurs de la base
            $paceMap = [
                'detente' => ['détente', 'detente', 'tranquille', 'repos'],
                'modere' => ['modéré', 'modere', 'modere', 'modéré', 'modere'],
                'dynamique' => ['dynamique', 'actif', 'intensif', 'intense']
            ];
            $paceValues = $paceMap[$filters['pace']] ?? [$filters['pace']];
            
            // Chercher dans les champs description, short_description et title
            $paceConditions = [];
            foreach ($paceValues as $paceValue) {
                $paceConditions[] = "(t.description LIKE ? OR t.short_description LIKE ? OR t.title LIKE ?)";
                $params[] = '%' . $paceValue . '%';
                $params[] = '%' . $paceValue . '%';
                $params[] = '%' . $paceValue . '%';
            }
            $conditions[] = "(" . implode(" OR ", $paceConditions) . ")";
        }
        
        $sql .= " WHERE " . implode(" AND ", $conditions);
        
        // Tri
        $orderBy = "t.featured DESC, t.rating DESC, t.travelers_count DESC";
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'price_asc':
                    $orderBy = "t.price_from ASC";
                    break;
                case 'price_desc':
                    $orderBy = "t.price_from DESC";
                    break;
                case 'rating':
                    $orderBy = "t.rating DESC";
                    break;
                case 'popular':
                    $orderBy = "t.travelers_count DESC";
                    break;
            }
        }
        $sql .= " ORDER BY " . $orderBy;
        
        // Limite
        if (!empty($filters['limit'])) {
            $sql .= " LIMIT " . (int)$filters['limit'];
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
    
    public function getById($id, $activeOnly = true) {
        $sql = "SELECT * FROM trips WHERE id = ?";
        if ($activeOnly) {
            $sql .= " AND is_active = 1";
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function getBySlug($slug) {
        $stmt = $this->db->prepare("SELECT * FROM trips WHERE slug = ? AND is_active = 1");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }
    
    public function getCategories($tripId) {
        $stmt = $this->db->prepare("
            SELECT c.* FROM categories c
            INNER JOIN trip_categories tc ON c.id = tc.category_id
            WHERE tc.trip_id = ? AND c.is_active = 1
            ORDER BY c.sort_order
        ");
        $stmt->execute([$tripId]);
        return $stmt->fetchAll();
    }
    
    public function getCountries($tripId) {
        // Essayer d'abord la nouvelle table trip_countries
        try {
            $stmt = $this->db->prepare("
                SELECT country_name 
                FROM trip_countries 
                WHERE trip_id = ? 
                ORDER BY country_name
            ");
            $stmt->execute([$tripId]);
            $countries = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            // Si des pays trouvés, les retourner
            if (!empty($countries)) {
                return $countries;
            }
        } catch (PDOException $e) {
            // Table peut ne pas exister encore
        }
        
        // Fallback : retourner le pays de la colonne country (ancien format)
        $trip = $this->getById($tripId, false);
        if ($trip && !empty($trip['country'])) {
            return [$trip['country']];
        }
        
        return [];
    }
    
    public function getDepartures($tripId, $activeOnly = true) {
        $sql = "SELECT * FROM trip_departures WHERE trip_id = ?";
        if ($activeOnly) {
            $sql .= " AND is_active = 1 AND departure_date >= CURDATE()";
        }
        $sql .= " ORDER BY departure_date ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$tripId]);
        return $stmt->fetchAll();
    }
    
    public function getOptions($tripId) {
        $stmt = $this->db->prepare("
            SELECT * FROM trip_options 
            WHERE trip_id = ? 
            ORDER BY sort_order, option_type
        ");
        $stmt->execute([$tripId]);
        return $stmt->fetchAll();
    }
    
    public function getFeatured($limit = 3) {
        $stmt = $this->db->prepare("
            SELECT * FROM trips 
            WHERE is_active = 1 AND featured = 1 
            ORDER BY rating DESC, travelers_count DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    
    public function getRecentReservations($limit = 10) {
        // Essayer d'abord de récupérer les voyages avec réservations réelles
        $stmt = $this->db->prepare("
            SELECT t.*, r.created_at as reservation_date
            FROM trips t
            INNER JOIN reservations r ON t.id = r.trip_id
            WHERE t.is_active = 1
            ORDER BY r.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        $reservations = $stmt->fetchAll();
        
        // Si pas de réservations, retourner les derniers voyages ajoutés
        if (empty($reservations)) {
            $stmt = $this->db->prepare("
                SELECT t.*, t.created_at as reservation_date
                FROM trips t
                WHERE t.is_active = 1
                ORDER BY t.created_at DESC, t.id DESC
                LIMIT ?
            ");
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
        }
        
        return $reservations;
    }
    
    public function getBestSellers($limit = 3) {
        // Récupérer les voyages les plus populaires (par nombre de voyageuses ou rating)
        $stmt = $this->db->prepare("
            SELECT * FROM trips 
            WHERE is_active = 1 
            ORDER BY travelers_count DESC, rating DESC 
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    
    // Méthodes pour les assurances
    public function getInsurances($tripId) {
        $stmt = $this->db->prepare("
            SELECT * FROM trip_insurances 
            WHERE trip_id = ? AND is_active = 1 
            ORDER BY sort_order ASC, id ASC
        ");
        $stmt->execute([$tripId]);
        return $stmt->fetchAll();
    }
    
    public function saveInsurances($tripId, $insurances) {
        // Supprimer les assurances existantes
        $stmt = $this->db->prepare("DELETE FROM trip_insurances WHERE trip_id = ?");
        $stmt->execute([$tripId]);
        
        // Insérer les nouvelles assurances
        if (!empty($insurances)) {
            $sql = "INSERT INTO trip_insurances (trip_id, name, description, price, features, logo_url, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            
            foreach ($insurances as $index => $insurance) {
                if (!empty($insurance['name'])) {
                    $stmt->execute([
                        $tripId,
                        $insurance['name'] ?? '',
                        $insurance['description'] ?? '',
                        !empty($insurance['price']) ? floatval($insurance['price']) : null,
                        $insurance['features'] ?? '',
                        $insurance['logo_url'] ?? '',
                        $index
                    ]);
                }
            }
        }
        
        return true;
    }
    
    public function deleteInsurance($insuranceId) {
        $stmt = $this->db->prepare("DELETE FROM trip_insurances WHERE id = ?");
        return $stmt->execute([$insuranceId]);
    }
}

