<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;
$departureDate = '2026-02-13';
$returnDate = '2026-02-16';

$flights = [
    // EasyJet CDG 07:00→09:00 (2h00 direct) / retour 09:30→11:35 (2h05 direct) +0€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:00:00',
        'arrival_time' => '09:00:00',
        'return_departure_time' => '09:30:00',
        'return_arrival_time' => '11:35:00',
        'airline' => 'EasyJet',
        'price' => 0.00,
        'outbound_duration' => '2h00',
        'outbound_stops' => 0,
        'return_duration' => '2h05',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines CDG 11:05→13:00 (1h55 direct) / retour 11:25→13:25 (2h00 direct) +300€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '11:05:00',
        'arrival_time' => '13:00:00',
        'return_departure_time' => '11:25:00',
        'return_arrival_time' => '13:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 300.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Transavia ORY 07:45→09:55 (2h10 direct) / retour 19:15→21:25 (2h10 direct) +40€
    [
        'departure_airport' => 'ORY',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:45:00',
        'arrival_time' => '09:55:00',
        'return_departure_time' => '19:15:00',
        'return_arrival_time' => '21:25:00',
        'airline' => 'Transavia',
        'price' => 40.00,
        'outbound_duration' => '2h10',
        'outbound_stops' => 0,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // Transavia ORY 16:40→18:50 (2h10 direct) / retour 19:15→21:25 (2h10 direct) +55€
    [
        'departure_airport' => 'ORY',
        'arrival_airport' => 'CPH',
        'departure_time' => '16:40:00',
        'arrival_time' => '18:50:00',
        'return_departure_time' => '19:15:00',
        'return_arrival_time' => '21:25:00',
        'airline' => 'Transavia',
        'price' => 55.00,
        'outbound_duration' => '2h10',
        'outbound_stops' => 0,
        'return_duration' => '2h10',
        'return_stops' => 0,
    ],
    // EasyJet CDG 17:35→19:30 (1h55 direct) / retour 09:30→11:35 (2h05 direct) +65€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '17:35:00',
        'arrival_time' => '19:30:00',
        'return_departure_time' => '09:30:00',
        'return_arrival_time' => '11:35:00',
        'airline' => 'EasyJet',
        'price' => 65.00,
        'outbound_duration' => '1h55',
        'outbound_stops' => 0,
        'return_duration' => '2h05',
        'return_stops' => 0,
    ],
    // Air France CDG 07:20→09:20 (2h00 direct) / retour 10:15→12:15 (2h00 direct) +185€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:20:00',
        'arrival_time' => '09:20:00',
        'return_departure_time' => '10:15:00',
        'return_arrival_time' => '12:15:00',
        'airline' => 'Air France',
        'price' => 185.00,
        'outbound_duration' => '2h00',
        'outbound_stops' => 0,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Air France CDG 07:20→09:20 (2h00 direct) / retour 17:55→20:00 (2h05 direct) +185€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '07:20:00',
        'arrival_time' => '09:20:00',
        'return_departure_time' => '17:55:00',
        'return_arrival_time' => '20:00:00',
        'airline' => 'Air France',
        'price' => 185.00,
        'outbound_duration' => '2h00',
        'outbound_stops' => 0,
        'return_duration' => '2h05',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines CDG 12:20→17:15 (4h55•1esc) / retour 11:25→13:25 (2h00 direct) +190€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:20:00',
        'arrival_time' => '17:15:00',
        'return_departure_time' => '11:25:00',
        'return_arrival_time' => '13:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 190.00,
        'outbound_duration' => '4h55',
        'outbound_stops' => 1,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines CDG 12:20→17:15 (4h55•1esc) / retour 17:25→19:25 (2h00 direct) +190€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:20:00',
        'arrival_time' => '17:15:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '19:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 190.00,
        'outbound_duration' => '4h55',
        'outbound_stops' => 1,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines CDG 12:25→17:15 (4h50•1esc) / retour 11:25→13:25 (2h00 direct) +195€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:25:00',
        'arrival_time' => '17:15:00',
        'return_departure_time' => '11:25:00',
        'return_arrival_time' => '13:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 195.00,
        'outbound_duration' => '4h50',
        'outbound_stops' => 1,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines CDG 12:25→17:15 (4h50•1esc) / retour 17:25→19:25 (2h00 direct) +195€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:25:00',
        'arrival_time' => '17:15:00',
        'return_departure_time' => '17:25:00',
        'return_arrival_time' => '19:25:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 195.00,
        'outbound_duration' => '4h50',
        'outbound_stops' => 1,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines CDG 12:20→17:15 (4h55•1esc) / retour 08:20→10:20 (2h00 direct) +210€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:20:00',
        'arrival_time' => '17:15:00',
        'return_departure_time' => '08:20:00',
        'return_arrival_time' => '10:20:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 210.00,
        'outbound_duration' => '4h55',
        'outbound_stops' => 1,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines CDG 12:25→17:15 (4h50•1esc) / retour 08:20→10:20 (2h00 direct) +210€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:25:00',
        'arrival_time' => '17:15:00',
        'return_departure_time' => '08:20:00',
        'return_arrival_time' => '10:20:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 210.00,
        'outbound_duration' => '4h50',
        'outbound_stops' => 1,
        'return_duration' => '2h00',
        'return_stops' => 0,
    ],
    // Scandinavian Airlines CDG 12:20→17:15 (4h55•1esc) / retour 14:00→19:35 (5h35•1esc) +215€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:20:00',
        'arrival_time' => '17:15:00',
        'return_departure_time' => '14:00:00',
        'return_arrival_time' => '19:35:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 215.00,
        'outbound_duration' => '4h55',
        'outbound_stops' => 1,
        'return_duration' => '5h35',
        'return_stops' => 1,
    ],
    // Scandinavian Airlines CDG 12:25→17:15 (4h50•1esc) / retour 14:00→19:35 (5h35•1esc) +215€
    [
        'departure_airport' => 'CDG',
        'arrival_airport' => 'CPH',
        'departure_time' => '12:25:00',
        'arrival_time' => '17:15:00',
        'return_departure_time' => '14:00:00',
        'return_arrival_time' => '19:35:00',
        'airline' => 'Scandinavian Airlines',
        'price' => 215.00,
        'outbound_duration' => '4h50',
        'outbound_stops' => 1,
        'return_duration' => '5h35',
        'return_stops' => 1,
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
    echo "OK Paris départ 1: " . count($flights) . " vols\n";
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
