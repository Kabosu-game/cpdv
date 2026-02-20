<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-08-07';
$returnDate = '2026-08-10';

$flights = [
    // Transavia ORY 09:10→11:15 (2h05 direct) / retour 19:45→21:55 (2h10 direct) +0€
    [
        'departure_airport' => 'ORY',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:10:00',
        'arrival_time' => '11:15:00',
        'return_departure_time' => '19:45:00',
        'return_arrival_time' => '21:55:00',
        'airline' => 'Transavia',
        'price' => 0.00,
        'outbound_duration' => '2h05',
        'outbound_stops' => 0,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines CDG 11:15→13:05 (1h50 direct) / retour 08:25→10:25 (2h00 direct) +310€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:15:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '08:25:00',
        'return_arrival_time' => '10:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 310.00,
        'outbound_duration' => '1h50',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Transavia ORY 16:50→18:55 (2h05 direct) / retour 19:45→21:55 (2h10 direct) +0€
    [
        'departure_airport' => 'ORY',
        'arrival_airport' => 'CPH',
        'departure_time' => '16:50:00',
        'arrival_time' => '18:55:00',
        'return_departure_time' => '19:45:00',
        'return_arrival_time' => '21:55:00',
        'airline' => 'Transavia',
        'price' => 0.00,
        'outbound_duration' => '2h05',
        'outbound_stops' => 0,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // Transavia ORY 09:10→11:15 (2h05 direct) / retour 11:55→14:05 (2h10 direct) +25€
    [
        'departure_airport' => 'ORY',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:10:00',
        'arrival_time' => '11:15:00',
        'return_departure_time' => '11:55:00',
        'return_arrival_time' => '14:05:00',
        'airline' => 'Transavia',
        'price' => 25.00,
        'outbound_duration' => '2h05',
        'outbound_stops' => 0,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // Transavia ORY 16:50→18:55 (2h05 direct) / retour 11:55→14:05 (2h10 direct) +25€
    [
        'departure_airport' => 'ORY',
        'arrival_airport' => 'CPH',
        'departure_time' => '16:50:00',
        'arrival_time' => '18:55:00',
        'return_departure_time' => '11:55:00',
        'return_arrival_time' => '14:05:00',
        'airline' => 'Transavia',
        'price' => 25.00,
        'outbound_duration' => '2h05',
        'outbound_stops' => 0,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // Lufthansa CDG 12:00→16:25 (4h25•1esc) / retour 12:40→17:55 (5h15•1esc) +115€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:00:00',
        'arrival_time' => '16:25:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:55:00',
        'airline' => 'Lufthansa',
        'price' => 115.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '5h15',
        'return_stops' => 1,
    ],
    // Lufthansa CDG 12:00→16:25 (4h25•1esc) / retour 12:40→17:15 (4h35•1esc) +135€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:00:00',
        'arrival_time' => '16:25:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:15:00',
        'airline' => 'Lufthansa',
        'price' => 135.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Lufthansa CDG 12:00→16:25 (4h25•1esc) / retour 08:40→13:40 (5h00•1esc) +135€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:00:00',
        'arrival_time' => '16:25:00',
        'return_departure_time' => '08:40:00',
        'return_arrival_time' => '13:40:00',
        'airline' => 'Lufthansa',
        'price' => 135.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
        'return_stops' => 1,
    ],
    // Air France CDG 07:20→09:15 (1h55 direct) / retour 10:10→12:10 (2h00 direct) +145€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:20:00',
        'arrival_time' => '09:15:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '12:10:00',
        'airline' => 'Air France',
        'price' => 145.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 07:20→09:15 (1h55 direct) / retour 12:20→14:20 (2h00 direct) +145€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:20:00',
        'arrival_time' => '09:15:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '14:20:00',
        'airline' => 'Air France',
        'price' => 145.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 07:20→09:15 (1h55 direct) / retour 19:40→21:40 (2h00 direct) +145€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:20:00',
        'arrival_time' => '09:15:00',
        'return_departure_time' => '19:40:00',
        'return_arrival_time' => '21:40:00',
        'airline' => 'Air France',
        'price' => 145.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 16:50→18:45 (1h55 direct) / retour 10:10→12:10 (2h00 direct) +145€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '16:50:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '12:10:00',
        'airline' => 'Air France',
        'price' => 145.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 16:50→18:45 (1h55 direct) / retour 12:20→14:20 (2h00 direct) +145€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '16:50:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '14:20:00',
        'airline' => 'Air France',
        'price' => 145.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 16:50→18:45 (1h55 direct) / retour 19:40→21:40 (2h00 direct) +145€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '16:50:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '19:40:00',
        'return_arrival_time' => '21:40:00',
        'airline' => 'Air France',
        'price' => 145.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 15:10→17:05 (1h55 direct) / retour 10:10→12:10 (2h00 direct) +165€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:10:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '12:10:00',
        'airline' => 'Air France',
        'price' => 165.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport IN ("CDG", "ORY")');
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
    echo "OK Paris départ 7: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport IN ('CDG', 'ORY') ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s : +%.0f€\n", $r['departure_time'], $r['price']);
}
