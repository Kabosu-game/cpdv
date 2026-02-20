<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-03-13';
$returnDate = '2026-03-16';

$flights = [
    // EasyJet BSL 14:35→16:25 (1h50 direct) / retour 15:45→17:35 (1h50 direct) +0€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:35:00',
        'arrival_time' => '16:25:00',
        'return_departure_time' => '15:45:00',
        'return_arrival_time' => '17:35:00',
        'airline' => 'EasyJet',
        'price' => 0.00,
        'outbound_duration' => '1h50',
        'outbound_stops' => 0,
        'return_duration' => '1h50',
        'return_stops' => 0,
    ],
    // Lufthansa BSL 13:10→14:10 (1h00) / 16:00→17:35 (1h35) / retour 08:55→10:30 (1h35) / 11:35→12:30 (0h55) +130€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:10:00',
        'arrival_time' => '17:35:00',
        'return_departure_time' => '08:55:00',
        'return_arrival_time' => '12:30:00',
        'airline' => 'Lufthansa',
        'price' => 130.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '3h35',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 14:20→15:25 (1h05) / 16:55→18:20 (1h25) / retour 08:55→10:30 (1h35) / 11:35→12:30 (0h55) +140€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:20:00',
        'arrival_time' => '18:20:00',
        'return_departure_time' => '08:55:00',
        'return_arrival_time' => '12:30:00',
        'airline' => 'Lufthansa',
        'price' => 140.00,
        'outbound_duration' => '4h00',
        'outbound_stops' => 1,
        'return_duration' => '3h35',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 13:10→14:10 (1h00) / 16:00→17:35 (1h35) / retour 10:10→11:40 (1h30) / 12:50→13:45 (0h55) +140€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:10:00',
        'arrival_time' => '17:35:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '13:45:00',
        'airline' => 'Lufthansa',
        'price' => 140.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '3h35',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 13:10→14:10 (1h00) / 16:00→17:35 (1h35) / retour 14:20→15:50 (1h30) / 17:25→18:20 (0h55) +0€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:10:00',
        'arrival_time' => '17:35:00',
        'return_departure_time' => '14:20:00',
        'return_arrival_time' => '18:20:00',
        'airline' => 'Lufthansa',
        'price' => 0.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '4h00',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 06:45→07:50 (1h05) / 10:35→12:00 (1h25) / retour 08:55→10:30 (1h35) / 11:35→12:30 (0h55) +0€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:45:00',
        'arrival_time' => '12:00:00',
        'return_departure_time' => '08:55:00',
        'return_arrival_time' => '12:30:00',
        'airline' => 'Lufthansa',
        'price' => 0.00,
        'outbound_duration' => '5h15',
        'outbound_stops' => 1,
        'return_duration' => '3h35',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 14:20→15:25 (1h05) / 16:55→18:20 (1h25) / retour 10:10→11:40 (1h30) / 12:50→13:45 (0h55) +10€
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
    // Lufthansa BSL 14:20→15:25 (1h05) / 16:55→18:20 (1h25) / retour 14:20→15:50 (1h30) / 17:25→18:20 (0h55) +10€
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
    // Lufthansa BSL 06:45→07:50 (1h05) / 10:35→12:00 (1h25) / retour 10:10→11:40 (1h30) / 12:50→13:45 (0h55) +10€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:45:00',
        'arrival_time' => '12:00:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '13:45:00',
        'airline' => 'Lufthansa',
        'price' => 10.00,
        'outbound_duration' => '5h15',
        'outbound_stops' => 1,
        'return_duration' => '3h35',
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
    echo "OK Bâle-Mulhouse départ 2: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'BSL' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s : +%.0f€\n", $r['departure_time'], $r['price']);
}
