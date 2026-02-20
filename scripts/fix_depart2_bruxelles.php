<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$departureDate = '2026-07-11';

// Bruxelles: Austrian 06:50 +0€, Lufthansa 08:30/ret18:30 +190€, Lufthansa 12:45/ret18:30 +115€, Lufthansa 12:45/ret14:20 +130€, Lufthansa 07:00/ret18:30 +190€, Lufthansa 08:30/ret14:20 +200€, Lufthansa 07:00/ret14:20 +200€
$db->exec("UPDATE flights SET price = 0 WHERE trip_id = 104 AND departure_date = '2026-07-11' AND departure_airport = 'BRU' AND departure_time = '06:50:00'");
$db->exec("UPDATE flights SET price = 190 WHERE trip_id = 104 AND departure_date = '2026-07-11' AND departure_airport = 'BRU' AND departure_time = '08:30:00' AND return_departure_time = '18:30:00'");
$db->exec("UPDATE flights SET price = 115 WHERE trip_id = 104 AND departure_date = '2026-07-11' AND departure_airport = 'BRU' AND departure_time = '12:45:00' AND return_departure_time = '18:30:00'");
$db->exec("UPDATE flights SET price = 130 WHERE trip_id = 104 AND departure_date = '2026-07-11' AND departure_airport = 'BRU' AND departure_time = '12:45:00' AND return_departure_time = '14:20:00'");
$db->exec("UPDATE flights SET price = 190 WHERE trip_id = 104 AND departure_date = '2026-07-11' AND departure_airport = 'BRU' AND departure_time = '07:00:00' AND return_departure_time = '18:30:00'");
$db->exec("UPDATE flights SET price = 200 WHERE trip_id = 104 AND departure_date = '2026-07-11' AND departure_airport = 'BRU' AND departure_time = '08:30:00' AND return_departure_time = '14:20:00'");
$db->exec("UPDATE flights SET price = 200 WHERE trip_id = 104 AND departure_date = '2026-07-11' AND departure_airport = 'BRU' AND departure_time = '07:00:00' AND return_departure_time = '14:20:00'");

echo "Bruxelles départ 2 corrigé\n";

$stmt = $db->prepare("SELECT airline, departure_time, return_departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'BRU' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s %s (ret %s) : +%.0f€\n", $r['airline'], $r['departure_time'], $r['return_departure_time'], $r['price']);
}
