<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-07-03';
$returnDate = '2026-07-06';

$flights = [
    // Air France BOD 06:00→11:25 (5h25•1esc) / retour 12:20→19:35 (7h15•1esc) +0€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '19:35:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BOD 07:00→11:25 (4h25•1esc) / retour 16:05→18:40 (2h35 direct) +290€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '16:05:00',
        'return_arrival_time' => '18:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 290.00,
        'outbound_duration' => '4h25',
        'outbound_stops' => 1,
        'return_duration' => '2h35',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BOD 06:30→11:50 (5h20•1esc) / retour 16:05→18:40 (2h35 direct) +10€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:30:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '16:05:00',
        'return_arrival_time' => '18:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 10.00,
        'outbound_duration' => '5h20',
        'outbound_stops' => 1,
        'return_duration' => '2h35',
        'return_stops' => 0,
    ],
    // Lufthansa BOD 10:45→16:25 (5h40•1esc) / retour 12:40→18:00 (5h20•1esc) +30€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:45:00',
        'arrival_time' => '16:25:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '18:00:00',
        'airline' => 'Lufthansa',
        'price' => 30.00,
        'outbound_duration' => '5h40',
        'outbound_stops' => 1,
        'return_duration' => '5h20',
        'return_stops' => 1,
    ],
    // Air France BOD 11:50→17:05 (5h15•1esc) / retour 12:20→19:35 (7h15•1esc) +35€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:50:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '19:35:00',
        'airline' => 'Air France',
        'price' => 35.00,
        'outbound_duration' => '5h15',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
        'return_stops' => 1,
    ],
    // Air France BOD 09:50→17:05 (7h15•1esc) / retour 12:20→19:35 (7h15•1esc) +35€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:50:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '19:35:00',
        'airline' => 'Air France',
        'price' => 35.00,
        'outbound_duration' => '7h15',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
        'return_stops' => 1,
    ],
    // Air France BOD 06:00→11:25 (5h25•1esc) / retour 12:20→18:10 (5h50•1esc) +50€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 50.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BOD 11:50→18:15 (6h25•1esc) / retour 16:05→18:40 (2h35 direct) +65€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:50:00',
        'arrival_time' => '18:15:00',
        'return_departure_time' => '16:05:00',
        'return_arrival_time' => '18:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 65.00,
        'outbound_duration' => '6h25',
        'outbound_stops' => 1,
        'return_duration' => '2h35',
        'return_stops' => 0,
    ],
    // Air France BOD 06:00→11:25 (5h25•1esc) / retour 12:20→19:35 (7h15•1esc) +90€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '11:25:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '19:35:00',
        'airline' => 'Air France',
        'price' => 90.00,
        'outbound_duration' => '5h25',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
        'return_stops' => 1,
    ],
    // Air France BOD 06:00→13:05 (7h05•1esc) / retour 12:20→19:35 (7h15•1esc) +90€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:00:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '19:35:00',
        'airline' => 'Air France',
        'price' => 90.00,
        'outbound_duration' => '7h05',
        'outbound_stops' => 1,
        'return_duration' => '7h15',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BOD 06:30→11:50 (5h20•1esc) / retour 18:15→22:40 (4h25•1esc) +95€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:30:00',
        'arrival_time' => '11:50:00',
        'return_departure_time' => '18:15:00',
        'return_arrival_time' => '22:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 95.00,
        'outbound_duration' => '5h20',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Air France BOD 11:50→17:05 (5h15•1esc) / retour 12:20→18:10 (5h50•1esc) +105€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:50:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 105.00,
        'outbound_duration' => '5h15',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Air France BOD 09:50→17:05 (7h15•1esc) / retour 12:20→18:10 (5h50•1esc) +105€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:50:00',
        'arrival_time' => '17:05:00',
        'return_departure_time' => '12:20:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Air France',
        'price' => 105.00,
        'outbound_duration' => '7h15',
        'outbound_stops' => 1,
        'return_duration' => '5h50',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BOD 07:00→13:05 (6h05•1esc) / retour 16:05→18:40 (2h35 direct) +110€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '13:05:00',
        'return_departure_time' => '16:05:00',
        'return_arrival_time' => '18:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 110.00,
        'outbound_duration' => '6h05',
        'outbound_stops' => 1,
        'return_duration' => '2h35',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines BOD 11:50→19:00 (7h10•1esc) / retour 16:05→18:40 (2h35 direct) +125€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:50:00',
        'arrival_time' => '19:00:00',
        'return_departure_time' => '16:05:00',
        'return_arrival_time' => '18:40:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 125.00,
        'outbound_duration' => '7h10',
        'outbound_stops' => 1,
        'return_duration' => '2h35',
        'return_stops' => 0,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = "BOD"');
    $stmt->execute([$tripId, $departureDate, $returnDate]);
    
    $stmt = $db->prepare(
        'INSERT INTO flights (trip_id, departure_airport, arrival_airport, departure_date, return_date, '
        . 'departure_time, arrival_time, return_departure_time, return_arrival_time, '
        . 'airline, flight_number, price, available_seats, is_active, '
        . 'outbound_duration, outbound_stops, return_duration, return_stops, flight_number) '
        . 'VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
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
    echo "OK Bordeaux départ 6: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'BOD' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s : +%.0f€\n", $r['departure_time'], $r['price']);
}
