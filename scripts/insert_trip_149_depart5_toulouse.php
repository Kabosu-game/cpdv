<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-06-05';
$returnDate = '2026-06-08';

$flights = [
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 10:10→15:25 (5h15•1esc) +0€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '15:25:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h15',
        'return_stops' => 1,
    ],
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 18:00→22:35 (4h35•1esc) +75€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 75.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 10:10→17:20 (7h10•1esc) +0€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '17:20:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '7h10',
        'return_stops' => 1,
    ],
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 10:10→15:25 (5h15•1esc) +25€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '15:25:00',
        'airline' => 'Air France',
        'price' => 25.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '5h15',
        'return_stops' => 1,
    ],
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 10:10→17:20 (7h10•1esc) +25€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '17:20:00',
        'airline' => 'Air France',
        'price' => 25.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '7h10',
        'return_stops' => 1,
    ],
    // Lufthansa TLS 06:10→11:55 (5h45•1esc) / retour 17:10→23:25 (6h15•1esc) +40€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:10:00',
        'arrival_time' => '11:55:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '23:25:00',
        'airline' => 'Lufthansa',
        'price' => 40.00,
        'outbound_duration' => '5h45',
        'outbound_stops' => 1,
        'return_duration' => '6h15',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 18:00→22:35 (4h35•1esc) +55€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 55.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 12:20→18:10 (5h50•1esc) +55€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 55.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 12:20→18:10 (5h50•1esc) +75€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 75.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 12:20→17:20 (5h00•1esc) +75€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:20:00',
        'airline' => 'Air France',
        'price' => 75.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
        'return_stops' => 1,
    ],
    // Air France TLS 09:45→17:05 (7h20•1esc) / retour 10:10→15:25 (5h15•1esc) +75€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:45:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '15:25:00',
        'airline' => 'Air France',
        'price' => 75.00,
        'outbound_duration' => '7h20',
        'outbound_stops' => 1,
        'return_duration' => '5h15',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 12:20→19:35 (7h15•1esc) +75€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '19:35:00',
        'airline' => 'Air France',
        'price' => 75.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
        'return_stops' => 1,
    ],
    // Air France TLS 09:45→17:05 (7h20•1esc) / retour 10:10→17:20 (7h10•1esc) +75€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:45:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '17:20:00',
        'airline' => 'Air France',
        'price' => 75.00,
        'outbound_duration' => '7h20',
        'outbound_stops' => 1,
        'return_duration' => '7h10',
        'return_stops' => 1,
    ],
    // Lufthansa TLS 13:05→18:40 (5h35•1esc) / retour 17:10→23:25 (6h15•1esc) +80€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:05:00',
        'arrival_time' => '18:40:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '23:25:00',
        'airline' => 'Lufthansa',
        'price' => 80.00,
        'outbound_duration' => '5h35',
        'outbound_stops' => 1,
        'return_duration' => '6h15',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines TLS 06:30→11:50 (5h20•1esc) / retour 17:25→22:35 (5h10•1esc) +90€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:30:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 90.00,
        'outbound_duration' => '5h20',
        'outbound_stops' => 1,
        'return_duration' => '5h10',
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
    echo "OK Toulouse départ 5: " . count($flights) . " vols\n";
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
