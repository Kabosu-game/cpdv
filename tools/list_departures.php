<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();
$tripId = $argv[1] ?? 104;

$stmt = $db->prepare('SELECT id, departure_date, return_date, price FROM trip_departures WHERE trip_id = ? ORDER BY departure_date');
$stmt->execute([$tripId]);

echo "Départs pour trip_id=$tripId:\n";
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo "ID: {$r['id']} | {$r['departure_date']} -> {$r['return_date']} | {$r['price']} €\n";
}
