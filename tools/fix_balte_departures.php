<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();
$tripId = 105;

// Supprimer tous les départs existants pour ce voyage
$db->prepare("DELETE FROM trip_departures WHERE trip_id = ?")->execute([$tripId]);
echo "Supprimé tous les départs existants pour trip_id=$tripId\n";

// Insérer les 8 départs corrects
$departures = [
    ['departure_date' => '2026-05-10', 'return_date' => '2026-05-17', 'price' => 1635],
    ['departure_date' => '2026-05-24', 'return_date' => '2026-05-31', 'price' => 1585],
    ['departure_date' => '2026-06-07', 'return_date' => '2026-06-14', 'price' => 1725],
    ['departure_date' => '2026-06-21', 'return_date' => '2026-06-28', 'price' => 1620],
    ['departure_date' => '2026-07-12', 'return_date' => '2026-07-19', 'price' => 1750],
    ['departure_date' => '2026-07-19', 'return_date' => '2026-07-26', 'price' => 1675],
    ['departure_date' => '2026-08-09', 'return_date' => '2026-08-16', 'price' => 1635],
    ['departure_date' => '2026-08-16', 'return_date' => '2026-08-23', 'price' => 1640],
];

$stmt = $db->prepare("INSERT INTO trip_departures (trip_id, departure_date, return_date, price, is_active) VALUES (?, ?, ?, ?, 1)");

foreach ($departures as $dep) {
    $stmt->execute([$tripId, $dep['departure_date'], $dep['return_date'], $dep['price']]);
    $newId = $db->lastInsertId();
    echo "Créé: ID $newId | {$dep['departure_date']} -> {$dep['return_date']} | {$dep['price']} €\n";
}
