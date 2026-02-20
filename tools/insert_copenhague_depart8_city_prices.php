<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureId = 2052; // 2026-08-07 -> 2026-08-10

$rows = [
    ['city_name' => 'Bâle-Mûlhouse', 'total_price' => 705],
    ['city_name' => 'Paris', 'total_price' => 775],
    ['city_name' => 'Bruxelles', 'total_price' => 865],
    ['city_name' => 'Toulouse', 'total_price' => 945],
    ['city_name' => 'Nantes', 'total_price' => 950],
    ['city_name' => 'Marseille', 'total_price' => 955],
    ['city_name' => 'Nice', 'total_price' => 955],
    ['city_name' => 'Genève', 'total_price' => 970],
    ['city_name' => 'Bordeaux', 'total_price' => 975],
    ['city_name' => 'Lyon', 'total_price' => 1025],
];

$stmt = $db->prepare("INSERT INTO trip_departure_city_prices (trip_id, trip_departure_id, city_name, total_price, is_active)
    VALUES (?, ?, ?, ?, 1)
    ON DUPLICATE KEY UPDATE total_price = VALUES(total_price), is_active = 1");

$inserted = 0;
foreach ($rows as $row) {
    $stmt->execute([$tripId, $departureId, $row['city_name'], $row['total_price']]);
    $inserted++;
}

echo "OK. trip_id={$tripId} trip_departure_id={$departureId} (2026-08-07) cities_upserted={$inserted}\n";
