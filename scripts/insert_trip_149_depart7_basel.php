<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-08-07';
$returnDate = '2026-08-10';

$flights = [
    // EasyJet BSL 10:55→12:45 (1h50 direct) / retour 08:50→10:40 (1h50 direct) +0€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:55:00',
        'arrival_time' => '12:45:00',
        'return_departure_time' => '08:50:00',
        'return_arrival_time' => '10:40:00',
        'airline' => 'EasyJet',
        'price' => 0.00,
        'outbound_duration' => '1h50',
        'outbound_stops' => 0,
        'return_duration' => '1h50',
        'return_stops' => 0,
    ],
    // EasyJet BSL 17:55→19:45 (1h50 direct) / retour 08:50→10:40 (1h50 direct) +0€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '17:55:00',
        'arrival_time' => '19:45:00',
        'return_departure_time' => '08:50:00',
        'return_arrival_time' => '10:40:00',
        'airline' => 'EasyJet',
        'price' => 0.00,
        'outbound_duration' => '1h50',
        'outbound_stops' => 0,
        'return_duration' => '1h50',
        'return_stops' => 0,
    ],
    // Lufthansa BSL 14:30→18:25 (3h55•1esc) / retour 12:40→18:10 (5h30•1esc) +165€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:30:00',
        'arrival_time' => '18:25:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '18:10:00',
        'airline' => 'Lufthansa',
        'price' => 165.00,
        'outbound_duration' => '3h55',
        'outbound_stops' => 1,
        'return_duration' => '5h30',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 14:30→18:25 (3h55•1esc) / retour 18:45→23:15 (4h30•1esc) +185€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:30:00',
        'arrival_time' => '18:25:00',
        'return_departure_time' => '18:45:00',
        'return_arrival_time' => '23:15:00',
        'airline' => 'Lufthansa',
        'price' => 185.00,
        'outbound_duration' => '3h55',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
    // Lufthansa BSL 14:30→18:25 (3h55•1esc) / retour 08:40→12:25 (3h45•1esc) +200€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:30:00',
        'arrival_time' => '18:25:00',
        'return_departure_time' => '08:40:00',
        'return_arrival_time' => '12:25:00',
        'airline' => 'Lufthansa',
        'price' => 200.00,
        'outbound_duration' => '3h55',
        'outbound_stops' => 1,
        'return_duration' => '3h45',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BSL 14:20→19:00 (4h40•1esc) / retour 12:40→17:55 (5h15•1esc) +255€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:20:00',
        'arrival_time' => '19:00:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:55:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 255.00,
        'outbound_duration' => '4h40',
        'outbound_stops' => 1,
        'return_duration' => '5h15',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BSL 14:20→19:00 (4h40•1esc) / retour 08:25→13:45 (5h20•1esc) +350€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:20:00',
        'arrival_time' => '19:00:00',
        'return_departure_time' => '08:25:00',
        'return_arrival_time' => '13:45:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 350.00,
        'outbound_duration' => '4h40',
        'outbound_stops' => 1,
        'return_duration' => '5h20',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BSL 06:20→10:40 (4h20•1esc) / retour 12:40→17:55 (5h15•1esc) +375€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:20:00',
        'arrival_time' => '10:40:00',
        'return_departure_time' => '12:40:00',
        'return_arrival_time' => '17:55:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 375.00,
        'outbound_duration' => '4h20',
        'outbound_stops' => 1,
        'return_duration' => '5h15',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BSL 14:20→19:00 (4h40•1esc) / retour 09:25→13:50 (4h25•1esc) +390€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:20:00',
        'arrival_time' => '19:00:00',
        'return_departure_time' => '09:25:00',
        'return_arrival_time' => '13:50:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 390.00,
        'outbound_duration' => '4h40',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BSL 14:20→19:00 (4h40•1esc) / retour 16:30→21:50 (5h20•1esc) +390€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:20:00',
        'arrival_time' => '19:00:00',
        'return_departure_time' => '16:30:00',
        'return_arrival_time' => '21:50:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 390.00,
        'outbound_duration' => '4h40',
        'outbound_stops' => 1,
        'return_duration' => '5h20',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BSL 06:20→10:40 (4h20•1esc) / retour 08:25→13:45 (5h20•1esc) +450€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:20:00',
        'arrival_time' => '10:40:00',
        'return_departure_time' => '08:25:00',
        'return_arrival_time' => '13:45:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 450.00,
        'outbound_duration' => '4h20',
        'outbound_stops' => 1,
        'return_duration' => '5h20',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BSL 06:20→10:40 (4h20•1esc) / retour 09:25→13:50 (4h25•1esc) +490€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:20:00',
        'arrival_time' => '10:40:00',
        'return_departure_time' => '09:25:00',
        'return_arrival_time' => '13:50:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 490.00,
        'outbound_duration' => '4h20',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines BSL 06:20→10:40 (4h20•1esc) / retour 16:30→21:50 (5h20•1esc) +490€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:20:00',
        'arrival_time' => '10:40:00',
        'return_departure_time' => '16:30:00',
        'return_arrival_time' => '21:50:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 490.00,
        'outbound_duration' => '4h20',
        'outbound_stops' => 1,
        'return_duration' => '5h20',
        'return_stops' => 1,
    ],
    // Air France BSL 14:10→18:45 (4h35•1esc) / retour 08:25→13:45 (5h20•1esc) +550€
    [
        'departure_airport' => 'BSL',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:10:00',
        'arrival_time' => '18:45:00',
        'return_departure_time' => '08:25:00',
        'return_arrival_time' => '13:45:00',
        'airline' => 'Air France',
        'price' => 550.00,
        'outbound_duration' => '4h35',
        'outbound_stops' => 1,
        'return_duration' => '5h20',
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
    echo "OK Bâle-Mulhouse départ 7: " . count($flights) . " vols\n";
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
