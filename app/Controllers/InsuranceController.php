<?php
ob_clean();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../Auth.php';
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/../Session.php';

class InsuranceController {
    private $auth;
    private $db;
    
    public function __construct() {
        $this->auth = new Auth();
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function save() {
        $user = $this->auth->user();
        if (!$user || $user['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Accès refusé']);
            exit;
        }
        
        $action = $_POST['action'] ?? '';
        $tripId = intval($_POST['trip_id'] ?? 0);
        
        if (!$tripId) {
            echo json_encode(['success' => false, 'message' => 'ID de voyage manquant']);
            exit;
        }
        
        $this->createTripInsurancesTable();
        
        switch ($action) {
            case 'create_insurance':
                $this->createInsurance($tripId);
                break;
            case 'update_insurance':
                $this->updateInsurance($tripId);
                break;
            case 'delete_insurance':
                $this->deleteInsurance($tripId);
                break;
            default:
                echo json_encode(['success' => false, 'message' => 'Action inconnue']);
                exit;
        }
    }
    
    private function createInsurance($tripId) {
        $name = $_POST['name'] ?? '';
        $price = $_POST['price'] ?? '0';
        $description = $_POST['description'] ?? '';
        
        if (empty($name)) {
            echo json_encode(['success' => false, 'message' => 'Le nom est requis']);
            exit;
        }
        
        $price = floatval(str_replace(',', '.', $price));
        
        try {
            $stmt = $this->db->prepare("
                INSERT INTO trip_insurances (trip_id, name, description, price, is_active, sort_order)
                VALUES (?, ?, ?, ?, 1, (SELECT COALESCE(MAX(sort_order), -1) + 1 FROM trip_insurances WHERE trip_id = ?))
            ");
            $stmt->execute([$tripId, $name, $description, $price, $tripId]);
            echo json_encode(['success' => true, 'message' => 'Assurance créée']);
            exit;
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
            exit;
        }
    }
    
    private function updateInsurance($tripId) {
        $insuranceId = intval($_POST['insurance_id'] ?? 0);
        $name = $_POST['name'] ?? '';
        $price = $_POST['price'] ?? '0';
        $description = $_POST['description'] ?? '';
        
        if (!$insuranceId) {
            echo json_encode(['success' => false, 'message' => 'ID d\'assurance manquant']);
            exit;
        }
        
        if (empty($name)) {
            echo json_encode(['success' => false, 'message' => 'Le nom est requis']);
            exit;
        }
        
        $price = floatval(str_replace(',', '.', $price));
        
        try {
            $stmt = $this->db->prepare("
                UPDATE trip_insurances SET name = ?, description = ?, price = ?
                WHERE id = ? AND trip_id = ?
            ");
            $result = $stmt->execute([$name, $description, $price, $insuranceId, $tripId]);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Assurance mise à jour']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Impossible de mettre à jour']);
            }
            exit;
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
            exit;
        }
    }
    
    private function deleteInsurance($tripId) {
        $insuranceId = intval($_POST['insurance_id'] ?? 0);
        
        if (!$insuranceId) {
            echo json_encode(['success' => false, 'message' => 'ID d\'assurance manquant']);
            exit;
        }
        
        try {
            $stmt = $this->db->prepare("DELETE FROM trip_insurances WHERE id = ? AND trip_id = ?");
            $result = $stmt->execute([$insuranceId, $tripId]);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Assurance supprimée']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Impossible de supprimer']);
            }
            exit;
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
            exit;
        }
    }
    
    private function createTripInsurancesTable() {
        try {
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
                INDEX idx_trip_id (trip_id),
                INDEX idx_active (is_active)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        } catch (Exception $e) {
            // Table exists, continue
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new InsuranceController();
    $controller->save();
}
