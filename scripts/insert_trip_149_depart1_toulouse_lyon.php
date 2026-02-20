<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-02-13';
$returnDate = '2026-02-16';

$flights = [
    // Toulouse - Air France TLS 11:30→17:00 (5h30•1esc) / retour 10:15→16:45 (6h30•1esc) +0€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:30:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '10:15:00',
        'return_arrival_time' => '16:45:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '5h30',
        'outbound_stops' => 1,
        'return_duration' => '6h30',
        'return_stops' => 1,
    ],
    // Toulouse - Lufthansa TLS 13:20→18:20 (5h00•1esc) / retour 13:10→18:00 (4h50•1esc) +75€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:20:00',
        'arrival_time' => '18:20:00',
        'return_departure_time' => '13:10:00',
        'return_arrival_time' => '18:00:00',
        'airline' => 'Lufthansa',
        'price' => 75.00,
        'outbound_duration' => '5h00',
        'outbound_stops' => 1,
        'return_duration' => '4h50',
        'return_stops' => 1,
    ],
    // Toulouse - Air France TLS 10:45→17:00 (6h15•1esc) / retour 10:15→16:45 (6h30•1esc) +0€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:45:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '10:15:00',
        'return_arrival_time' => '16:45:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '6h15',
        'outbound_stops' => 1,
        'return_duration' => '6h30',
        'return_stops' => 1,
    ],
    // Toulouse - Air France TLS 11:30→17:00 (5h30•1esc) / retour 17:55→22:35 (4h40•1esc) +50€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:30:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '17:55:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 50.00,
        'outbound_duration' => '5h30',
        'outbound_stops' => 1,
        'return_duration' => '4h40',
        'return_stops' => 1,
    ],
    // Toulouse - Air France TLS 10:45→17:00 (6h15•1esc) / retour 17:55→22:35 (4h40•1esc) +50€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:45:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '17:55:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 50.00,
        'outbound_duration' => '6h15',
        'outbound_stops' => 1,
        'return_duration' => '4h40',
        'return_stops' => 1,
    ],
    // Toulouse - Scandinavian Airlines TLS 10:45→16:05 (5h20•1esc) / retour 08:20→13:10 (4h50•1esc) +60€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:45:00',
        'arrival_time' => '16:05:00',
        'return_departure_time' => '08:20:00',
        'return_arrival_time' => '13:10:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 60.00,
        'outbound_duration' => '5h20',
        'outbound_stops' => 1,
        'return_duration' => '4h50',
        'return_stops' => 1,
    ],
    // Toulouse - Scandinavian Airlines TLS 07:05→13:00 (5h55•1esc) / retour 08:20→13:10 (4h50•1esc) +60€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:05:00',
        'arrival_time' => '13:00:00',
        'return_departure_time' => '08:20:00',
        'return_arrival_time' => '13:10:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 60.00,
        'outbound_duration' => '5h55',
        'outbound_stops' => 1,
        'return_duration' => '4h50',
        'return_stops' => 1,
    ],
    // Toulouse - Scandinavian Airlines TLS 09:25→16:05 (6h40•1esc) / retour 08:20→13:10 (4h50•1esc) +60€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:25:00',
        'arrival_time' => '16:05:00',
        'return_departure_time' => '08:20:00',
        'return_arrival_time' => '13:10:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 60.00,
        'outbound_duration' => '6h40',
        'outbound_stops' => 1,
        'return_duration' => '4h50',
        'return_stops' => 1,
    ],
    // Toulouse - Scandinavian Airlines TLS 10:45→16:05 (5h20•1esc) / retour 11:25→16:45 (5h20•1esc) +60€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:45:00',
        'arrival_time' => '16:05:00',
        'return_departure_time' => '11:25:00',
        'return_arrival_time' => '16:45:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 60.00,
        'outbound_duration' => '5h20',
        'outbound_stops' => 1,
        'return_duration' => '5h20',
        'return_stops' => 1,
    ],
    // Toulouse - Scandinavian Airlines TLS 07:05→13:00 (5h55•1esc) / retour 11:25→16:45 (5h20•1esc) +60€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:05:00',
        'arrival_time' => '13:00:00',
        'return_departure_time' => '11:25:00',
        'return_arrival_time' => '16:45:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 60.00,
        'outbound_duration' => '5h55',
        'outbound_stops' => 1,
        'return_duration' => '5h20',
        'return_stops' => 1,
    ],
    // Toulouse - Scandinavian Airlines TLS 09:25→16:05 (6h40•1esc) / retour 11:25→16:45 (5h20•1esc) +60€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '09:25:00',
        'arrival_time' => '16:05:00',
        'return_departure_time' => '11:25:00',
        'return_arrival_time' => '16:45:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 60.00,
        'outbound_duration' => '6h40',
        'outbound_stops' => 1,
        'return_duration' => '5h20',
        'return_stops' => 1,
    ],
    // Toulouse - Scandinavian Airlines TLS 12:25→18:55 (6h30•1esc) / retour 08:20→13:10 (4h50•1esc) +95€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:25:00',
        'arrival_time' => '18:55:00',
        'return_departure_time' => '08:20:00',
        'return_arrival_time' => '13:10:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 95.00,
        'outbound_duration' => '6h30',
        'outbound_stops' => 1,
        'return_duration' => '4h50',
        'return_stops' => 1,
    ],
    // Toulouse - Scandinavian Airlines TLS 12:25→18:55 (6h30•1esc) / retour 11:25→16:45 (5h20•1esc) +95€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:25:00',
        'arrival_time' => '18:55:00',
        'return_departure_time' => '11:25:00',
        'return_arrival_time' => '16:45:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 95.00,
        'outbound_duration' => '6h30',
        'outbound_stops' => 1,
        'return_duration' => '5h20',
        'return_stops' => 1,
    ],
    // Toulouse - Air France TLS 11:30→17:00 (5h30•1esc) / retour 08:20→13:10 (4h50•1esc) +100€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:30:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '08:20:00',
        'return_arrival_time' => '13:10:00',
        'airline' => 'Air France',
        'price' => 100.00,
        'outbound_duration' => '5h30',
        'outbound_stops' => 1,
        'return_duration' => '4h50',
        'return_stops' => 1,
    ],
    // Toulouse - Air France TLS 11:30→17:00 (5h30•1esc) / retour 11:25→16:45 (5h20•1esc) +100€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:30:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '11:25:00',
        'return_arrival_time' => '16:45:00',
        'airline' => 'Air France',
        'price' => 100.00,
        'outbound_duration' => '5h30',
        'outbound_stops' => 1,
        'return_duration' => '5h20',
        'return_stops' => 1,
    ],
    // Lyon - Lufthansa LYS 13:05→17:35 (4h30•1esc) / retour 10:10→14:20 (4h10•1esc) +0€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:05:00',
        'arrival_time' => '17:35:00',
        'return_departure_time' => '10:10:00',
        'return_arrival_time' => '14:20:00',
        'airline' => 'Lufthansa',
        'price' => 0.00,
        'outbound_duration' => '4h30',
        'outbound_stops' => 1,
        'return_duration' => '4h10',
        'return_stops' => 1,
    ],
    // Lyon - Lufthansa LYS 13:05→17:35 (4h30•1esc) / retour 13:10→17:40 (4h30•1esc) +10€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:05:00',
        'arrival_time' => '17:35:00',
        'return_departure_time' => '13:10:00',
        'return_arrival_time' => '17:40:00',
        'airline' => 'Lufthansa',
        'price' => 10.00,
        'outbound_duration' => '4h30',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
    // Lyon - Air France LYS 12:00→17:00 (5h00•1esc) / retour 17:55→22:30 (4h35•1esc) +115€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:00:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '17:55:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Air France',
        'price' => 115.00,
        'outbound_duration' => '5h00',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
    // Lyon - Air France LYS 10:25→17:00 (6h35•1esc) / retour 17:55→22:30 (4h35•1esc) +115€
    [
        'departure_airport' => 'LYS',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:25:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '17:55:00',
        'return_arrival_time' => '22:30:00',
        'airline' => 'Air France',
        'price' => 115.00,
        'outbound_duration' => '6h35',
        'outbound_stops' => 1,
        'return_duration' => '4h35',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport IN ("TLS", "LYS")');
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
    echo "OK Toulouse/Lyon départ 1: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_airport, departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport IN ('TLS', 'LYS') ORDER BY departure_airport, price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s %s : +%.0f€\n", $r['departure_airport'], $r['departure_time'], $r['price']);
}
