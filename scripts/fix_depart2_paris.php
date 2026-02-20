<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$departureDate = '2026-07-11';

// Paris: ORY +0€, CDG 12:00 +175€, CDG 07:15 +185€
$db->exec("UPDATE flights SET price = 0 WHERE trip_id = 104 AND departure_date = '2026-07-11' AND departure_airport = 'ORY'");
$db->exec("UPDATE flights SET price = 175 WHERE trip_id = 104 AND departure_date = '2026-07-11' AND departure_airport = 'CDG' AND departure_time = '12:00:00'");
$db->exec("UPDATE flights SET price = 185 WHERE trip_id = 104 AND departure_date = '2026-07-11' AND departure_airport = 'CDG' AND departure_time = '07:15:00'");

echo "Paris départ 2 corrigé\n";

$stmt = $db->prepare("SELECT departure_airport, departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport IN ('ORY', 'CDG') ORDER BY departure_airport, price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s %s : +%.0f€\n", $r['departure_airport'], $r['departure_time'], $r['price']);
}
