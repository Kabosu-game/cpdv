<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-07-03';
$returnDate = '2026-07-06';

$flights = [
    // Lufthansa TLS 06:10→11:55 (5h45•1esc) / retour 17:10→23:25 (6h15•1esc) +0€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:10:00',
        'arrival_time' => '11:55:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '23:25:00',
        'airline' => 'Lufthansa',
        'price' => 0.00,
        'outbound_duration' => '5h45',
        'outbound_stops' => 1,
        'return_duration' => '6h15',
        'return_stops' => 1,
    ],
    // Air France TLS 07:00→11:25 (4h25•1esc) / retour 18:00→22:35 (4h35•1esc) +140€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 140.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Lufthansa TLS 13:05→18:40 (5h35•1esc) / retour 17:10→23:25 (6h15•1esc) +30€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:05:00',
        'arrival_time' => '18:40:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '23:25:00',
        'airline' => 'Lufthansa',
        'price' => 30.00,
        'outbound_duration' => '5h35',
        'outbound_stops' => 1,
        'return_duration' => '6h15',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines TLS 06:30→11:50 (5h20•1esc) / retour 15:25→22:40 (7h15•1esc) +95€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:30:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '15:25:00',
        'return_arrival_time' => '22:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 95.00,
        'outbound_duration' => '5h20',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 18:00→22:35 (4h35•1esc) +110€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 110.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Air France TLS 12:30→17:05 (4h35•1esc) / retour 18:00→22:35 (4h35•1esc) +210€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:30:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 210.00,
        'outbound_duration' => '4h35',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Air France TLS 11:45→17:05 (5h20•1esc) / retour 18:00→22:35 (4h35•1esc) +210€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:45:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 210.00,
        'outbound_duration' => '5h20',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Air France TLS 10:30→17:05 (6h35•1esc) / retour 18:00→22:35 (4h35•1esc) +210€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:30:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 210.00,
        'outbound_duration' => '6h35',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Air France TLS 12:30→18:45 (6h15•1esc) / retour 18:00→22:35 (4h35•1esc) +210€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:30:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 210.00,
        'outbound_duration' => '6h15',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines TLS 06:30→11:05 (4h35•1esc) / retour 15:25→22:40 (7h15•1esc) +210€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:30:00',
        'arrival_time' => '11:05:00',
        'return_departure_time' => '15:25:00',
        'return_arrival_time' => '22:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 210.00,
        'outbound_duration' => '4h35',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines TLS 11:30→18:15 (6h45•1esc) / retour 15:25→22:40 (7h15•1esc) +210€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:30:00',
        'arrival_time' => '18:15:00',
        'return_departure_time' => '15:25:00',
        'return_arrival_time' => '22:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 210.00,
        'outbound_duration' => '6h45',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
        'return_stops' => 1,
    ],
    // Air France TLS 11:45→18:45 (7h00•1esc) / retour 18:00→22:35 (4h35•1esc) +215€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:45:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 215.00,
        'outbound_duration' => '7h00',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines TLS 06:30→11:50 (5h20•1esc) / retour 16:30→22:40 (6h10•1esc) +220€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:30:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '16:30:00',
        'return_arrival_time' => '22:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 220.00,
        'outbound_duration' => '5h20',
        'outbound_stops' => 1,
        'return_duration' => '6h10',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 12:20→18:10 (5h50•1esc) +245€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 245.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Air France TLS 06:00→11:25 (5h25•1esc) / retour 12:20→19:35 (7h15•1esc) +245€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '19:35:00',
        'airline' => 'Air France',
        'price' => 245.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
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
    echo "OK Toulouse départ 6: " . count($flights) . " vols\n";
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
