<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-02-13';
$returnDate = '2026-02-16';

$flights = [
    // Nice - Scandinavian Airlines NCE 14:15→16:40 (2h25 direct) / retour 11:00→13:25 (2h25 direct) +0€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:15:00',
        'arrival_time' => '16:40:00',
        'return_departure_time' => '11:00:00',
        'return_arrival_time' => '13:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 0.00,
        'outbound_duration' => '2h25',
        'outbound_stops' => 0,
        'return_duration' => '2h25',
        'return_stops' => 0,
    ],
    // Nice - Swiss NCE 14:55→19:05 (4h10•1esc) / retour 09:50→14:00 (4h10•1esc) +25€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '14:55:00',
        'arrival_time' => '19:05:00',
        'return_departure_time' => '09:50:00',
        'return_arrival_time' => '14:00:00',
        'airline' => 'Swiss',
        'price' => 25.00,
        'outbound_duration' => '4h10',
        'outbound_stops' => 1,
        'return_duration' => '4h10',
        'return_stops' => 1,
    ],
    // Nice - Lufthansa NCE 13:20→17:35 (4h15•1esc) / retour 13:10→17:35 (4h25•1esc) +30€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:20:00',
        'arrival_time' => '17:35:00',
        'return_departure_time' => '13:10:00',
        'return_arrival_time' => '17:35:00',
        'airline' => 'Lufthansa',
        'price' => 30.00,
        'outbound_duration' => '4h15',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Nice - Lufthansa NCE 13:20→17:35 (4h15•1esc) / retour 18:20→23:00 (4h40•1esc) +30€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:20:00',
        'arrival_time' => '17:35:00',
        'return_departure_time' => '18:20:00',
        'return_arrival_time' => '23:00:00',
        'airline' => 'Lufthansa',
        'price' => 30.00,
        'outbound_duration' => '4h15',
        'outbound_stops' => 1,
        'return_duration' => '4h40',
        'return_stops' => 1,
    ],
    // Nice - Lufthansa NCE 06:45→12:25 (5h40•1esc) / retour 13:10→17:35 (4h25•1esc) +30€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:45:00',
        'arrival_time' => '12:25:00',
        'return_departure_time' => '13:10:00',
        'return_arrival_time' => '17:35:00',
        'airline' => 'Lufthansa',
        'price' => 30.00,
        'outbound_duration' => '5h40',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Nice - Lufthansa NCE 06:45→12:25 (5h40•1esc) / retour 18:20→23:00 (4h40•1esc) +30€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:45:00',
        'arrival_time' => '12:25:00',
        'return_departure_time' => '18:20:00',
        'return_arrival_time' => '23:00:00',
        'airline' => 'Lufthansa',
        'price' => 30.00,
        'outbound_duration' => '5h40',
        'outbound_stops' => 1,
        'return_duration' => '4h40',
        'return_stops' => 1,
    ],
    // Nice - Air France NCE 12:05→17:00 (4h55•1esc) / retour 17:55→22:35 (4h40•1esc) +35€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:05:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '17:55:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 35.00,
        'outbound_duration' => '4h55',
        'outbound_stops' => 1,
        'return_duration' => '4h40',
        'return_stops' => 1,
    ],
    // Nice - Lufthansa NCE 06:45→12:00 (5h15•1esc) / retour 13:10→17:35 (4h25•1esc) +40€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:45:00',
        'arrival_time' => '12:00:00',
        'return_departure_time' => '13:10:00',
        'return_arrival_time' => '17:35:00',
        'airline' => 'Lufthansa',
        'price' => 40.00,
        'outbound_duration' => '5h15',
        'outbound_stops' => 1,
        'return_duration' => '4h25',
        'return_stops' => 1,
    ],
    // Nice - Lufthansa NCE 06:45→12:00 (5h15•1esc) / retour 18:20→23:00 (4h40•1esc) +40€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:45:00',
        'arrival_time' => '12:00:00',
        'return_departure_time' => '18:20:00',
        'return_arrival_time' => '23:00:00',
        'airline' => 'Lufthansa',
        'price' => 40.00,
        'outbound_duration' => '5h15',
        'outbound_stops' => 1,
        'return_duration' => '4h40',
        'return_stops' => 1,
    ],
    // Nice - Lufthansa NCE 13:20→17:35 (4h15•1esc) / retour 18:50→23:00 (4h10•1esc) +45€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '13:20:00',
        'arrival_time' => '17:35:00',
        'return_departure_time' => '18:50:00',
        'return_arrival_time' => '23:00:00',
        'airline' => 'Lufthansa',
        'price' => 45.00,
        'outbound_duration' => '4h15',
        'outbound_stops' => 1,
        'return_duration' => '4h10',
        'return_stops' => 1,
    ],
    // Nice - Lufthansa NCE 06:45→12:25 (5h40•1esc) / retour 18:50→23:00 (4h10•1esc) +45€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:45:00',
        'arrival_time' => '12:25:00',
        'return_departure_time' => '18:50:00',
        'return_arrival_time' => '23:00:00',
        'airline' => 'Lufthansa',
        'price' => 45.00,
        'outbound_duration' => '5h40',
        'outbound_stops' => 1,
        'return_duration' => '4h10',
        'return_stops' => 1,
    ],
    // Nice - Lufthansa NCE 06:45→12:00 (5h15•1esc) / retour 18:50→23:00 (4h10•1esc) +55€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '06:45:00',
        'arrival_time' => '12:00:00',
        'return_departure_time' => '18:50:00',
        'return_arrival_time' => '23:00:00',
        'airline' => 'Lufthansa',
        'price' => 55.00,
        'outbound_duration' => '5h15',
        'outbound_stops' => 1,
        'return_duration' => '4h10',
        'return_stops' => 1,
    ],
    // Nice - Air France NCE 11:00→17:00 (6h00•1esc) / retour 17:55→22:35 (4h40•1esc) +60€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:00:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '17:55:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 60.00,
        'outbound_duration' => '6h00',
        'outbound_stops' => 1,
        'return_duration' => '4h40',
        'return_stops' => 1,
    ],
    // Nice - Air France NCE 12:05→17:00 (4h55•1esc) / retour 17:25→22:35 (5h10•1esc) +140€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:05:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '22:35:00',
        'airline' => 'Air France',
        'price' => 140.00,
        'outbound_duration' => '4h55',
        'outbound_stops' => 1,
        'return_duration' => '5h10',
        'return_stops' => 1,
    ],
    // Nice - Air France NCE 12:05→17:00 (4h55•1esc) / retour 11:25→17:20 (5h55•1esc) +140€
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:05:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '11:25:00',
        'return_arrival_time' => '17:20:00',
        'airline' => 'Air France',
        'price' => 140.00,
        'outbound_duration' => '4h55',
        'outbound_stops' => 1,
        'return_duration' => '5h55',
        'return_stops' => 1,
    ],
    // Bordeaux - Air France BOD 11:50→17:00 (5h10•1esc) / retour 10:15→14:45 (4h30•1esc) +0€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:50:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '10:15:00',
        'return_arrival_time' => '14:45:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '5h10',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
    // Bordeaux - Air France BOD 10:10→17:00 (6h50•1esc) / retour 10:15→14:45 (4h30•1esc) +0€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:10:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '10:15:00',
        'return_arrival_time' => '14:45:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '6h50',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
    // Bordeaux - Air France BOD 11:50→17:00 (5h10•1esc) / retour 17:55→22:50 (4h55•1esc) +15€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:50:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '17:55:00',
        'return_arrival_time' => '22:50:00',
        'airline' => 'Air France',
        'price' => 15.00,
        'outbound_duration' => '5h10',
        'outbound_stops' => 1,
        'return_duration' => '4h55',
        'return_stops' => 1,
    ],
    // Bordeaux - Air France BOD 10:10→17:00 (6h50•1esc) / retour 17:55→22:50 (4h55•1esc) +15€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:10:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '17:55:00',
        'return_arrival_time' => '22:50:00',
        'airline' => 'Air France',
        'price' => 15.00,
        'outbound_duration' => '6h50',
        'outbound_stops' => 1,
        'return_duration' => '4h55',
        'return_stops' => 1,
    ],
    // Bordeaux - Air France BOD 10:55→17:00 (6h05•1esc) / retour 10:15→14:45 (4h30•1esc) +80€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:55:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '10:15:00',
        'return_arrival_time' => '14:45:00',
        'airline' => 'Air France',
        'price' => 80.00,
        'outbound_duration' => '6h05',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
    // Bordeaux - Air France BOD 10:55→17:00 (6h05•1esc) / retour 17:55→22:50 (4h55•1esc) +95€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:55:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '17:55:00',
        'return_arrival_time' => '22:50:00',
        'airline' => 'Air France',
        'price' => 95.00,
        'outbound_duration' => '6h05',
        'outbound_stops' => 1,
        'return_duration' => '4h55',
        'return_stops' => 1,
    ],
    // Bordeaux - Air France BOD 10:10→16:05 (5h55•1esc) / retour 10:15→14:45 (4h30•1esc) +190€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:10:00',
        'arrival_time' => '16:05:00',
        'return_departure_time' => '10:15:00',
        'return_arrival_time' => '14:45:00',
        'airline' => 'Air France',
        'price' => 190.00,
        'outbound_duration' => '5h55',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
    // Bordeaux - Air France BOD 10:10→16:05 (5h55•1esc) / retour 17:55→22:50 (4h55•1esc) +205€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:10:00',
        'arrival_time' => '16:05:00',
        'return_departure_time' => '17:55:00',
        'return_arrival_time' => '22:50:00',
        'airline' => 'Air France',
        'price' => 205.00,
        'outbound_duration' => '5h55',
        'outbound_stops' => 1,
        'return_duration' => '4h55',
        'return_stops' => 1,
    ],
    // Bordeaux - Air France BOD 11:50→17:00 (5h10•1esc) / retour 17:25→22:50 (5h25•1esc) +225€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:50:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '22:50:00',
        'airline' => 'Air France',
        'price' => 225.00,
        'outbound_duration' => '5h10',
        'outbound_stops' => 1,
        'return_duration' => '5h25',
        'return_stops' => 1,
    ],
    // Bordeaux - Air France BOD 11:50→17:00 (5h10•1esc) / retour 11:25→17:40 (6h15•1esc) +225€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:50:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '11:25:00',
        'return_arrival_time' => '17:40:00',
        'airline' => 'Air France',
        'price' => 225.00,
        'outbound_duration' => '5h10',
        'outbound_stops' => 1,
        'return_duration' => '6h15',
        'return_stops' => 1,
    ],
    // Bordeaux - Air France BOD 11:50→17:00 (5h10•1esc) / retour 08:20→14:45 (6h25•1esc) +225€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:50:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '08:20:00',
        'return_arrival_time' => '14:45:00',
        'airline' => 'Air France',
        'price' => 225.00,
        'outbound_duration' => '5h10',
        'outbound_stops' => 1,
        'return_duration' => '6h25',
        'return_stops' => 1,
    ],
    // Bordeaux - Air France BOD 10:10→17:00 (6h50•1esc) / retour 17:25→22:50 (5h25•1esc) +225€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:10:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '22:50:00',
        'airline' => 'Air France',
        'price' => 225.00,
        'outbound_duration' => '6h50',
        'outbound_stops' => 1,
        'return_duration' => '5h25',
        'return_stops' => 1,
    ],
    // Bordeaux - Air France BOD 10:10→17:00 (6h50•1esc) / retour 11:25→17:40 (6h15•1esc) +225€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:10:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '11:25:00',
        'return_arrival_time' => '17:40:00',
        'airline' => 'Air France',
        'price' => 225.00,
        'outbound_duration' => '6h50',
        'outbound_stops' => 1,
        'return_duration' => '6h15',
        'return_stops' => 1,
    ],
    // Bordeaux - Air France BOD 10:10→17:00 (6h50•1esc) / retour 08:20→14:45 (6h25•1esc) +225€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:10:00',
        'arrival_time' => '17:00:00',
        'return_departure_time' => '08:20:00',
        'return_arrival_time' => '14:45:00',
        'airline' => 'Air France',
        'price' => 225.00,
        'outbound_duration' => '6h50',
        'outbound_stops' => 1,
        'return_duration' => '6h25',
        'return_stops' => 1,
    ],
    // Bordeaux - Air France BOD 10:55→16:05 (5h10•1esc) / retour 10:15→14:45 (4h30•1esc) +310€
    [
        'departure_airport' => 'BOD',
        'arrival_airport' => 'CPH',
        'departure_time' => '10:55:00',
        'arrival_time' => '16:05:00',
        'return_departure_time' => '10:15:00',
        'return_arrival_time' => '14:45:00',
        'airline' => 'Air France',
        'price' => 310.00,
        'outbound_duration' => '5h10',
        'outbound_stops' => 1,
        'return_duration' => '4h30',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport IN ("NCE", "BOD")');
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
    echo "OK Nice/Bordeaux départ 1: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT departure_airport, departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport IN ('NCE', 'BOD') ORDER BY departure_airport, price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo sprintf("- %s %s : +%.0f€\n", $r['departure_airport'], $r['departure_time'], $r['price']);
}
