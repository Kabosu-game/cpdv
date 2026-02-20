<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$departureDate = '2026-07-11';
$returnDate = '2026-07-18';

// Prix total Paris = 1840 €, base = 1840 €, donc supplément = 0 €
$flights = [
    // Transavia ORY - vol direct
    [
        'departure_airport' => 'ORY',
        'arrival_airport' => 'TIA',
        'departure_time' => '16:00:00',
        'arrival_time' => '18:35:00',
        'return_departure_time' => '19:20:00',
        'return_arrival_time' => '22:05:00',
        'airline' => 'Transavia',
        'price' => 0.00,
        'outbound_duration' => '2h35',
        'outbound_stops' => 0,
        'return_duration' => '2h45',
        'return_stops' => 0,
    ],
    // Lufthansa CDG 12:00 - 5h40 • 1 escale / 5h05 • 1 escale
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'TIA',
        'departure_time' => '12:00:00',
        'arrival_time' => '17:40:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:35:00',
        'airline' => 'Lufthansa',
        'price' => 0.00,
        'outbound_duration' => '5h40',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
    // Lufthansa CDG 07:15 - 6h05 • 1 escale / 5h05 • 1 escale
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'TIA',
        'departure_time' => '07:15:00',
        'arrival_time' => '13:20:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:35:00',
        'airline' => 'Lufthansa',
        'price' => 0.00,
        'outbound_duration' => '6h05',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport IN ("ORY", "CDG")');
    $stmt->execute([$tripId, $departureDate, $returnDate]);
    
    $stmt = $db->prepare(
        'INSERT INTO flights (trip_id, departure_airport, arrival_airport, departure_date, return_date, '
        . 'departure_time, arrival_time, return_departure_time, return_arrival_time, '
        . 'airline, flight_number, price, available_seats, is_active, '
        . 'outbound_duration, outbound_stops, return_duration, return_stops) '
        . 'VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    
    foreach ($flights as $f) {
        $stmt->execute([
            $tripId, $f['departure_airport'], $f['arrival_airport'], $departureDate, $returnDate,
            $f['departure_time'], $f['arrival_time'], $f['return_departure_time'], $f['return_arrival_time'],
            $f['airline'], null, $f['price'], 20, 1,
            $f['outbound_duration'], $f['outbound_stops'], $f['return_duration'], $f['return_stops'],
        ]);
    }
    
    $db->commit();
    echo "OK Paris départ 2: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_airport, departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport IN ('ORY', 'CDG') ORDER BY departure_airport, price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s %s : +%.0f€\n", $r['departure_airport'], $r['departure_time'], $r['price']);
}
