<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-07-03';
$returnDate = '2026-07-06';

$flights = [
    // Scandinavian Airlines GVA 11:05→13:05 (2h00 direct) / retour 08:15→10:20 (2h05 direct) +0€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:05:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '08:15:00',
        'return_arrival_time' => '10:20:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 0.00,
        'outbound_duration' => '2h00',
        'outbound_stops' => 0,
        'return_duration' => '2h05',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines GVA 11:05→13:05 (2h00 direct) / retour 12:40→14:40 (2h00 direct) +80€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:05:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '14:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 80.00,
        'outbound_duration' => '2h00',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines GVA 15:25→17:25 (2h00 direct) / retour 08:15→10:20 (2h05 direct) +100€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:25:00',
        'arrival_time' => '17:25:00',
        'return_departure_time' => '08:15:00',
        'return_arrival_time' => '10:20:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 100.00,
        'outbound_duration' => '2h00',
        'outbound_stops' => 0,
        'return_duration' => '2h05',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines GVA 15:25→17:25 (2h00 direct) / retour 12:40→14:40 (2h00 direct) +175€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:25:00',
        'arrival_time' => '17:25:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '14:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 175.00,
        'outbound_duration' => '2h00',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Lufthansa GVA 07:15→11:40 (4h25•1esc) / retour 12:40→17:45 (5h05•1esc) +295€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:15:00',
        'arrival_time' => '11:40:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:45:00',
        'airline' => 'Lufthansa',
        'price' => 295.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
    // Lufthansa GVA 06:10→11:40 (5h30•1esc) / retour 12:40→17:45 (5h05•1esc) +295€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:10:00',
        'arrival_time' => '11:40:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:45:00',
        'airline' => 'Lufthansa',
        'price' => 295.00,
        'outbound_duration' => '5h30',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
    // Swiss GVA 10:00→14:10 (4h10•1esc) / retour 09:40→13:50 (4h10•1esc) +360€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:00:00',
        'arrival_time' => '14:10:00',
        'return_departure_time' => '09:40:00',
        'return_arrival_time' => '13:50:00',
        'airline' => 'Swiss',
        'price' => 360.00,
        'outbound_duration' => '4h10',
        'outbound_stops' => 1,
        'return_duration' => '4h10',
        'return_stops' => 1,
    ],
    // Lufthansa GVA 08:35→13:55 (5h20•1esc) / retour 12:40→17:45 (5h05•1esc) +395€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '08:35:00',
        'arrival_time' => '13:55:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:45:00',
        'airline' => 'Lufthansa',
        'price' => 395.00,
        'outbound_duration' => '5h20',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
    // Swiss GVA 10:00→14:10 (4h10•1esc) / retour 15:00→18:55 (3h55•1esc) +410€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:00:00',
        'arrival_time' => '14:10:00',
        'return_departure_time' => '15:00:00',
        'return_arrival_time' => '18:55:00',
        'airline' => 'Swiss',
        'price' => 410.00,
        'outbound_duration' => '4h10',
        'outbound_stops' => 1,
        'return_duration' => '3h55',
        'return_stops' => 1,
    ],
    // Air France GVA 07:20→13:05 (5h45•1esc) / retour 12:20→17:25 (5h05•1esc) +425€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:20:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:25:00',
        'airline' => 'Air France',
        'price' => 425.00,
        'outbound_duration' => '5h45',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
    // Swiss GVA 14:55→19:10 (4h15•1esc) / retour 09:40→13:50 (4h10•1esc) +430€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:55:00',
        'arrival_time' => '19:10:00',
        'return_departure_time' => '09:40:00',
        'return_arrival_time' => '13:50:00',
        'airline' => 'Swiss',
        'price' => 430.00,
        'outbound_duration' => '4h15',
        'outbound_stops' => 1,
        'return_duration' => '4h10',
        'return_stops' => 1,
    ],
    // Lufthansa GVA 06:10→11:55 (5h45•1esc) / retour 12:40→17:45 (5h05•1esc) +440€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:10:00',
        'arrival_time' => '11:55:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:45:00',
        'airline' => 'Lufthansa',
        'price' => 440.00,
        'outbound_duration' => '5h45',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
    // Lufthansa GVA 14:20→18:25 (4h05•1esc) / retour 12:40→17:45 (5h05•1esc) +450€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:20:00',
        'arrival_time' => '18:25:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:45:00',
        'airline' => 'Lufthansa',
        'price' => 450.00,
        'outbound_duration' => '4h05',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
    // Air France GVA 12:00→17:05 (5h05•1esc) / retour 12:20→17:25 (5h05•1esc) +460€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:00:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '17:25:00',
        'airline' => 'Air France',
        'price' => 460.00,
        'outbound_duration' => '5h05',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
    // Swiss GVA 14:55→19:10 (4h15•1esc) / retour 15:00→18:55 (3h55•1esc) +475€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:55:00',
        'arrival_time' => '19:10:00',
        'return_departure_time' => '15:00:00',
        'return_arrival_time' => '18:55:00',
        'airline' => 'Swiss',
        'price' => 475.00,
        'outbound_duration' => '4h15',
        'outbound_stops' => 1,
        'return_duration' => '3h55',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = "GVA"');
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
    echo "OK Genève départ 6: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'GVA' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s : +%.0f€\n", $r['departure_time'], $r['price']);
}
