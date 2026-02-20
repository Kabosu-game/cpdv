<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-05-01';
$returnDate = '2026-05-04';

$flights = [
    // Scandinavian Airlines BRU 15:15→16:45 (1h30 direct) / retour 17:00→18:30 (1h30 direct) +0€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:15:00',
        'arrival_time' => '16:45:00',
        'return_departure_time' => '17:00:00',
        'return_arrival_time' => '18:30:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 0.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '1h30',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BRU 15:15→16:45 (1h30 direct) / retour 16:10→20:30 (4h20•1esc) +0€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:15:00',
        'arrival_time' => '16:45:00',
        'return_departure_time' => '16:10:00',
        'return_arrival_time' => '20:30:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 0.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '4h20',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BRU 10:20→11:50 (1h30 direct) / retour 17:00→18:30 (1h30 direct) +50€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:20:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '17:00:00',
        'return_arrival_time' => '18:30:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 50.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '1h30',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BRU 10:20→11:50 (1h30 direct) / retour 16:10→20:30 (4h20•1esc) +50€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:20:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '16:10:00',
        'return_arrival_time' => '20:30:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 50.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '4h20',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BRU 15:15→16:45 (1h30 direct) / retour 13:05→14:35 (1h30 direct) +80€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:15:00',
        'arrival_time' => '16:45:00',
        'return_departure_time' => '13:05:00',
        'return_arrival_time' => '14:35:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 80.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '1h30',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BRU 15:15→16:45 (1h30 direct) / retour 18:20→19:50 (1h30 direct) +80€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:15:00',
        'arrival_time' => '16:45:00',
        'return_departure_time' => '18:20:00',
        'return_arrival_time' => '19:50:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 80.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '1h30',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BRU 15:15→16:45 (1h30 direct) / retour 08:05→09:40 (1h35 direct) +80€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:15:00',
        'arrival_time' => '16:45:00',
        'return_departure_time' => '08:05:00',
        'return_arrival_time' => '09:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 80.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '1h35',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BRU 15:15→16:45 (1h30 direct) / retour 13:50→18:15 (4h25•1esc) +105€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:15:00',
        'arrival_time' => '16:45:00',
        'return_departure_time' => '13:50:00',
        'return_arrival_time' => '18:15:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 105.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BRU 10:20→11:50 (1h30 direct) / retour 13:05→14:35 (1h30 direct) +120€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:20:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '13:05:00',
        'return_arrival_time' => '14:35:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 120.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '1h30',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BRU 10:20→11:50 (1h30 direct) / retour 18:20→19:50 (1h30 direct) +120€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:20:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '18:20:00',
        'return_arrival_time' => '19:50:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 120.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '1h30',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BRU 10:20→11:50 (1h30 direct) / retour 08:05→09:40 (1h35 direct) +120€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:20:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '08:05:00',
        'return_arrival_time' => '09:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 120.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '1h35',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BRU 10:20→11:50 (1h30 direct) / retour 13:50→18:15 (4h25•1esc) +125€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:20:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '13:50:00',
        'return_arrival_time' => '18:15:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 125.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Lufthansa BRU 14:25→18:25 (4h00•1esc) / retour 18:45→22:35 (3h50•1esc) +385€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:25:00',
        'arrival_time' => '18:25:00',
        'return_departure_time' => '18:45:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Lufthansa',
        'price' => 385.00,
        'outbound_duration' => '4h00',
        'outbound_stops' => 1,
        'return_duration' => '3h50',
        'return_stops' => 1,
    ],
    // Lufthansa BRU 14:25→18:25 (4h00•1esc) / retour 08:40→13:10 (4h30•1esc) +485€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:25:00',
        'arrival_time' => '18:25:00',
        'return_departure_time' => '08:40:00',
        'return_arrival_time' => '13:10:00',
        'airline' => 'Lufthansa',
        'price' => 485.00,
        'outbound_duration' => '4h00',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
    // Lufthansa BRU 09:30→13:55 (4h25•1esc) / retour 18:45→22:35 (3h50•1esc) +485€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:30:00',
        'arrival_time' => '13:55:00',
        'return_departure_time' => '18:45:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Lufthansa',
        'price' => 485.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '3h50',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = "BRU"');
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
    echo "OK Bruxelles départ 4: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'BRU' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s : +%.0f€\n", $r['departure_time'], $r['price']);
}
