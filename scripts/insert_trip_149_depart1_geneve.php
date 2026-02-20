<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-02-13';
$returnDate = '2026-02-16';

$flights = [
    // EasyJet GVA 08:00→10:05 (2h05 direct) / retour 10:00→12:10 (2h10 direct) +0€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '08:00:00',
        'arrival_time' => '10:05:00',
        'return_departure_time' => '10:00:00',
        'return_arrival_time' => '12:10:00',
        'airline' => 'EasyJet',
        'price' => 0.00,
        'outbound_duration' => '2h05',
        'outbound_stops' => 0,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines GVA 11:00→13:05 (2h05 direct) / retour 17:25→19:25 (2h00 direct) +280€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:00:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '19:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 280.00,
        'outbound_duration' => '2h05',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // EasyJet GVA 17:45→19:55 (2h10 direct) / retour 10:00→12:10 (2h10 direct) +150€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '17:45:00',
        'arrival_time' => '19:55:00',
        'return_departure_time' => '10:00:00',
        'return_arrival_time' => '12:10:00',
        'airline' => 'EasyJet',
        'price' => 150.00,
        'outbound_duration' => '2h10',
        'outbound_stops' => 0,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines GVA 12:10→17:15 (5h05•1esc) / retour 17:25→19:25 (2h00 direct) +155€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:10:00',
        'arrival_time' => '17:15:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '19:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 155.00,
        'outbound_duration' => '5h05',
        'outbound_stops' => 1,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines GVA 12:10→18:15 (6h05•1esc) / retour 17:25→19:25 (2h00 direct) +155€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:10:00',
        'arrival_time' => '18:15:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '19:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 155.00,
        'outbound_duration' => '6h05',
        'outbound_stops' => 1,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines GVA 12:10→17:15 (5h05•1esc) / retour 08:10→10:15 (2h05 direct) +155€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:10:00',
        'arrival_time' => '17:15:00',
        'return_departure_time' => '08:10:00',
        'return_arrival_time' => '10:15:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 155.00,
        'outbound_duration' => '5h05',
        'outbound_stops' => 1,
        'return_duration' => '2h05',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines GVA 12:10→18:15 (6h05•1esc) / retour 08:10→10:15 (2h05 direct) +155€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:10:00',
        'arrival_time' => '18:15:00',
        'return_departure_time' => '08:10:00',
        'return_arrival_time' => '10:15:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 155.00,
        'outbound_duration' => '6h05',
        'outbound_stops' => 1,
        'return_duration' => '2h05',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines GVA 11:00→13:05 (2h05 direct) / retour 08:10→10:15 (2h05 direct) +280€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:00:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '08:10:00',
        'return_arrival_time' => '10:15:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 280.00,
        'outbound_duration' => '2h05',
        'outbound_stops' => 0,
        'return_duration' => '2h05',
        'return_stops' => 0,
    ],
    // Swiss GVA 13:00→15:20 (2h20 direct) / retour 09:50→13:45 (3h55•1esc) +300€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:00:00',
        'arrival_time' => '15:20:00',
        'return_departure_time' => '09:50:00',
        'return_arrival_time' => '13:45:00',
        'airline' => 'Swiss',
        'price' => 300.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '3h55',
        'return_stops' => 1,
    ],
    // Swiss GVA 13:00→15:20 (2h20 direct) / retour 14:55→18:50 (3h55•1esc) +300€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:00:00',
        'arrival_time' => '15:20:00',
        'return_departure_time' => '14:55:00',
        'return_arrival_time' => '18:50:00',
        'airline' => 'Swiss',
        'price' => 300.00,
        'outbound_duration' => '2h20',
        'outbound_stops' => 0,
        'return_duration' => '3h55',
        'return_stops' => 1,
    ],
    // Air France GVA 12:05→17:00 (4h55•1esc) / retour 17:55→23:00 (5h05•1esc) +300€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:05:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '17:55:00',
        'return_arrival_time' => '23:00:00',
        'airline' => 'Air France',
        'price' => 300.00,
        'outbound_duration' => '4h55',
        'outbound_stops' => 1,
        'return_duration' => '5h05',
        'return_stops' => 1,
    ],
    // Air France GVA 12:05→17:00 (4h55•1esc) / retour 10:15→16:10 (5h55•1esc) +315€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:05:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '10:15:00',
        'return_arrival_time' => '16:10:00',
        'airline' => 'Air France',
        'price' => 315.00,
        'outbound_duration' => '4h55',
        'outbound_stops' => 1,
        'return_duration' => '5h55',
        'return_stops' => 1,
    ],
    // Swiss GVA 10:05→14:00 (3h55•1esc) / retour 09:50→13:45 (3h55•1esc) +320€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:05:00',
        'arrival_time' => '14:00:00',
        'return_departure_time' => '09:50:00',
        'return_arrival_time' => '13:45:00',
        'airline' => 'Swiss',
        'price' => 320.00,
        'outbound_duration' => '3h55',
        'outbound_stops' => 1,
        'return_duration' => '3h55',
        'return_stops' => 1,
    ],
    // Swiss GVA 10:05→14:00 (3h55•1esc) / retour 14:55→18:50 (3h55•1esc) +320€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:05:00',
        'arrival_time' => '14:00:00',
        'return_departure_time' => '14:55:00',
        'return_arrival_time' => '18:50:00',
        'airline' => 'Swiss',
        'price' => 320.00,
        'outbound_duration' => '3h55',
        'outbound_stops' => 1,
        'return_duration' => '3h55',
        'return_stops' => 1,
    ],
    // Lufthansa GVA 06:20→12:25 (6h05•1esc) / retour 12:30→17:40 (5h10•1esc) +320€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:20:00',
        'arrival_time' => '12:25:00',
        'return_departure_time' => '12:30:00',
        'return_arrival_time' => '17:40:00',
        'airline' => 'Lufthansa',
        'price' => 320.00,
        'outbound_duration' => '6h05',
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
    echo "OK Genève départ 1: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT airline, departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'GVA' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s %s : +%.0f€\n", $r['airline'], $r['departure_time'], $r['price']);
}
