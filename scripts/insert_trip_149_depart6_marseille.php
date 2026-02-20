<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-07-03';
$returnDate = '2026-07-06';

$flights = [
    // Scandinavian Airlines MRS 16:40→19:05 (2h25 direct) / retour 16:05→18:35 (2h30 direct) +0€
    [
        'departure_airport' => 'MRS',
        'arrival_airport' => 'CPH',
        'departure_time' => '16:40:00',
        'arrival_time' => '19:05:00',
        'return_departure_time' => '16:05:00',
        'return_arrival_time' => '18:35:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 0.00,
        'outbound_duration' => '2h25',
        'outbound_stops' => 0,
        'return_duration' => '2h30',
        'return_stops' => 0,
    ],
    // Lufthansa MRS 06:05→11:40 (5h35•1esc) / retour 17:10→21:45 (4h35•1esc) +5€
    [
        'departure_airport' => 'MRS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:05:00',
        'arrival_time' => '11:40:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '21:45:00',
        'airline' => 'Lufthansa',
        'price' => 5.00,
        'outbound_duration' => '5h35',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Lufthansa MRS 06:05→11:55 (5h50•1esc) / retour 17:10→21:45 (4h35•1esc) +45€
    [
        'departure_airport' => 'MRS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:05:00',
        'arrival_time' => '11:55:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '21:45:00',
        'airline' => 'Lufthansa',
        'price' => 45.00,
        'outbound_duration' => '5h50',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Lufthansa MRS 06:05→11:40 (5h35•1esc) / retour 12:40→18:05 (5h25•1esc) +60€
    [
        'departure_airport' => 'MRS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:05:00',
        'arrival_time' => '11:40:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '18:05:00',
        'airline' => 'Lufthansa',
        'price' => 60.00,
        'outbound_duration' => '5h35',
        'outbound_stops' => 1,
        'return_duration' => '5h25',
        'return_stops' => 1,
    ],
    // Lufthansa MRS 13:45→18:40 (4h55•1esc) / retour 17:10→21:45 (4h35•1esc) +85€
    [
        'departure_airport' => 'MRS',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:45:00',
        'arrival_time' => '18:40:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '21:45:00',
        'airline' => 'Lufthansa',
        'price' => 85.00,
        'outbound_duration' => '4h55',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Air France MRS 06:00→11:25 (5h25•1esc) / retour 18:00→22:50 (4h50•1esc) +95€
    [
        'departure_airport' => 'MRS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:50:00',
        'airline' => 'Air France',
        'price' => 95.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '4h50',
        'return_stops' => 1,
    ],
    // Lufthansa MRS 06:05→11:55 (5h50•1esc) / retour 12:40→18:05 (5h25•1esc) +110€
    [
        'departure_airport' => 'MRS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:05:00',
        'arrival_time' => '11:55:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '18:05:00',
        'airline' => 'Lufthansa',
        'price' => 110.00,
        'outbound_duration' => '5h50',
        'outbound_stops' => 1,
        'return_duration' => '5h25',
        'return_stops' => 1,
    ],
    // Lufthansa MRS 13:45→18:40 (4h55•1esc) / retour 12:40→18:05 (5h25•1esc) +155€
    [
        'departure_airport' => 'MRS',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:45:00',
        'arrival_time' => '18:40:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '18:05:00',
        'airline' => 'Lufthansa',
        'price' => 155.00,
        'outbound_duration' => '4h55',
        'outbound_stops' => 1,
        'return_duration' => '5h25',
        'return_stops' => 1,
    ],
    // Lufthansa MRS 06:05→11:40 (5h35•1esc) / retour 08:40→13:05 (4h25•1esc) +165€
    [
        'departure_airport' => 'MRS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:05:00',
        'arrival_time' => '11:40:00',
        'return_departure_time' => '08:40:00',
        'return_arrival_time' => '13:05:00',
        'airline' => 'Lufthansa',
        'price' => 165.00,
        'outbound_duration' => '5h35',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Lufthansa MRS 06:05→11:40 (5h35•1esc) / retour 12:40→17:10 (4h30•1esc) +165€
    [
        'departure_airport' => 'MRS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:05:00',
        'arrival_time' => '11:40:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:10:00',
        'airline' => 'Lufthansa',
        'price' => 165.00,
        'outbound_duration' => '5h35',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
    // Air France MRS 06:00→11:25 (5h25•1esc) / retour 12:20→19:40 (7h20•1esc) +175€
    [
        'departure_airport' => 'MRS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '19:40:00',
        'airline' => 'Air France',
        'price' => 175.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '7h20',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines MRS 16:40→19:05 (2h25 direct) / retour 15:25→22:45 (7h20•1esc) +180€
    [
        'departure_airport' => 'MRS',
        'arrival_airport' => 'CPH',
        'departure_time' => '16:40:00',
        'arrival_time' => '19:05:00',
        'return_departure_time' => '15:25:00',
        'return_arrival_time' => '22:45:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 180.00,
        'outbound_duration' => '2h25',
        'outbound_stops' => 0,
        'return_duration' => '7h20',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines MRS 16:40→19:05 (2h25 direct) / retour 16:30→22:45 (6h15•1esc) +180€
    [
        'departure_airport' => 'MRS',
        'arrival_airport' => 'CPH',
        'departure_time' => '16:40:00',
        'arrival_time' => '19:05:00',
        'return_departure_time' => '16:30:00',
        'return_arrival_time' => '22:45:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 180.00,
        'outbound_duration' => '2h25',
        'outbound_stops' => 0,
        'return_duration' => '6h15',
        'return_stops' => 1,
    ],
    // Air France MRS 06:35→11:25 (4h50•1esc) / retour 18:00→22:50 (4h50•1esc) +185€
    [
        'departure_airport' => 'MRS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:35:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:50:00',
        'airline' => 'Air France',
        'price' => 185.00,
        'outbound_duration' => '4h50',
        'outbound_stops' => 1,
        'return_duration' => '4h50',
        'return_stops' => 1,
    ],
    // Air France MRS 07:05→13:05 (6h00•1esc) / retour 18:00→22:50 (4h50•1esc) +185€
    [
        'departure_airport' => 'MRS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:05:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:50:00',
        'airline' => 'Air France',
        'price' => 185.00,
        'outbound_duration' => '6h00',
        'outbound_stops' => 1,
        'return_duration' => '4h50',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = "MRS"');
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
    echo "OK Marseille départ 6: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'MRS' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s : +%.0f€\n", $r['departure_time'], $r['price']);
}
