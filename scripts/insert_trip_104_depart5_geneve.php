<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$departureDate = '2026-09-05';
$returnDate = '2026-09-12';

$flights = [
    // EasyJet GVA 07:00→09:05 (2h05 direct) / retour 09:40→11:50 (2h10 direct) +0€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'TIA',
        'departure_time' => '07:00:00',
        'arrival_time' => '09:05:00',
        'return_departure_time' => '09:40:00',
        'return_arrival_time' => '11:50:00',
        'airline' => 'EasyJet',
        'price' => 0.00,
        'outbound_duration' => '2h05',
        'outbound_stops' => 0,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // Lufthansa GVA 08:35→13:20 (4h45•1esc) / retour 18:30→23:15 (4h45•1esc) +330€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'TIA',
        'departure_time' => '08:35:00',
        'arrival_time' => '13:20:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:15:00',
        'airline' => 'Lufthansa',
        'price' => 330.00,
        'outbound_duration' => '4h45',
        'outbound_stops' => 1,
        'return_duration' => '4h45',
        'return_stops' => 1,
    ],
    // Lufthansa GVA 07:15→13:20 (6h05•1esc) / retour 18:30→23:15 (4h45•1esc) +330€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'TIA',
        'departure_time' => '07:15:00',
        'arrival_time' => '13:20:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:15:00',
        'airline' => 'Lufthansa',
        'price' => 330.00,
        'outbound_duration' => '6h05',
        'outbound_stops' => 1,
        'return_duration' => '4h45',
        'return_stops' => 1,
    ],
    // Lufthansa GVA 13:05→17:40 (4h35•1esc) / retour 18:30→23:15 (4h45•1esc) +1225€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'TIA',
        'departure_time' => '13:05:00',
        'arrival_time' => '17:40:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:15:00',
        'airline' => 'Lufthansa',
        'price' => 1225.00,
        'outbound_duration' => '4h35',
        'outbound_stops' => 1,
        'return_duration' => '4h45',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = "GVA"');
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
    echo "OK Genève départ 5: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT airline, departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'GVA' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s %s : +%.0f€\n", $r['airline'], $r['departure_time'], $r['price']);
}
