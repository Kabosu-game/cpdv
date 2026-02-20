<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$departureDate = '2026-07-04';
$returnDate = '2026-07-11';

$flight = [
    'trip_id' => $tripId,
    'departure_airport' => 'TLS',
    'arrival_airport' => 'TIA',
    'departure_date' => $departureDate,
    'return_date' => $returnDate,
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
];

$db->beginTransaction();
try {
    // Supprimer les vols existants pour TLS
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = ?');
    $stmt->execute([$tripId, $departureDate, $returnDate, 'TLS']);
    
    // Insérer le vol
    $stmt = $db->prepare(
        'INSERT INTO flights (trip_id, departure_airport, arrival_airport, departure_date, return_date, '
        . 'departure_time, arrival_time, return_departure_time, return_arrival_time, '
        . 'airline, flight_number, price, available_seats, is_active, '
        . 'outbound_duration, outbound_stops, return_duration, return_stops) '
        . 'VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $flight['trip_id'],
        $flight['departure_airport'],
        $flight['arrival_airport'],
        $flight['departure_date'],
        $flight['return_date'],
        $flight['departure_time'],
        $flight['arrival_time'],
        $flight['return_departure_time'],
        $flight['return_arrival_time'],
        $flight['airline'],
        null,
        $flight['price'],
        20,
        1,
        $flight['outbound_duration'],
        $flight['outbound_stops'],
        $flight['return_duration'],
        $flight['return_stops'],
    ]);
    
    $db->commit();
    echo "OK Toulouse inserted.\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

// Vérification
$stmt = $db->prepare('SELECT id, departure_airport, departure_time, arrival_time, return_departure_time, return_arrival_time, airline, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = ?');
$stmt->execute([$tripId, $departureDate, 'TLS']);
$rows = $stmt->fetchAll();
echo "Vols Toulouse: " . count($rows) . "\n";
foreach ($rows as $r) {
    echo sprintf("- id=%d %s %s→%s / %s→%s %s +%.2f€\n", $r['id'], $r['departure_airport'], $r['departure_time'], $r['arrival_time'], $r['return_departure_time'], $r['return_arrival_time'], $r['airline'], $r['price']);
}
