<?php
require_once 'app/Database.php';

$db = Database::getInstance()->getConnection();

// Vérifier les assurances pour le voyage 186
$stmt = $db->prepare('SELECT id, trip_id, name, price, is_active FROM trip_insurances WHERE trip_id = 186 ORDER BY sort_order');
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "=== ASSURANCES POUR LE VOYAGE 186 ===\n";
foreach ($result as $insurance) {
    echo "ID: {$insurance['id']}, Name: {$insurance['name']}, Price: {$insurance['price']}, Active: {$insurance['is_active']}\n";
}

echo "\n=== AFFICHAGE JSON ===\n";
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>
