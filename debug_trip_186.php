<?php
require_once 'app/Database.php';

$db = Database::getInstance()->getConnection();

echo "=== ASSURANCES POUR LE VOYAGE 186 ===\n";
$stmt = $db->prepare('SELECT id, trip_id, name, price, is_active FROM trip_insurances WHERE trip_id = 186 ORDER BY sort_order');
$stmt->execute();
$insurances = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($insurances, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n";

// Afficher aussi en format lisible
foreach ($insurances as $ins) {
    echo "- {$ins['name']}: {$ins['price']}€ (Active: {$ins['is_active']})\n";
}

echo "\n=== INFORMATION DU VOYAGE 186 ===\n";
$stmt = $db->prepare('SELECT id, title, price_from FROM trips WHERE id = 186');
$stmt->execute();
$trip = $stmt->fetch(PDO::FETCH_ASSOC);
if ($trip) {
    echo "Titre: {$trip['title']}\n";
    echo "Prix de base: {$trip['price_from']}€\n";
}
?>
