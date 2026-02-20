<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-05-01';
$returnDate = '2026-05-04';

$flights = [
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 18:00→22:35 (4h35•1esc) +0€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 18:00→22:35 (4h35•1esc) +0€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 12:20→17:20 (5h00•1esc) +20€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:20:00',
        'airline' => 'Air France',
        'price' => 20.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
        'return_stops' => 1,
    ],
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 12:20→18:10 (5h50•1esc) +20€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 20.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 12:20→17:20 (5h00•1esc) +20€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:20:00',
        'airline' => 'Air France',
        'price' => 20.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 12:20→18:10 (5h50•1esc) +20€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 20.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 10:10→15:25 (5h15•1esc) +20€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '15:25:00',
        'airline' => 'Air France',
        'price' => 20.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '5h15',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 10:10→15:25 (5h15•1esc) +20€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '15:25:00',
        'airline' => 'Air France',
        'price' => 20.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h15',
        'return_stops' => 1,
    ],
    // Air France TLS 09:45→17:05 (7h20•1esc) / retour 18:00→22:35 (4h35•1esc) +45€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:45:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 45.00,
        'outbound_duration' => '7h20',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 10:10→17:20 (7h10•1esc) +55€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '17:20:00',
        'airline' => 'Air France',
        'price' => 55.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '7h10',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 10:10→17:20 (7h10•1esc) +55€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '17:20:00',
        'airline' => 'Air France',
        'price' => 55.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '7h10',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines TLS 06:00→11:25 (5h25•1esc) / retour 15:25→22:40 (7h15•1esc) +60€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '15:25:00',
        'return_arrival_time' => '22:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 60.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines TLS 07:00→13:05 (6h05•1esc) / retour 15:25→22:40 (7h15•1esc) +60€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '15:25:00',
        'return_arrival_time' => '22:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 60.00,
        'outbound_duration' => '6h05',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines TLS 06:00→13:05 (7h05•1esc) / retour 15:25→22:40 (7h15•1esc) +60€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '15:25:00',
        'return_arrival_time' => '22:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 60.00,
        'outbound_duration' => '7h05',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
        'return_stops' => 1,
    ],
    // Air France TLS 10:30→17:05 (6h35•1esc) / retour 18:00→22:35 (4h35•1esc) +60€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:30:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 60.00,
        'outbound_duration' => '6h35',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = "TLS"');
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
    echo "OK Toulouse départ 4: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'TLS' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s : +%.0f€\n", $r['departure_time'], $r['price']);
}
