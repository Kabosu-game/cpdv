<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$departureDate = '2026-07-04';

// Remettre les suppléments EXACTS fournis par l'utilisateur

// Toulouse: +0€
$db->exec("UPDATE flights SET price = 0 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'TLS'");

// Nice: +0€ et +5€
$db->exec("UPDATE flights SET price = 0 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'NCE' AND departure_time = '13:20:00'");
$db->exec("UPDATE flights SET price = 5 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'NCE' AND departure_time = '06:40:00'");

// Genève: +0€ et +120€
$db->exec("UPDATE flights SET price = 0 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'GVA' AND return_departure_time = '09:45:00'");
$db->exec("UPDATE flights SET price = 120 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'GVA' AND return_departure_time = '14:40:00'");

// Bruxelles: +0€, +140€, +150€, +205€, +210€, +215€, +225€
$db->exec("UPDATE flights SET price = 0 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'BRU' AND departure_time = '06:50:00'");
$db->exec("UPDATE flights SET price = 140 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'BRU' AND departure_time = '08:30:00' AND return_departure_time = '18:30:00'");
$db->exec("UPDATE flights SET price = 150 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'BRU' AND departure_time = '08:30:00' AND return_departure_time = '14:20:00'");
$db->exec("UPDATE flights SET price = 205 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'BRU' AND departure_time = '12:45:00' AND return_departure_time = '18:30:00'");
$db->exec("UPDATE flights SET price = 210 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'BRU' AND departure_time = '07:00:00' AND return_departure_time = '18:30:00'");
$db->exec("UPDATE flights SET price = 215 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'BRU' AND departure_time = '12:45:00' AND return_departure_time = '14:20:00'");
$db->exec("UPDATE flights SET price = 225 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'BRU' AND departure_time = '07:00:00' AND return_departure_time = '14:20:00'");

echo "Suppléments exacts restaurés\n\n";

// Vérification
$stmt = $db->prepare("SELECT departure_airport, departure_time, return_departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? ORDER BY departure_airport, price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("%s %s (ret %s): +%.0f€\n", $r['departure_airport'], $r['departure_time'], $r['return_departure_time'], $r['price']);
}
