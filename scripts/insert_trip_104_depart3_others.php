<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$departureDate = '2026-08-01';
$returnDate = '2026-08-08';

$flights = [
    // Nice: Lufthansa NCE 06:40→13:20 (6h40•1esc) / retour 18:30→23:30 (5h00•1esc) +0€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'TIA',
        'departure_time' => '06:40:00',
        'arrival_time' => '13:20:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:30:00',
        'airline' => 'Lufthansa',
        'price' => 0.00,
        'outbound_duration' => '6h40',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
        'return_stops' => 1,
    ],
    // Nice: Lufthansa NCE 13:20→17:40 (4h20•1esc) / retour 18:30→23:30 (5h00•1esc) +100€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'TIA',
        'departure_time' => '13:20:00',
        'arrival_time' => '17:40:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:30:00',
        'airline' => 'Lufthansa',
        'price' => 100.00,
        'outbound_duration' => '4h20',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
        'return_stops' => 1,
    ],
    // Bruxelles: Lufthansa BRU 12:45→17:40 (4h55•1esc) / retour 18:30→22:55 (4h25•1esc) +0€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'TIA',
        'departure_time' => '12:45:00',
        'arrival_time' => '17:40:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '22:55:00',
        'airline' => 'Lufthansa',
        'price' => 0.00,
        'outbound_duration' => '4h55',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Bruxelles: Lufthansa BRU 08:30→13:20 (4h50•1esc) / retour 18:30→22:55 (4h25•1esc) +10€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'TIA',
        'departure_time' => '08:30:00',
        'arrival_time' => '13:20:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '22:55:00',
        'airline' => 'Lufthansa',
        'price' => 10.00,
        'outbound_duration' => '4h50',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Bruxelles: Lufthansa BRU 07:00→13:20 (6h20•1esc) / retour 18:30→22:55 (4h25•1esc) +10€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'TIA',
        'departure_time' => '07:00:00',
        'arrival_time' => '13:20:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '22:55:00',
        'airline' => 'Lufthansa',
        'price' => 10.00,
        'outbound_duration' => '6h20',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Bruxelles: Austrian BRU 06:50→11:20 (4h30•1esc) / retour 12:05→19:10 (7h05•1esc) +30€
    [
        'departure_airport' => 'BRU',
        'arrival_airport' => 'TIA',
        'departure_time' => '06:50:00',
        'arrival_time' => '11:20:00',
        'return_departure_time' => '12:05:00',
        'return_arrival_time' => '19:10:00',
        'airline' => 'Austrian',
        'price' => 30.00,
        'outbound_duration' => '4h30',
        'outbound_stops' => 1,
        'return_duration' => '7h05',
        'return_stops' => 1,
    ],
    // Toulouse: Lufthansa TLS 13:05→17:40 (4h35•1esc) / retour 18:30→23:15 (4h45•1esc) +0€
    [
        'departure_airport' => 'TLS',
        'arrival_airport' => 'TIA',
        'departure_time' => '13:05:00',
        'arrival_time' => '17:40:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:15:00',
        'airline' => 'Lufthansa',
        'price' => 0.00,
        'outbound_duration' => '4h35',
        'outbound_stops' => 1,
        'return_duration' => '4h45',
        'return_stops' => 1,
    ],
    // Genève: Swiss GVA 07:15→13:55 (6h40•1esc) / retour 09:45→13:50 (4h05•1esc) +0€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'TIA',
        'departure_time' => '07:15:00',
        'arrival_time' => '13:55:00',
        'return_departure_time' => '09:45:00',
        'return_arrival_time' => '13:50:00',
        'airline' => 'Swiss',
        'price' => 0.00,
        'outbound_duration' => '6h40',
        'outbound_stops' => 1,
        'return_duration' => '4h05',
        'return_stops' => 1,
    ],
    // Genève: Swiss GVA 07:15→13:55 (6h40•1esc) / retour 14:40→18:55 (4h15•1esc) +120€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'TIA',
        'departure_time' => '07:15:00',
        'arrival_time' => '13:55:00',
        'return_departure_time' => '14:40:00',
        'return_arrival_time' => '18:55:00',
        'airline' => 'Swiss',
        'price' => 120.00,
        'outbound_duration' => '6h40',
        'outbound_stops' => 1,
        'return_duration' => '4h15',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport IN ("NCE", "BRU", "TLS", "GVA")');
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
    echo "OK Nice/Bruxelles/Toulouse/Genève départ 3: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_airport, departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport IN ('NCE', 'BRU', 'TLS', 'GVA') ORDER BY departure_airport, price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s %s : +%.0f€\n", $r['departure_airport'], $r['departure_time'], $r['price']);
}
