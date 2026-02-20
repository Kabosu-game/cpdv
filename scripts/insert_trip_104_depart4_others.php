<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$departureDate = '2026-08-08';
$returnDate = '2026-08-15';

$flights = [
    // Nice: Lufthansa NCE 06:40→13:20 (6h40•1esc) / retour 18:30→23:30 (5h00•1esc) +0€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'TIA',
        'departure_time' => '06:40:00',
        'arrival_time' => '13:20:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:30:00',
        'airline' => 'Lufthansa',
        'price' => 0.00,
        'outbound_duration' => '6h40',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
        'return_stops' => 1,
    ],
    // Nice: Lufthansa NCE 13:20→17:40 (4h20•1esc) / retour 18:30→23:30 (5h00•1esc) +45€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'TIA',
        'departure_time' => '13:20:00',
        'arrival_time' => '17:40:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:30:00',
        'airline' => 'Lufthansa',
        'price' => 45.00,
        'outbound_duration' => '4h20',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = "NCE"');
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
    echo "OK Nice départ 4: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'NCE' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s : +%.0f€\n", $r['departure_time'], $r['price']);
}
