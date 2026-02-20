<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$departureDate = '2026-07-04';
$returnDate = '2026-07-11';

$flights = [
    // Vol 1: GVA 07:15 → 13:55, 6h40 • 1 escale / retour 09:45 → 13:50, 4h05 • 1 escale, +0€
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
    // Vol 2: GVA 07:15 → 13:55, 6h40 • 1 escale / retour 14:40 → 18:55, 4h15 • 1 escale, +120€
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
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = ?');
    $stmt->execute([$tripId, $departureDate, $returnDate, 'GVA']);
    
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
    echo "OK Genève: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare("SELECT return_departure_time, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = 'GVA' ORDER BY price");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    echo "- retour " . $r['return_departure_time'] . " : +" . $r['price'] . "€\n";
}
