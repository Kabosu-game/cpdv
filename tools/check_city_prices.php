<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$stmt = $db->query('SELECT * FROM trip_departure_city_prices WHERE trip_id = 104');
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Nombre de lignes: " . count($rows) . "\n";
foreach ($rows as $row) {
    echo "ID: {$row['id']} | Departure: {$row['trip_departure_id']} | Ville: {$row['city_name']} | Prix: {$row['total_price']} | Actif: {$row['is_active']}\n";
}
