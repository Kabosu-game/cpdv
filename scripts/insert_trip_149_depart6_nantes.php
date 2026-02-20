<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-07-03';
$returnDate = '2026-07-06';

$flights = [
    // Air France NTE 06:00→11:25 (5h25•1esc) / retour 18:00→22:30 (4h30•1esc) -10€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Air France',
        'price' => -10.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines NTE 09:20→11:40 (2h20 direct) / retour 10:35→13:00 (2h25 direct) +60€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:20:00',
        'arrival_time' => '11:40:00',
        'return_departure_time' => '10:35:00',
        'return_arrival_time' => '13:00:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 60.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '2h25',
        'return_stops' => 0,
    ],
    // Lufthansa NTE 06:05→11:55 (5h50•1esc) / retour 17:10→23:30 (6h20•1esc) +20€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:05:00',
        'arrival_time' => '11:55:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '23:30:00',
        'airline' => 'Lufthansa',
        'price' => 20.00,
        'outbound_duration' => '5h50',
        'outbound_stops' => 1,
        'return_duration' => '6h20',
        'return_stops' => 1,
    ],
    // Lufthansa NTE 06:40→11:40 (5h00•1esc) / retour 17:10→23:30 (6h20•1esc) +30€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:40:00',
        'arrival_time' => '11:40:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '23:30:00',
        'airline' => 'Lufthansa',
        'price' => 30.00,
        'outbound_duration' => '5h00',
        'outbound_stops' => 1,
        'return_duration' => '6h20',
        'return_stops' => 1,
    ],
    // Air France NTE 06:00→11:25 (5h25•1esc) / retour 10:10→16:15 (6h05•1esc) +30€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '16:15:00',
        'airline' => 'Air France',
        'price' => 30.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '6h05',
        'return_stops' => 1,
    ],
    // Lufthansa NTE 13:20→18:40 (5h20•1esc) / retour 17:10→23:30 (6h20•1esc) +50€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:20:00',
        'arrival_time' => '18:40:00',
        'return_departure_time' => '17:10:00',
        'return_arrival_time' => '23:30:00',
        'airline' => 'Lufthansa',
        'price' => 50.00,
        'outbound_duration' => '5h20',
        'outbound_stops' => 1,
        'return_duration' => '6h20',
        'return_stops' => 1,
    ],
    // Air France NTE 06:00→11:25 (5h25•1esc) / retour 12:20→17:05 (4h45•1esc) +55€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:05:00',
        'airline' => 'Air France',
        'price' => 55.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '4h45',
        'return_stops' => 1,
    ],
    // Air France NTE 06:00→11:25 (5h25•1esc) / retour 10:10→17:05 (6h55•1esc) +55€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '17:05:00',
        'airline' => 'Air France',
        'price' => 55.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '6h55',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines NTE 14:15→16:35 (2h20 direct) / retour 10:35→13:00 (2h25 direct) +60€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:15:00',
        'arrival_time' => '16:35:00',
        'return_departure_time' => '10:35:00',
        'return_arrival_time' => '13:00:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 60.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '2h25',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines NTE 09:20→11:40 (2h20 direct) / retour 12:55→19:40 (6h45•1esc) +70€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:20:00',
        'arrival_time' => '11:40:00',
        'return_departure_time' => '12:55:00',
        'return_arrival_time' => '19:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 70.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '6h45',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines NTE 14:15→16:35 (2h20 direct) / retour 12:55→19:40 (6h45•1esc) +70€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:15:00',
        'arrival_time' => '16:35:00',
        'return_departure_time' => '12:55:00',
        'return_arrival_time' => '19:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 70.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '6h45',
        'return_stops' => 1,
    ],
    // Air France NTE 06:00→11:25 (5h25•1esc) / retour 10:10→15:50 (5h40•1esc) +70€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '15:50:00',
        'airline' => 'Air France',
        'price' => 70.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h40',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines NTE 09:20→11:40 (2h20 direct) / retour 09:00→14:50 (5h50•1esc) +75€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:20:00',
        'arrival_time' => '11:40:00',
        'return_departure_time' => '09:00:00',
        'return_arrival_time' => '14:50:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 75.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines NTE 14:15→16:35 (2h20 direct) / retour 09:00→14:50 (5h50•1esc) +75€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:15:00',
        'arrival_time' => '16:35:00',
        'return_departure_time' => '09:00:00',
        'return_arrival_time' => '14:50:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 75.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines NTE 09:20→11:40 (2h20 direct) / retour 08:00→14:50 (6h50•1esc) +75€
    [
        'departure_airport' => 'NTE',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:20:00',
        'arrival_time' => '11:40:00',
        'return_departure_time' => '08:00:00',
        'return_arrival_time' => '14:50:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 75.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '6h50',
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
    echo "OK Nantes départ 6: " . count($flights) . " vols\n";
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
