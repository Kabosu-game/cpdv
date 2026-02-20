<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-05-01';
$returnDate = '2026-05-04';

$flights = [
    // Scandinavian Airlines NCE 09:25→11:45 (2h20 direct) / retour 11:00→13:25 (2h25 direct) +0€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:25:00',
        'arrival_time' => '11:45:00',
        'return_departure_time' => '11:00:00',
        'return_arrival_time' => '13:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 0.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '2h25',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines NCE 09:25→11:45 (2h20 direct) / retour 09:00→14:50 (5h50•1esc) +25€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:25:00',
        'arrival_time' => '11:45:00',
        'return_departure_time' => '09:00:00',
        'return_arrival_time' => '14:50:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 25.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines NCE 09:25→11:45 (2h20 direct) / retour 08:00→14:50 (6h50•1esc) +25€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:25:00',
        'arrival_time' => '11:45:00',
        'return_departure_time' => '08:00:00',
        'return_arrival_time' => '14:50:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 25.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '6h50',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines NCE 14:15→16:35 (2h20 direct) / retour 11:00→13:25 (2h25 direct) +55€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:15:00',
        'arrival_time' => '16:35:00',
        'return_departure_time' => '11:00:00',
        'return_arrival_time' => '13:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 55.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '2h25',
        'return_stops' => 0,
    ],
    // Air France NCE 06:00→11:25 (5h25•1esc) / retour 18:00→22:40 (4h40•1esc) +65€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:40:00',
        'airline' => 'Air France',
        'price' => 65.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '4h40',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines NCE 14:15→16:35 (2h20 direct) / retour 09:00→14:50 (5h50•1esc) +80€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:15:00',
        'arrival_time' => '16:35:00',
        'return_departure_time' => '09:00:00',
        'return_arrival_time' => '14:50:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 80.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines NCE 14:15→16:35 (2h20 direct) / retour 08:00→14:50 (6h50•1esc) +80€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:15:00',
        'arrival_time' => '16:35:00',
        'return_departure_time' => '08:00:00',
        'return_arrival_time' => '14:50:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 80.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '6h50',
        'return_stops' => 1,
    ],
    // Air France NCE 06:00→11:25 (5h25•1esc) / retour 12:20→17:05 (4h45•1esc) +85€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:05:00',
        'airline' => 'Air France',
        'price' => 85.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '4h45',
        'return_stops' => 1,
    ],
    // Air France NCE 06:00→11:25 (5h25•1esc) / retour 12:20→18:30 (6h10•1esc) +85€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:30:00',
        'airline' => 'Air France',
        'price' => 85.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '6h10',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines NCE 12:00→17:10 (5h10•1esc) / retour 11:00→13:25 (2h25 direct) +90€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:00:00',
        'arrival_time' => '17:10:00',
        'return_departure_time' => '11:00:00',
        'return_arrival_time' => '13:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 90.00,
        'outbound_duration' => '5h10',
        'outbound_stops' => 1,
        'return_duration' => '2h25',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines NCE 12:00→18:25 (6h25•1esc) / retour 11:00→13:25 (2h25 direct) +90€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:00:00',
        'arrival_time' => '18:25:00',
        'return_departure_time' => '11:00:00',
        'return_arrival_time' => '13:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 90.00,
        'outbound_duration' => '6h25',
        'outbound_stops' => 1,
        'return_duration' => '2h25',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines NCE 10:00→16:20 (6h20•1esc) / retour 11:00→13:25 (2h25 direct) +95€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:00:00',
        'arrival_time' => '16:20:00',
        'return_departure_time' => '11:00:00',
        'return_arrival_time' => '13:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 95.00,
        'outbound_duration' => '6h20',
        'outbound_stops' => 1,
        'return_duration' => '2h25',
        'return_stops' => 0,
    ],
    // Air France NCE 07:10→13:05 (5h55•1esc) / retour 18:00→22:40 (4h40•1esc) +105€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:10:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '22:40:00',
        'airline' => 'Air France',
        'price' => 105.00,
        'outbound_duration' => '5h55',
        'outbound_stops' => 1,
        'return_duration' => '4h40',
        'return_stops' => 1,
    ],
    // Air France NCE 07:10→13:05 (5h55•1esc) / retour 12:20→17:05 (4h45•1esc) +110€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:10:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:05:00',
        'airline' => 'Air France',
        'price' => 110.00,
        'outbound_duration' => '5h55',
        'outbound_stops' => 1,
        'return_duration' => '4h45',
        'return_stops' => 1,
    ],
    // Air France NCE 07:10→13:05 (5h55•1esc) / retour 12:20→18:30 (6h10•1esc) +110€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:10:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:30:00',
        'airline' => 'Air France',
        'price' => 110.00,
        'outbound_duration' => '5h55',
        'outbound_stops' => 1,
        'return_duration' => '6h10',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = "NCE"');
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
    echo "OK Nice départ 4: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'NCE' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s : +%.0f€\n", $r['departure_time'], $r['price']);
}
