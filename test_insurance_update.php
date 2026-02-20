<?php
require_once 'app/Database.php';
require_once 'app/Controllers/AdminController.php';

// Simuler les données POST pour tester la mise à jour
$_POST = [
    'trip_id' => '186',
    'insurances' => [
        0 => [
            'id' => '1', // ID de l'assurance existante
            'name' => 'Assurance complète pour votre voyage (MODIFIÉE)',
            'description' => 'Assurance complète pour votre voyage',
            'price' => '150', // Changé de 250 à 150
            'logo_url' => '',
            'features' => "Annulation pour toute cause personnelle justifiée\nCouverture frais médicaux importants\nAssurance départs manqués, bagages abîmés\nAssistance téléphonique 24/24 et 7j/7"
        ]
    ]
];

$db = Database::getInstance()->getConnection();

// Test: Afficher avant
echo "=== AVANT LA MODIFICATION ===\n";
$stmt = $db->prepare('SELECT id, name, price FROM trip_insurances WHERE trip_id = 186');
$stmt->execute();
$before = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($before, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

// Test la logique de mise à jour
$tripId = 186;
$insurances = $_POST['insurances'];

// Récupérer les IDs des assurances existantes
$existingInsurances = [];
$stmt = $db->prepare("SELECT id FROM trip_insurances WHERE trip_id = ?");
$stmt->execute([$tripId]);
foreach ($stmt->fetchAll() as $row) {
    $existingInsurances[$row['id']] = true;
}

$submittedIds = [];
$sortOrder = 0;

if (!empty($insurances) && is_array($insurances)) {
    foreach ($insurances as $insurance) {
        if (empty($insurance['name'])) {
            continue;
        }
        
        $insuranceId = $insurance['id'] ?? null;
        $price = !empty($insurance['price']) && $insurance['price'] !== '' ? floatval(str_replace(',', '.', $insurance['price'])) : 0;
        $features = !empty($insurance['features']) ? implode("\n", is_array($insurance['features']) ? $insurance['features'] : [$insurance['features']]) : '';
        
        if ($insuranceId && isset($existingInsurances[$insuranceId])) {
            // UPDATE assurance existante
            echo "UPDATE: ID $insuranceId with price $price\n";
            $stmt = $db->prepare("
                UPDATE trip_insurances SET
                    name = ?, description = ?, price = ?, logo_url = ?, features = ?, sort_order = ?
                WHERE id = ? AND trip_id = ?
            ");
            $stmt->execute([
                $insurance['name'] ?? '',
                $insurance['description'] ?? '',
                $price,
                $insurance['logo_url'] ?? '',
                $features,
                $sortOrder,
                $insuranceId,
                $tripId
            ]);
            echo "UPDATE réussi!\n";
            $submittedIds[$insuranceId] = true;
        } else {
            // INSERT nouvelle assurance
            echo "INSERT: nouvelle assurance\n";
        }
        
        $sortOrder++;
    }
}

// Test: Afficher après
echo "\n=== APRÈS LA MODIFICATION ===\n";
$stmt = $db->prepare('SELECT id, name, price FROM trip_insurances WHERE trip_id = 186');
$stmt->execute();
$after = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($after, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
?>
