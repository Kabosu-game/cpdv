<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Genève: 07:15/ret09:45 +0€, 07:15/ret14:40 +80€
$db->exec("UPDATE flights SET price = 0 WHERE trip_id = 104 AND departure_date = '2026-07-11' AND departure_airport = 'GVA' AND return_departure_time = '09:45:00'");
$db->exec("UPDATE flights SET price = 80 WHERE trip_id = 104 AND departure_date = '2026-07-11' AND departure_airport = 'GVA' AND return_departure_time = '14:40:00'");

echo "Genève départ 2 corrigé\n";

$stmt = $db->prepare("SELECT departure_time, return_departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'GVA' ORDER BY price");
$stmt->execute([104, '2026-07-11']);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s (ret %s) : +%.0f€\n", $r['departure_time'], $r['return_departure_time'], $r['price']);
}
