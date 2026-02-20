<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-03-13';
$returnDate = '2026-03-16';

$flights = [
    // EasyJet GVA 17:45→19:55 (2h10 direct) / retour 10:00→12:10 (2h10 direct) +0€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '17:45:00',
        'arrival_time' => '19:55:00',
        'return_departure_time' => '10:00:00',
        'return_arrival_time' => '12:10:00',
        'airline' => 'EasyJet',
        'price' => 0.00,
        'outbound_duration' => '2h10',
        'outbound_stops' => 0,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines GVA 11:00→13:05 (2h05 direct) / retour 08:10→10:15 (2h05 direct) +195€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:00:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '08:10:00',
        'return_arrival_time' => '10:15:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 195.00,
        'outbound_duration' => '2h05',
        'outbound_stops' => 0,
        'return_duration' => '2h05',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines GVA 12:10→14:55 (2h45) / 16:00→17:15 (1h15) / retour 17:25→19:25 (2h00 direct) +230€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:10:00',
        'arrival_time' => '17:15:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '19:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 230.00,
        'outbound_duration' => '5h05',
        'outbound_stops' => 1,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines GVA 12:10→14:55 (2h45) / 16:00→17:15 (1h15) / retour 08:10→10:15 (2h05 direct) +230€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:10:00',
        'arrival_time' => '17:15:00',
        'return_departure_time' => '08:10:00',
        'return_arrival_time' => '10:15:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 230.00,
        'outbound_duration' => '5h05',
        'outbound_stops' => 1,
        'return_duration' => '2h05',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines GVA 12:10→14:55 (2h45) / 17:00→18:15 (1h15) / retour 17:25→19:25 (2h00 direct) +230€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:10:00',
        'arrival_time' => '18:15:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '19:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 230.00,
        'outbound_duration' => '6h05',
        'outbound_stops' => 1,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines GVA 12:10→14:55 (2h45) / 17:00→18:15 (1h15) / retour 08:10→10:15 (2h05 direct) +230€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:10:00',
        'arrival_time' => '18:15:00',
        'return_departure_time' => '08:10:00',
        'return_arrival_time' => '10:15:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 230.00,
        'outbound_duration' => '6h05',
        'outbound_stops' => 1,
        'return_duration' => '2h05',
        'return_stops' => 0,
    ],
    // Swiss GVA 13:00→15:20 (2h20 direct) / retour 09:50→11:45 (1h55) / 12:55→13:45 (0h50) +260€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:00:00',
        'arrival_time' => '15:20:00',
        'return_departure_time' => '09:50:00',
        'return_arrival_time' => '13:45:00',
        'airline' => 'Swiss',
        'price' => 260.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '3h55',
        'return_stops' => 1,
    ],
    // Swiss GVA 13:00→15:20 (2h20 direct) / retour 14:55→16:40 (1h45) / 18:00→18:50 (0h50) +260€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:00:00',
        'arrival_time' => '15:20:00',
        'return_departure_time' => '14:55:00',
        'return_arrival_time' => '18:50:00',
        'airline' => 'Swiss',
        'price' => 260.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '3h55',
        'return_stops' => 1,
    ],
    // Swiss GVA 10:05→11:00 (0h55) / 12:10→14:00 (1h50) / retour 09:50→11:45 (1h55) / 12:55→13:45 (0h50) +285€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:05:00',
        'arrival_time' => '14:00:00',
        'return_departure_time' => '09:50:00',
        'return_arrival_time' => '13:45:00',
        'airline' => 'Swiss',
        'price' => 285.00,
        'outbound_duration' => '3h55',
        'outbound_stops' => 1,
        'return_duration' => '3h55',
        'return_stops' => 1,
    ],
    // Swiss GVA 14:50→15:45 (0h55) / 17:15→19:05 (1h50) / retour 09:50→11:45 (1h55) / 12:55→13:45 (0h50) +285€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:50:00',
        'arrival_time' => '19:05:00',
        'return_departure_time' => '09:50:00',
        'return_arrival_time' => '13:45:00',
        'airline' => 'Swiss',
        'price' => 285.00,
        'outbound_duration' => '4h15',
        'outbound_stops' => 1,
        'return_duration' => '3h55',
        'return_stops' => 1,
    ],
    // Swiss GVA 10:05→11:00 (0h55) / 12:10→14:00 (1h50) / retour 14:55→16:40 (1h45) / 18:00→18:50 (0h50) +285€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:05:00',
        'arrival_time' => '14:00:00',
        'return_departure_time' => '14:55:00',
        'return_arrival_time' => '18:50:00',
        'airline' => 'Swiss',
        'price' => 285.00,
        'outbound_duration' => '3h55',
        'outbound_stops' => 1,
        'return_duration' => '3h55',
        'return_stops' => 1,
    ],
    // Swiss GVA 14:50→15:45 (0h55) / 17:15→19:05 (1h50) / retour 14:55→16:40 (1h45) / 18:00→18:50 (0h50) +285€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:50:00',
        'arrival_time' => '19:05:00',
        'return_departure_time' => '14:55:00',
        'return_arrival_time' => '18:50:00',
        'airline' => 'Swiss',
        'price' => 285.00,
        'outbound_duration' => '4h15',
        'outbound_stops' => 1,
        'return_duration' => '3h55',
        'return_stops' => 1,
    ],
    // Lufthansa GVA 09:10→10:25 (1h15) / 12:20→13:45 (1h25) / retour 12:30→14:00 (1h30) / 16:25→17:40 (1h15) +295€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:10:00',
        'arrival_time' => '13:45:00',
        'return_departure_time' => '12:30:00',
        'return_arrival_time' => '17:40:00',
        'airline' => 'Lufthansa',
        'price' => 295.00,
        'outbound_duration' => '4h35',
        'outbound_stops' => 1,
        'return_duration' => '5h10',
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
    echo "OK Genève départ 2: " . count($flights) . " vols\n";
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
