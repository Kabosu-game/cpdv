<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-04-10';
$returnDate = '2026-04-13';

$flights = [
    // Air France CDG 07:20→09:15 (1h55 direct) / retour 10:10→12:10 (2h00 direct) +0€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:20:00',
        'arrival_time' => '09:15:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '12:10:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines CDG 09:35→11:25 (1h50 direct) / retour 17:25→19:25 (2h00 direct) +80€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:35:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '19:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 80.00,
        'outbound_duration' => '1h50',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 07:20→09:15 (1h55 direct) / retour 12:20→14:20 (2h00 direct) +0€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:20:00',
        'arrival_time' => '09:15:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '14:20:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 07:20→09:15 (1h55 direct) / retour 18:00→20:00 (2h00 direct) +0€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:20:00',
        'arrival_time' => '09:15:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '20:00:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 07:20→09:15 (1h55 direct) / retour 19:40→21:40 (2h00 direct) +0€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:20:00',
        'arrival_time' => '09:15:00',
        'return_departure_time' => '19:40:00',
        'return_arrival_time' => '21:40:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 09:30→11:25 (1h55 direct) / retour 10:10→12:10 (2h00 direct) +0€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:30:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '12:10:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 09:30→11:25 (1h55 direct) / retour 12:20→14:20 (2h00 direct) +0€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:30:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '14:20:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 09:30→11:25 (1h55 direct) / retour 18:00→20:00 (2h00 direct) +0€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:30:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '20:00:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 09:30→11:25 (1h55 direct) / retour 19:40→21:40 (2h00 direct) +0€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:30:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '19:40:00',
        'return_arrival_time' => '21:40:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Lufthansa CDG 06:25→11:55 (5h30•1esc) / retour 12:40→17:55 (5h15•1esc) +20€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:25:00',
        'arrival_time' => '11:55:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:55:00',
        'airline' => 'Lufthansa',
        'price' => 20.00,
        'outbound_duration' => '5h30',
        'outbound_stops' => 1,
        'return_duration' => '5h15',
        'return_stops' => 1,
    ],
    // Air France CDG 15:10→17:05 (1h55 direct) / retour 10:10→12:10 (2h00 direct) +35€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:10:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '12:10:00',
        'airline' => 'Air France',
        'price' => 35.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 15:10→17:05 (1h55 direct) / retour 12:20→14:20 (2h00 direct) +35€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:10:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '14:20:00',
        'airline' => 'Air France',
        'price' => 35.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 15:10→17:05 (1h55 direct) / retour 18:00→20:00 (2h00 direct) +35€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:10:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '20:00:00',
        'airline' => 'Air France',
        'price' => 35.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 15:10→17:05 (1h55 direct) / retour 19:40→21:40 (2h00 direct) +35€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '15:10:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '19:40:00',
        'return_arrival_time' => '21:40:00',
        'airline' => 'Air France',
        'price' => 35.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 16:50→18:45 (1h55 direct) / retour 10:10→12:10 (2h00 direct) +35€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '16:50:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '12:10:00',
        'airline' => 'Air France',
        'price' => 35.00,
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
    echo "OK Paris départ 3: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_airport, departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport IN ('CDG', 'ORY') ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s %s : +%.0f€\n", $r['departure_airport'], $r['departure_time'], $r['price']);
}
