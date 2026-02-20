<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Nice: 13:20 +0€, 06:40 +10€
$db->exec("UPDATE flights SET price = 0 WHERE trip_id = 104 AND departure_date = '2026-07-11' AND departure_airport = 'NCE' AND departure_time = '13:20:00'");
$db->exec("UPDATE flights SET price = 10 WHERE trip_id = 104 AND departure_date = '2026-07-11' AND departure_airport = 'NCE' AND departure_time = '06:40:00'");

echo "Nice départ 2 corrigé\n";

$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'NCE' ORDER BY price");
$stmt->execute([104, '2026-07-11']);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s : +%.0f€\n", $r['departure_time'], $r['price']);
}
