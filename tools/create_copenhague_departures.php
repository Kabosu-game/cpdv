<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;

$departures = [
    ['departure_date' => '2026-03-13', 'return_date' => '2026-03-16', 'price' => 740],
    ['departure_date' => '2026-04-10', 'return_date' => '2026-04-13', 'price' => 770],
    ['departure_date' => '2026-05-01', 'return_date' => '2026-05-04', 'price' => 730],
    ['departure_date' => '2026-05-08', 'return_date' => '2026-05-11', 'price' => 760],
    ['departure_date' => '2026-06-05', 'return_date' => '2026-06-08', 'price' => 690],
    ['departure_date' => '2026-07-03', 'return_date' => '2026-07-06', 'price' => 755],
    ['departure_date' => '2026-07-10', 'return_date' => '2026-07-13', 'price' => 740],
    ['departure_date' => '2026-08-07', 'return_date' => '2026-08-10', 'price' => 705],
    ['departure_date' => '2026-08-14', 'return_date' => '2026-08-17', 'price' => 675],
    ['departure_date' => '2026-09-04', 'return_date' => '2026-09-07', 'price' => 640],
    ['departure_date' => '2026-10-16', 'return_date' => '2026-10-19', 'price' => 680],
    ['departure_date' => '2026-11-06', 'return_date' => '2026-11-09', 'price' => 625],
];

$stmt = $db->prepare("INSERT INTO trip_departures (trip_id, departure_date, return_date, price, is_active) VALUES (?, ?, ?, ?, 1)");

foreach ($departures as $dep) {
    try {
        $stmt->execute([$tripId, $dep['departure_date'], $dep['return_date'], $dep['price']]);
        $newId = $db->lastInsertId();
        echo "Créé: ID $newId | {$dep['departure_date']} -> {$dep['return_date']} | {$dep['price']} €\n";
    } catch (PDOException $e) {
        echo "Erreur pour {$dep['departure_date']}: " . $e->getMessage() . "\n";
    }
}
