<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-02-13';
$returnDate = '2026-02-16';

$flights = [
    // Scandinavian Airlines BRU 10:20→11:50 (1h30 direct) / retour 12:55→14:30 (1h35 direct) +0€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:20:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '12:55:00',
        'return_arrival_time' => '14:30:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 0.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '1h35',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BRU 10:20→11:50 (1h30 direct) / retour 08:00→09:40 (1h40 direct) +0€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:20:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '08:00:00',
        'return_arrival_time' => '09:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 0.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '1h40',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BRU 15:10→16:40 (1h30 direct) / retour 12:55→14:30 (1h35 direct) +0€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:10:00',
        'arrival_time' => '16:40:00',
        'return_departure_time' => '12:55:00',
        'return_arrival_time' => '14:30:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 0.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '1h35',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BRU 15:10→16:40 (1h30 direct) / retour 08:00→09:40 (1h40 direct) +0€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:10:00',
        'arrival_time' => '16:40:00',
        'return_departure_time' => '08:00:00',
        'return_arrival_time' => '09:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 0.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '1h40',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BRU 10:20→11:50 (1h30 direct) / retour 18:15→19:50 (1h35 direct) +35€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:20:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '18:15:00',
        'return_arrival_time' => '19:50:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 35.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '1h35',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BRU 15:10→16:40 (1h30 direct) / retour 18:15→19:50 (1h35 direct) +35€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:10:00',
        'arrival_time' => '16:40:00',
        'return_departure_time' => '18:15:00',
        'return_arrival_time' => '19:50:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 35.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '1h35',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BRU 10:20→11:50 (1h30 direct) / retour 14:00→18:40 (4h40•1esc) +200€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:20:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '14:00:00',
        'return_arrival_time' => '18:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 200.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '4h40',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BRU 15:10→16:40 (1h30 direct) / retour 14:00→18:40 (4h40•1esc) +200€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:10:00',
        'arrival_time' => '16:40:00',
        'return_departure_time' => '14:00:00',
        'return_arrival_time' => '18:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 200.00,
        'outbound_duration' => '1h30',
        'outbound_stops' => 0,
        'return_duration' => '4h40',
        'return_stops' => 1,
    ],
    // Lufthansa BRU 14:25→18:20 (3h55•1esc) / retour 13:10→17:15 (4h05•1esc) +255€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:25:00',
        'arrival_time' => '18:20:00',
        'return_departure_time' => '13:10:00',
        'return_arrival_time' => '17:15:00',
        'airline' => 'Lufthansa',
        'price' => 255.00,
        'outbound_duration' => '3h55',
        'outbound_stops' => 1,
        'return_duration' => '4h05',
        'return_stops' => 1,
    ],
    // Lufthansa BRU 14:25→18:20 (3h55•1esc) / retour 08:55→13:10 (4h15•1esc) +255€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:25:00',
        'arrival_time' => '18:20:00',
        'return_departure_time' => '08:55:00',
        'return_arrival_time' => '13:10:00',
        'airline' => 'Lufthansa',
        'price' => 255.00,
        'outbound_duration' => '3h55',
        'outbound_stops' => 1,
        'return_duration' => '4h15',
        'return_stops' => 1,
    ],
    // Lufthansa BRU 14:25→18:20 (3h55•1esc) / retour 18:50→22:30 (3h40•1esc) +295€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:25:00',
        'arrival_time' => '18:20:00',
        'return_departure_time' => '18:50:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Lufthansa',
        'price' => 295.00,
        'outbound_duration' => '3h55',
        'outbound_stops' => 1,
        'return_duration' => '3h40',
        'return_stops' => 1,
    ],
    // Lufthansa BRU 09:30→13:45 (4h15•1esc) / retour 13:10→17:15 (4h05•1esc) +520€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:30:00',
        'arrival_time' => '13:45:00',
        'return_departure_time' => '13:10:00',
        'return_arrival_time' => '17:15:00',
        'airline' => 'Lufthansa',
        'price' => 520.00,
        'outbound_duration' => '4h15',
        'outbound_stops' => 1,
        'return_duration' => '4h05',
        'return_stops' => 1,
    ],
    // Lufthansa BRU 09:30→13:45 (4h15•1esc) / retour 08:55→13:10 (4h15•1esc) +520€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:30:00',
        'arrival_time' => '13:45:00',
        'return_departure_time' => '08:55:00',
        'return_arrival_time' => '13:10:00',
        'airline' => 'Lufthansa',
        'price' => 520.00,
        'outbound_duration' => '4h15',
        'outbound_stops' => 1,
        'return_duration' => '4h15',
        'return_stops' => 1,
    ],
    // Lufthansa BRU 09:30→13:45 (4h15•1esc) / retour 18:50→22:30 (3h40•1esc) +560€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:30:00',
        'arrival_time' => '13:45:00',
        'return_departure_time' => '18:50:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Lufthansa',
        'price' => 560.00,
        'outbound_duration' => '4h15',
        'outbound_stops' => 1,
        'return_duration' => '3h40',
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
    echo "OK Bruxelles départ 1: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT airline, departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'BRU' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s %s : +%.0f€\n", $r['airline'], $r['departure_time'], $r['price']);
}
