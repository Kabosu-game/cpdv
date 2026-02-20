<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 107;

// Supprimer le premier départ (1424)
$db->prepare("DELETE FROM trip_departure_city_prices WHERE trip_id = ? AND trip_departure_id = ?")->execute([$tripId, 1424]);
echo "Supprimé: trip_departure_id=1424\n";

// Insérer pour le départ 1425 (05/03/2026)
$departureId = 1425;

$rows = [
    ['city_name' => 'Bruxelles', 'total_price' => 615],
    ['city_name' => 'Paris', 'total_price' => 665],
    ['city_name' => 'Genève', 'total_price' => 695],
    ['city_name' => 'Marseille', 'total_price' => 695],
    ['city_name' => 'Bâle-Mûlhouse', 'total_price' => 725],
    ['city_name' => 'Lyon', 'total_price' => 760],
    ['city_name' => 'Toulouse', 'total_price' => 760],
    ['city_name' => 'Nice', 'total_price' => 825],
    ['city_name' => 'Bordeaux', 'total_price' => 905],
    ['city_name' => 'Nantes', 'total_price' => 920],
];

$stmt = $db->prepare("INSERT INTO trip_departure_city_prices (trip_id, trip_departure_id, city_name, total_price, is_active)
    VALUES (?, ?, ?, ?, 1)
    ON DUPLICATE KEY UPDATE total_price = VALUES(total_price), is_active = 1");

foreach ($rows as $row) {
    $stmt->execute([$tripId, $departureId, $row['city_name'], $row['total_price']]);
}

echo "OK. trip_id={$tripId} trip_departure_id={$departureId} (2026-03-05) cities_upserted=10\n";
