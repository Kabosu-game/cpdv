<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-03-13';
$returnDate = '2026-03-16';

$flights = [
    // Air France LYS 10:25→17:00 (6h35•1esc) / retour 17:55→22:30 (4h35•1esc) +0€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:25:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '17:55:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '6h35',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Lufthansa LYS 13:05→17:35 (4h30•1esc) / retour 10:10→14:20 (4h10•1esc) +30€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:05:00',
        'arrival_time' => '17:35:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '14:20:00',
        'airline' => 'Lufthansa',
        'price' => 30.00,
        'outbound_duration' => '4h30',
        'outbound_stops' => 1,
        'return_duration' => '4h10',
        'return_stops' => 1,
    ],
    // Air France LYS 12:00→17:00 (5h00•1esc) / retour 17:55→22:30 (4h35•1esc) +20€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:00:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '17:55:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Air France',
        'price' => 20.00,
        'outbound_duration' => '5h00',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Lufthansa LYS 13:05→17:35 (4h30•1esc) / retour 13:10→17:40 (4h30•1esc) +40€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:05:00',
        'arrival_time' => '17:35:00',
        'return_departure_time' => '13:10:00',
        'return_arrival_time' => '17:40:00',
        'airline' => 'Lufthansa',
        'price' => 40.00,
        'outbound_duration' => '4h30',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines LYS 14:10→18:55 (4h45•1esc) / retour 17:25→22:30 (5h05•1esc) +300€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:10:00',
        'arrival_time' => '18:55:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 300.00,
        'outbound_duration' => '4h45',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines LYS 14:10→18:55 (4h45•1esc) / retour 11:25→17:35 (6h10•1esc) +300€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:10:00',
        'arrival_time' => '18:55:00',
        'return_departure_time' => '11:25:00',
        'return_arrival_time' => '17:35:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 300.00,
        'outbound_duration' => '4h45',
        'outbound_stops' => 1,
        'return_duration' => '6h10',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines LYS 14:10→18:55 (4h45•1esc) / retour 08:10→13:25 (5h15•1esc) +315€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:10:00',
        'arrival_time' => '18:55:00',
        'return_departure_time' => '08:10:00',
        'return_arrival_time' => '13:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 315.00,
        'outbound_duration' => '4h45',
        'outbound_stops' => 1,
        'return_duration' => '5h15',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines LYS 14:10→18:55 (4h45•1esc) / retour 15:20→22:15 (6h55•1esc) +390€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:10:00',
        'arrival_time' => '18:55:00',
        'return_departure_time' => '15:20:00',
        'return_arrival_time' => '22:15:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 390.00,
        'outbound_duration' => '4h45',
        'outbound_stops' => 1,
        'return_duration' => '6h55',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines LYS 10:25→16:05 (5h40•1esc) / retour 17:25→22:30 (5h05•1esc) +390€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:25:00',
        'arrival_time' => '16:05:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 390.00,
        'outbound_duration' => '5h40',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines LYS 10:25→16:05 (5h40•1esc) / retour 11:25→17:35 (6h10•1esc) +390€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:25:00',
        'arrival_time' => '16:05:00',
        'return_departure_time' => '11:25:00',
        'return_arrival_time' => '17:35:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 390.00,
        'outbound_duration' => '5h40',
        'outbound_stops' => 1,
        'return_duration' => '6h10',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines LYS 10:25→16:05 (5h40•1esc) / retour 08:10→13:25 (5h15•1esc) +405€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:25:00',
        'arrival_time' => '16:05:00',
        'return_departure_time' => '08:10:00',
        'return_arrival_time' => '13:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 405.00,
        'outbound_duration' => '5h40',
        'outbound_stops' => 1,
        'return_duration' => '5h15',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines LYS 06:55→13:00 (6h05•1esc) / retour 17:25→22:30 (5h05•1esc) +450€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:55:00',
        'arrival_time' => '13:00:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 450.00,
        'outbound_duration' => '6h05',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines LYS 06:55→13:00 (6h05•1esc) / retour 11:25→17:35 (6h10•1esc) +450€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:55:00',
        'arrival_time' => '13:00:00',
        'return_departure_time' => '11:25:00',
        'return_arrival_time' => '17:35:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 450.00,
        'outbound_duration' => '6h05',
        'outbound_stops' => 1,
        'return_duration' => '6h10',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines LYS 14:10→18:55 (4h45•1esc) / retour 08:20→14:05 (5h45•1esc) +450€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:10:00',
        'arrival_time' => '18:55:00',
        'return_departure_time' => '08:20:00',
        'return_arrival_time' => '14:05:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 450.00,
        'outbound_duration' => '4h45',
        'outbound_stops' => 1,
        'return_duration' => '5h45',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines LYS 06:40→11:50 (5h10•1esc) / retour 17:25→22:30 (5h05•1esc) +460€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:40:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 460.00,
        'outbound_duration' => '5h10',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = "LYS"');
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
    echo "OK Lyon départ 2: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'LYS' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s : +%.0f€\n", $r['departure_time'], $r['price']);
}
