<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$departureDate = '2026-07-11';
$returnDate = '2026-07-18';

$flights = [
    // Nice: Lufthansa NCE 13:20→17:40 (4h20•1esc) / retour 18:30→23:30 (5h00•1esc) +0€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'TIA',
        'departure_time' => '13:20:00',
        'arrival_time' => '17:40:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:30:00',
        'airline' => 'Lufthansa',
        'price' => 0.00,
        'outbound_duration' => '4h20',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
        'return_stops' => 1,
    ],
    // Nice: Lufthansa NCE 06:40→13:20 (6h40•1esc) / retour 18:30→23:30 (5h00•1esc) +10€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'TIA',
        'departure_time' => '06:40:00',
        'arrival_time' => '13:20:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:30:00',
        'airline' => 'Lufthansa',
        'price' => 10.00,
        'outbound_duration' => '6h40',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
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
    // Genève: Swiss GVA 07:15→13:55 (6h40•1esc) / retour 14:40→18:55 (4h15•1esc) +80€
    [
        'departure_airport' => 'GVA',
        'arrival_airport' => 'TIA',
        'departure_time' => '07:15:00',
        'arrival_time' => '13:55:00',
        'return_departure_time' => '14:40:00',
        'return_arrival_time' => '18:55:00',
        'airline' => 'Swiss',
        'price' => 80.00,
        'outbound_duration' => '6h40',
        'outbound_stops' => 1,
        'return_duration' => '4h15',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    // Supprimer les vols existents pour NCE, TLS, GVA
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport IN ("NCE", "TLS", "GVA")');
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
    echo "OK Nice/Toulouse/Genève départ 2: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_airport, departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport IN ('NCE', 'TLS', 'GVA') ORDER BY departure_airport, price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s %s : +%.0f€\n", $r['departure_airport'], $r['departure_time'], $r['price']);
}
