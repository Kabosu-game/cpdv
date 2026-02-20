<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;

echo "DB=" . DB_NAME . PHP_EOL;

$stmt = $db->prepare('SELECT id, departure_date, return_date, price, is_active FROM trip_departures WHERE trip_id = ? ORDER BY departure_date');
$stmt->execute([$tripId]);
$departures = $stmt->fetchAll();

echo "\nDEPARTURES (trip_departures)\n";
foreach ($departures as $d) {
    echo sprintf("- id=%d %s -> %s price=%s active=%s\n", $d['id'], $d['departure_date'], $d['return_date'], $d['price'], $d['is_active']);
}

echo "\nFLIGHTS COUNT BY DATE\n";
$stmt = $db->prepare('SELECT departure_date, COUNT(*) as c FROM flights WHERE trip_id = ? GROUP BY departure_date ORDER BY departure_date');
$stmt->execute([$tripId]);
foreach ($stmt->fetchAll() as $row) {
    echo sprintf("- %s : %d\n", $row['departure_date'], $row['c']);
}

$targetDate = '2026-07-04';
$targetReturn = '2026-07-11';

echo "\nFLIGHTS FOR DEPARTURE 1 ({$targetDate} -> {$targetReturn})\n";
$stmt = $db->prepare(
    'SELECT id, departure_airport, arrival_airport, departure_time, arrival_time, return_departure_time, return_arrival_time, airline, price, is_active '
    . 'FROM flights '
    . 'WHERE trip_id = ? AND departure_date = ? AND return_date = ? '
    . 'ORDER BY departure_airport, price, departure_time'
);
$stmt->execute([$tripId, $targetDate, $targetReturn]);
$flights = $stmt->fetchAll();

echo "Total=" . count($flights) . PHP_EOL;
foreach ($flights as $f) {
    echo sprintf(
        "- id=%d %s->%s dep=%s arr=%s ret=%s/%s airline=%s price=%s active=%s\n",
        $f['id'],
        $f['departure_airport'],
        $f['arrival_airport'],
        $f['departure_time'],
        $f['arrival_time'],
        $f['return_departure_time'],
        $f['return_arrival_time'],
        $f['airline'] ?? '',
        $f['price'],
        $f['is_active']
    );
}
