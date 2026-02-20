<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-04-10';
$returnDate = '2026-04-13';

$flights = [
    // Lufthansa LYS 13:00→18:40 (5h40•1esc) / retour 12:40→18:10 (5h30•1esc) +0€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:00:00',
        'arrival_time' => '18:40:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Lufthansa',
        'price' => 0.00,
        'outbound_duration' => '5h40',
        'outbound_stops' => 1,
        'return_duration' => '5h30',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines LYS 14:35→18:45 (4h10•1esc) / retour 17:10→19:20 (2h10 direct) +150€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:35:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '19:20:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 150.00,
        'outbound_duration' => '4h10',
        'outbound_stops' => 1,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // Air France LYS 14:35→18:45 (4h10•1esc) / retour 12:20→18:10 (5h50•1esc) +10€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:35:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 10.00,
        'outbound_duration' => '4h10',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Lufthansa LYS 14:35→18:25 (3h50•1esc) / retour 12:40→18:10 (5h30•1esc) +10€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:35:00',
        'arrival_time' => '18:25:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Lufthansa',
        'price' => 10.00,
        'outbound_duration' => '3h50',
        'outbound_stops' => 1,
        'return_duration' => '5h30',
        'return_stops' => 1,
    ],
    // Lufthansa LYS 07:05→11:40 (4h35•1esc) / retour 12:40→18:10 (5h30•1esc) +10€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:05:00',
        'arrival_time' => '11:40:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Lufthansa',
        'price' => 10.00,
        'outbound_duration' => '4h35',
        'outbound_stops' => 1,
        'return_duration' => '5h30',
        'return_stops' => 1,
    ],
    // Air France LYS 06:00→11:25 (5h25•1esc) / retour 12:20→18:10 (5h50•1esc) +30€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 30.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Lufthansa LYS 07:05→13:55 (6h50•1esc) / retour 12:40→18:10 (5h30•1esc) +50€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:05:00',
        'arrival_time' => '13:55:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Lufthansa',
        'price' => 50.00,
        'outbound_duration' => '6h50',
        'outbound_stops' => 1,
        'return_duration' => '5h30',
        'return_stops' => 1,
    ],
    // Lufthansa LYS 13:00→18:40 (5h40•1esc) / retour 12:40→17:05 (4h25•1esc) +80€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:00:00',
        'arrival_time' => '18:40:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:05:00',
        'airline' => 'Lufthansa',
        'price' => 80.00,
        'outbound_duration' => '5h40',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Lufthansa LYS 14:35→18:25 (3h50•1esc) / retour 12:40→17:05 (4h25•1esc) +90€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:35:00',
        'arrival_time' => '18:25:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:05:00',
        'airline' => 'Lufthansa',
        'price' => 90.00,
        'outbound_duration' => '3h50',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Lufthansa LYS 07:05→11:40 (4h35•1esc) / retour 12:40→17:05 (4h25•1esc) +90€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:05:00',
        'arrival_time' => '11:40:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:05:00',
        'airline' => 'Lufthansa',
        'price' => 90.00,
        'outbound_duration' => '4h35',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Air France LYS 10:20→17:05 (6h45•1esc) / retour 12:20→18:10 (5h50•1esc) +130€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:20:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 130.00,
        'outbound_duration' => '6h45',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Lufthansa LYS 07:05→13:55 (6h50•1esc) / retour 12:40→17:05 (4h25•1esc) +135€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:05:00',
        'arrival_time' => '13:55:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:05:00',
        'airline' => 'Lufthansa',
        'price' => 135.00,
        'outbound_duration' => '6h50',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines LYS 06:00→11:25 (5h25•1esc) / retour 17:10→19:20 (2h10 direct) +195€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '19:20:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 195.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines LYS 06:00→13:05 (7h05•1esc) / retour 17:10→19:20 (2h10 direct) +195€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '19:20:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 195.00,
        'outbound_duration' => '7h05',
        'outbound_stops' => 1,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines LYS 06:15→11:50 (5h35•1esc) / retour 17:10→19:20 (2h10 direct) +280€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:15:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '19:20:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 280.00,
        'outbound_duration' => '5h35',
        'outbound_stops' => 1,
        'return_duration' => '2h10',
        'return_stops' => 0,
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
    echo "OK Lyon départ 3: " . count($flights) . " vols\n";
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
