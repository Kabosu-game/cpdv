<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$departureDate = '2026-07-04';

// ORY Transavia - vol direct 2h35 / 2h45
$db->prepare("UPDATE flights SET outbound_duration = '2h35', outbound_stops = 0, return_duration = '2h45', return_stops = 0 WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'ORY'")->execute([$tripId, $departureDate]);

// CDG Lufthansa 12:00 - 5h40 • 1 escale / 5h05 • 1 escale
$db->prepare("UPDATE flights SET outbound_duration = '5h40', outbound_stops = 1, return_duration = '5h05', return_stops = 1 WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'CDG' AND departure_time = '12:00:00'")->execute([$tripId, $departureDate]);

// CDG Lufthansa 07:15 - 6h05 • 1 escale / 5h05 • 1 escale
$db->prepare("UPDATE flights SET outbound_duration = '6h05', outbound_stops = 1, return_duration = '5h05', return_stops = 1 WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'CDG' AND departure_time = '07:15:00'")->execute([$tripId, $departureDate]);

echo "OK Paris stopovers updated\n";

// Vérification
$stmt = $db->prepare('SELECT departure_airport, departure_time, outbound_duration, outbound_stops, return_duration, return_stops FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport IN ("ORY", "CDG")');
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    $outStops = $r['outbound_stops'] == 0 ? 'direct' : $r['outbound_stops'] . ' escale';
    $retStops = $r['return_stops'] == 0 ? 'direct' : $r['return_stops'] . ' escale';
    echo sprintf("- %s %s : %s (%s) / %s (%s)\n", $r['departure_airport'], $r['departure_time'], $r['outbound_duration'], $outStops, $r['return_duration'], $retStops);
}
