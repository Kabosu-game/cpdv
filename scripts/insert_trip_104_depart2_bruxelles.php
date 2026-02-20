<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$departureDate = '2026-07-11';
$returnDate = '2026-07-18';

$flights = [
    // Vol 1: Austrian BRU 06:50→11:20 (4h30•1esc) / retour 12:05→19:10 (7h05•1esc) +0€
    [
        'departure_time' => '06:50:00', 'arrival_time' => '11:20:00',
        'return_departure_time' => '12:05:00', 'return_arrival_time' => '19:10:00',
        'airline' => 'Austrian', 'price' => 0.00,
        'outbound_duration' => '4h30', 'outbound_stops' => 1,
        'return_duration' => '7h05', 'return_stops' => 1,
    ],
    // Vol 2: Lufthansa BRU 08:30→13:20 (4h50•1esc) / retour 18:30→22:55 (4h25•1esc) +190€
    [
        'departure_time' => '08:30:00', 'arrival_time' => '13:20:00',
        'return_departure_time' => '18:30:00', 'return_arrival_time' => '22:55:00',
        'airline' => 'Lufthansa', 'price' => 190.00,
        'outbound_duration' => '4h50', 'outbound_stops' => 1,
        'return_duration' => '4h25', 'return_stops' => 1,
    ],
    // Vol 3: Lufthansa BRU 12:45→17:40 (4h55•1esc) / retour 18:30→22:55 (4h25•1esc) +115€
    [
        'departure_time' => '12:45:00', 'arrival_time' => '17:40:00',
        'return_departure_time' => '18:30:00', 'return_arrival_time' => '22:55:00',
        'airline' => 'Lufthansa', 'price' => 115.00,
        'outbound_duration' => '4h55', 'outbound_stops' => 1,
        'return_duration' => '4h25', 'return_stops' => 1,
    ],
    // Vol 4: Lufthansa BRU 12:45→17:40 (4h55•1esc) / retour 14:20→20:40 (6h20•1esc) +130€
    [
        'departure_time' => '12:45:00', 'arrival_time' => '17:40:00',
        'return_departure_time' => '14:20:00', 'return_arrival_time' => '20:40:00',
        'airline' => 'Lufthansa', 'price' => 130.00,
        'outbound_duration' => '4h55', 'outbound_stops' => 1,
        'return_duration' => '6h20', 'return_stops' => 1,
    ],
    // Vol 5: Lufthansa BRU 07:00→13:20 (6h20•1esc) / retour 18:30→22:55 (4h25•1esc) +190€
    [
        'departure_time' => '07:00:00', 'arrival_time' => '13:20:00',
        'return_departure_time' => '18:30:00', 'return_arrival_time' => '22:55:00',
        'airline' => 'Lufthansa', 'price' => 190.00,
        'outbound_duration' => '6h20', 'outbound_stops' => 1,
        'return_duration' => '4h25', 'return_stops' => 1,
    ],
    // Vol 6: Lufthansa BRU 08:30→13:20 (4h50•1esc) / retour 14:20→20:40 (6h20•1esc) +200€
    [
        'departure_time' => '08:30:00', 'arrival_time' => '13:20:00',
        'return_departure_time' => '14:20:00', 'return_arrival_time' => '20:40:00',
        'airline' => 'Lufthansa', 'price' => 200.00,
        'outbound_duration' => '4h50', 'outbound_stops' => 1,
        'return_duration' => '6h20', 'return_stops' => 1,
    ],
    // Vol 7: Lufthansa BRU 07:00→13:20 (6h20•1esc) / retour 14:20→20:40 (6h20•1esc) +200€
    [
        'departure_time' => '07:00:00', 'arrival_time' => '13:20:00',
        'return_departure_time' => '14:20:00', 'return_arrival_time' => '20:40:00',
        'airline' => 'Lufthansa', 'price' => 200.00,
        'outbound_duration' => '6h20', 'outbound_stops' => 1,
        'return_duration' => '6h20', 'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = ?');
    $stmt->execute([$tripId, $departureDate, $returnDate, 'BRU']);
    
    $stmt = $db->prepare(
        'INSERT INTO flights (trip_id, departure_airport, arrival_airport, departure_date, return_date, '
        . 'departure_time, arrival_time, return_departure_time, return_arrival_time, '
        . 'airline, flight_number, price, available_seats, is_active, '
        . 'outbound_duration, outbound_stops, return_duration, return_stops) '
        . 'VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    
    foreach ($flights as $f) {
        $stmt->execute([
            $tripId, 'BRU', 'TIA', $departureDate, $returnDate,
            $f['departure_time'], $f['arrival_time'], $f['return_departure_time'], $f['return_arrival_time'],
            $f['airline'], null, $f['price'], 20, 1,
            $f['outbound_duration'], $f['outbound_stops'], $f['return_duration'], $f['return_stops'],
        ]);
    }
    
    $db->commit();
    echo "OK Bruxelles départ 2: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT airline, departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'BRU' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s %s : +%.0f€\n", $r['airline'], $r['departure_time'], $r['price']);
}
