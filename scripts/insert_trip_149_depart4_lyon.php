<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-05-01';
$returnDate = '2026-05-04';

$flights = [
    // Air France LYS 14:35→18:45 (4h10•1esc) / retour 12:20→18:10 (5h50•1esc) +0€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:35:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '4h10',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines LYS 14:35→18:45 (4h10•1esc) / retour 17:10→19:20 (2h10 direct) +215€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:35:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '19:20:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 215.00,
        'outbound_duration' => '4h10',
        'outbound_stops' => 1,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // Air France LYS 06:00→11:25 (5h25•1esc) / retour 12:20→18:10 (5h50•1esc) +50€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 50.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Lufthansa LYS 14:35→18:25 (3h50•1esc) / retour 12:40→18:10 (5h30•1esc) +115€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:35:00',
        'arrival_time' => '18:25:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Lufthansa',
        'price' => 115.00,
        'outbound_duration' => '3h50',
        'outbound_stops' => 1,
        'return_duration' => '5h30',
        'return_stops' => 1,
    ],
    // Air France LYS 14:35→18:45 (4h10•1esc) / retour 08:25→13:45 (5h20•1esc) +160€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:35:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '08:25:00',
        'return_arrival_time' => '13:45:00',
        'airline' => 'Air France',
        'price' => 160.00,
        'outbound_duration' => '4h10',
        'outbound_stops' => 1,
        'return_duration' => '5h20',
        'return_stops' => 1,
    ],
    // Lufthansa LYS 07:05→11:40 (4h35•1esc) / retour 12:40→18:10 (5h30•1esc) +200€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:05:00',
        'arrival_time' => '11:40:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Lufthansa',
        'price' => 200.00,
        'outbound_duration' => '4h35',
        'outbound_stops' => 1,
        'return_duration' => '5h30',
        'return_stops' => 1,
    ],
    // Lufthansa LYS 07:05→13:55 (6h50•1esc) / retour 12:40→18:10 (5h30•1esc) +200€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:05:00',
        'arrival_time' => '13:55:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Lufthansa',
        'price' => 200.00,
        'outbound_duration' => '6h50',
        'outbound_stops' => 1,
        'return_duration' => '5h30',
        'return_stops' => 1,
    ],
    // Air France LYS 06:00→11:25 (5h25•1esc) / retour 08:25→13:45 (5h20•1esc) +205€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '08:25:00',
        'return_arrival_time' => '13:45:00',
        'airline' => 'Air France',
        'price' => 205.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h20',
        'return_stops' => 1,
    ],
    // Lufthansa LYS 14:35→18:25 (3h50•1esc) / retour 12:40→17:05 (4h25•1esc) +215€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:35:00',
        'arrival_time' => '18:25:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:05:00',
        'airline' => 'Lufthansa',
        'price' => 215.00,
        'outbound_duration' => '3h50',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Air France LYS 11:20→17:05 (5h45•1esc) / retour 12:20→18:10 (5h50•1esc) +240€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:20:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 240.00,
        'outbound_duration' => '5h45',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Air France LYS 10:20→17:05 (6h45•1esc) / retour 12:20→18:10 (5h50•1esc) +240€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:20:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 240.00,
        'outbound_duration' => '6h45',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines LYS 06:00→11:25 (5h25•1esc) / retour 17:10→19:20 (2h10 direct) +260€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '19:20:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 260.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines LYS 06:00→13:05 (7h05•1esc) / retour 17:10→19:20 (2h10 direct) +260€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '19:20:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 260.00,
        'outbound_duration' => '7h05',
        'outbound_stops' => 1,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // Lufthansa LYS 07:05→11:40 (4h35•1esc) / retour 12:40→17:05 (4h25•1esc) +295€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:05:00',
        'arrival_time' => '11:40:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:05:00',
        'airline' => 'Lufthansa',
        'price' => 295.00,
        'outbound_duration' => '4h35',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Lufthansa LYS 07:05→13:55 (6h50•1esc) / retour 12:40→17:05 (4h25•1esc) +295€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:05:00',
        'arrival_time' => '13:55:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:05:00',
        'airline' => 'Lufthansa',
        'price' => 295.00,
        'outbound_duration' => '6h50',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = "LYS"');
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
    echo "OK Lyon départ 4: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'LYS' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s : +%.0f€\n", $r['departure_time'], $r['price']);
}
