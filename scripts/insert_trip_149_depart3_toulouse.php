<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-04-10';
$returnDate = '2026-04-13';

$flights = [
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 12:20→17:20 (5h00•1esc) +0€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:20:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
        'return_stops' => 1,
    ],
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 18:00→22:35 (4h35•1esc) +70€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 70.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 12:20→18:10 (5h50•1esc) +0€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 12:20→17:20 (5h00•1esc) +0€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:20:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 12:20→18:10 (5h50•1esc) +0€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 12:20→19:35 (7h15•1esc) +15€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '19:35:00',
        'airline' => 'Air France',
        'price' => 15.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 12:20→19:35 (7h15•1esc) +15€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '19:35:00',
        'airline' => 'Air France',
        'price' => 15.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
        'return_stops' => 1,
    ],
    // Air France TLS 06:35→11:25 (4h50•1esc) / retour 12:20→17:20 (5h00•1esc) +30€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:35:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:20:00',
        'airline' => 'Air France',
        'price' => 30.00,
        'outbound_duration' => '4h50',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
        'return_stops' => 1,
    ],
    // Air France TLS 06:35→11:25 (4h50•1esc) / retour 12:20→18:10 (5h50•1esc) +30€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:35:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 30.00,
        'outbound_duration' => '4h50',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 10:10→17:20 (7h10•1esc) +30€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '17:20:00',
        'airline' => 'Air France',
        'price' => 30.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '7h10',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 10:10→17:20 (7h10•1esc) +30€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '17:20:00',
        'airline' => 'Air France',
        'price' => 30.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '7h10',
        'return_stops' => 1,
    ],
    // Air France TLS 06:35→11:25 (4h50•1esc) / retour 12:20→19:35 (7h15•1esc) +45€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:35:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '19:35:00',
        'airline' => 'Air France',
        'price' => 45.00,
        'outbound_duration' => '4h50',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
        'return_stops' => 1,
    ],
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 10:10→15:25 (5h15•1esc) +50€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '15:25:00',
        'airline' => 'Air France',
        'price' => 50.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '5h15',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 10:10→15:25 (5h15•1esc) +50€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '15:25:00',
        'airline' => 'Air France',
        'price' => 50.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h15',
        'return_stops' => 1,
    ],
    // Air France TLS 11:45→18:45 (7h00•1esc) / retour 12:20→17:20 (5h00•1esc) +50€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:45:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:20:00',
        'airline' => 'Air France',
        'price' => 50.00,
        'outbound_duration' => '7h00',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = "BSL"');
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
    echo "OK Bâle-Mulhouse départ 3: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'BSL' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s : +%.0f€\n", $r['departure_time'], $r['price']);
}
