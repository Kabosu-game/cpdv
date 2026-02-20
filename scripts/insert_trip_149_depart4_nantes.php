<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-05-01';
$returnDate = '2026-05-04';

$flights = [
    // Air France NTE 14:20→18:45 (4h25•1esc) / retour 12:20→17:55 (5h35•1esc) +0€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:20:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:55:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '5h35',
        'return_stops' => 1,
    ],
    // Air France NTE 10:30→17:05 (6h35•1esc) / retour 12:20→17:55 (5h35•1esc) +0€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:30:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:55:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '6h35',
        'outbound_stops' => 1,
        'return_duration' => '5h35',
        'return_stops' => 1,
    ],
    // Air France NTE 14:20→18:45 (4h25•1esc) / retour 18:00→22:30 (4h30•1esc) +15€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:20:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Air France',
        'price' => 15.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
    // Air France NTE 10:30→17:05 (6h35•1esc) / retour 18:00→22:30 (4h30•1esc) +15€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:30:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Air France',
        'price' => 15.00,
        'outbound_duration' => '6h35',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
    // Air France NTE 06:05→11:25 (5h20•1esc) / retour 12:20→17:55 (5h35•1esc) +145€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:05:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:55:00',
        'airline' => 'Air France',
        'price' => 145.00,
        'outbound_duration' => '5h20',
        'outbound_stops' => 1,
        'return_duration' => '5h35',
        'return_stops' => 1,
    ],
    // Air France NTE 14:20→18:45 (4h25•1esc) / retour 17:25→22:30 (5h05•1esc) +155€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:20:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Air France',
        'price' => 155.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
    // Air France NTE 10:30→17:05 (6h35•1esc) / retour 17:25→22:30 (5h05•1esc) +155€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:30:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Air France',
        'price' => 155.00,
        'outbound_duration' => '6h35',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
    // Air France NTE 06:05→11:25 (5h20•1esc) / retour 18:00→22:30 (4h30•1esc) +160€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:05:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Air France',
        'price' => 160.00,
        'outbound_duration' => '5h20',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
    // Air France NTE 10:30→15:55 (5h25•1esc) / retour 18:00→22:30 (4h30•1esc) +170€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:30:00',
        'arrival_time' => '15:55:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Air France',
        'price' => 170.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
    // Air France NTE 10:30→15:55 (5h25•1esc) / retour 12:20→17:55 (5h35•1esc) +175€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:30:00',
        'arrival_time' => '15:55:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:55:00',
        'airline' => 'Air France',
        'price' => 175.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h35',
        'return_stops' => 1,
    ],
    // Air France NTE 14:20→18:45 (4h25•1esc) / retour 11:10→17:55 (6h45•1esc) +190€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:20:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '11:10:00',
        'return_arrival_time' => '17:55:00',
        'airline' => 'Air France',
        'price' => 190.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '6h45',
        'return_stops' => 1,
    ],
    // Air France NTE 10:30→17:05 (6h35•1esc) / retour 11:10→17:55 (6h45•1esc) +190€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:30:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '11:10:00',
        'return_arrival_time' => '17:55:00',
        'airline' => 'Air France',
        'price' => 190.00,
        'outbound_duration' => '6h35',
        'outbound_stops' => 1,
        'return_duration' => '6h45',
        'return_stops' => 1,
    ],
    // Air France NTE 07:20→11:25 (4h05•1esc) / retour 12:20→17:55 (5h35•1esc) +270€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:20:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:55:00',
        'airline' => 'Air France',
        'price' => 270.00,
        'outbound_duration' => '4h05',
        'outbound_stops' => 1,
        'return_duration' => '5h35',
        'return_stops' => 1,
    ],
    // Air France NTE 06:05→11:25 (5h20•1esc) / retour 17:25→22:30 (5h05•1esc) +285€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:05:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Air France',
        'price' => 285.00,
        'outbound_duration' => '5h20',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
    // Air France NTE 07:20→11:25 (4h05•1esc) / retour 18:00→22:30 (4h30•1esc) +280€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:20:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Air France',
        'price' => 280.00,
        'outbound_duration' => '4h05',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = "NTE"');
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
    echo "OK Nantes départ 4: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'NTE' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s : +%.0f€\n", $r['departure_time'], $r['price']);
}
