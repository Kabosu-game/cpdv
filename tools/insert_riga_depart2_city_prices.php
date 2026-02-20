<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 107;
$departureId = 1426; // 2026-03-19

$rows = [
    ['city_name' => 'Bruxelles', 'total_price' => 645],
    ['city_name' => 'Genève', 'total_price' => 650],
    ['city_name' => 'Paris', 'total_price' => 655],
    ['city_name' => 'Bâle-Mûlhouse', 'total_price' => 675],
    ['city_name' => 'Nice', 'total_price' => 690],
    ['city_name' => 'Marseille', 'total_price' => 735],
    ['city_name' => 'Lyon', 'total_price' => 740],
    ['city_name' => 'Toulouse', 'total_price' => 825],
    ['city_name' => 'Bordeaux', 'total_price' => 825],
    ['city_name' => 'Nantes', 'total_price' => 1070],
];

$stmt = $db->prepare("INSERT INTO trip_departure_city_prices (trip_id, trip_departure_id, city_name, total_price, is_active)
    VALUES (?, ?, ?, ?, 1)
    ON DUPLICATE KEY UPDATE total_price = VALUES(total_price), is_active = 1");

$inserted = 0;
foreach ($rows as $row) {
    $stmt->execute([$tripId, $departureId, $row['city_name'], $row['total_price']]);
    $inserted++;
}

echo "OK. trip_id={$tripId} trip_departure_id={$departureId} (2026-03-19) cities_upserted={$inserted}\n";
