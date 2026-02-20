<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-02-13';
$returnDate = '2026-02-16';

$flights = [
    // Lufthansa BSL 14:20→18:20 (4h00•1esc) / retour 08:55→12:30 (3h35•1esc) +0€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:20:00',
        'arrival_time' => '18:20:00',
        'return_departure_time' => '08:55:00',
        'return_arrival_time' => '12:30:00',
        'airline' => 'Lufthansa',
        'price' => 0.00,
        'outbound_duration' => '4h00',
        'outbound_stops' => 1,
        'return_duration' => '3h35',
        'return_stops' => 1,
    ],
    // EasyJet BSL 14:35→16:25 (1h50 direct) / retour 15:45→17:35 (1h50 direct) +50€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:35:00',
        'arrival_time' => '16:25:00',
        'return_departure_time' => '15:45:00',
        'return_arrival_time' => '17:35:00',
        'airline' => 'EasyJet',
        'price' => 50.00,
        'outbound_duration' => '1h50',
        'outbound_stops' => 0,
        'return_duration' => '1h50',
        'return_stops' => 0,
    ],
    // Lufthansa BSL 14:20→18:20 (4h00•1esc) / retour 10:10→13:45 (3h35•1esc) +10€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:20:00',
        'arrival_time' => '18:20:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '13:45:00',
        'airline' => 'Lufthansa',
        'price' => 10.00,
        'outbound_duration' => '4h00',
        'outbound_stops' => 1,
        'return_duration' => '3h35',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 14:20→18:20 (4h00•1esc) / retour 14:20→18:20 (4h00•1esc) +10€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:20:00',
        'arrival_time' => '18:20:00',
        'return_departure_time' => '14:20:00',
        'return_arrival_time' => '18:20:00',
        'airline' => 'Lufthansa',
        'price' => 10.00,
        'outbound_duration' => '4h00',
        'outbound_stops' => 1,
        'return_duration' => '4h00',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 14:20→18:20 (4h00•1esc) / retour 18:50→22:15 (3h25•1esc) +50€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:20:00',
        'arrival_time' => '18:20:00',
        'return_departure_time' => '18:50:00',
        'return_arrival_time' => '22:15:00',
        'airline' => 'Lufthansa',
        'price' => 50.00,
        'outbound_duration' => '4h00',
        'outbound_stops' => 1,
        'return_duration' => '3h25',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BSL 11:15→16:15 (5h00•1esc) / retour 18:05→22:05 (4h00•1esc) +90€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:15:00',
        'arrival_time' => '16:15:00',
        'return_departure_time' => '18:05:00',
        'return_arrival_time' => '22:05:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 90.00,
        'outbound_duration' => '5h00',
        'outbound_stops' => 1,
        'return_duration' => '4h00',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BSL 11:15→16:15 (5h00•1esc) / retour 12:45→17:25 (4h40•1esc) +90€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:15:00',
        'arrival_time' => '16:15:00',
        'return_departure_time' => '12:45:00',
        'return_arrival_time' => '17:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 90.00,
        'outbound_duration' => '5h00',
        'outbound_stops' => 1,
        'return_duration' => '4h40',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 13:10→17:35 (4h25•1esc) / retour 08:55→12:30 (3h35•1esc) +90€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:10:00',
        'arrival_time' => '17:35:00',
        'return_departure_time' => '08:55:00',
        'return_arrival_time' => '12:30:00',
        'airline' => 'Lufthansa',
        'price' => 90.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '3h35',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 13:10→17:35 (4h25•1esc) / retour 10:10→13:45 (3h35•1esc) +100€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:10:00',
        'arrival_time' => '17:35:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '13:45:00',
        'airline' => 'Lufthansa',
        'price' => 100.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '3h35',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 13:10→17:35 (4h25•1esc) / retour 14:20→18:20 (4h00•1esc) +100€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:10:00',
        'arrival_time' => '17:35:00',
        'return_departure_time' => '14:20:00',
        'return_arrival_time' => '18:20:00',
        'airline' => 'Lufthansa',
        'price' => 100.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '4h00',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 13:10→17:35 (4h25•1esc) / retour 18:50→22:15 (3h25•1esc) +140€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:10:00',
        'arrival_time' => '17:35:00',
        'return_departure_time' => '18:50:00',
        'return_arrival_time' => '22:15:00',
        'airline' => 'Lufthansa',
        'price' => 140.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '3h25',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 06:45→12:00 (5h15•1esc) / retour 08:55→12:30 (3h35•1esc) +155€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:45:00',
        'arrival_time' => '12:00:00',
        'return_departure_time' => '08:55:00',
        'return_arrival_time' => '12:30:00',
        'airline' => 'Lufthansa',
        'price' => 155.00,
        'outbound_duration' => '5h15',
        'outbound_stops' => 1,
        'return_duration' => '3h35',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 06:45→12:00 (5h15•1esc) / retour 10:10→13:45 (3h35•1esc) +165€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:45:00',
        'arrival_time' => '12:00:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '13:45:00',
        'airline' => 'Lufthansa',
        'price' => 165.00,
        'outbound_duration' => '5h15',
        'outbound_stops' => 1,
        'return_duration' => '3h35',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 06:45→12:00 (5h15•1esc) / retour 14:20→18:20 (4h00•1esc) +165€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:45:00',
        'arrival_time' => '12:00:00',
        'return_departure_time' => '14:20:00',
        'return_arrival_time' => '18:20:00',
        'airline' => 'Lufthansa',
        'price' => 165.00,
        'outbound_duration' => '5h15',
        'outbound_stops' => 1,
        'return_duration' => '4h00',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 06:45→12:00 (5h15•1esc) / retour 18:50→22:15 (3h25•1esc) +205€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:45:00',
        'arrival_time' => '12:00:00',
        'return_departure_time' => '18:50:00',
        'return_arrival_time' => '22:15:00',
        'airline' => 'Lufthansa',
        'price' => 205.00,
        'outbound_duration' => '5h15',
        'outbound_stops' => 1,
        'return_duration' => '3h25',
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
    echo "OK Bâle-Mulhouse départ 1: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT airline, departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'BSL' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s %s : +%.0f€\n", $r['airline'], $r['departure_time'], $r['price']);
}
