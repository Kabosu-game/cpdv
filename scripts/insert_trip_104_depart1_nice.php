<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$departureDate = '2026-07-04';
$returnDate = '2026-07-11';

// Prix total Nice = 1940 €, base = 1645 €, donc supplément min = 295 €
// +0 € = 295 €, +5 € = 300 €

$flights = [
    // Vol 1: NCE 13:20 → 17:40, 4h20 • 1 escale / retour 18:30 → 23:30, 5h00 • 1 escale, +0€ (=295€)
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'TIA',
        'departure_time' => '13:20:00',
        'arrival_time' => '17:40:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:30:00',
        'airline' => 'Lufthansa',
        'price' => 295.00,
        'outbound_duration' => '4h20',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
        'return_stops' => 1,
    ],
    // Vol 2: NCE 06:40 → 13:20, 6h40 • 1 escale / retour 18:30 → 23:30, 5h00 • 1 escale, +5€ (=300€)
    [
        'departure_airport' => 'NCE',
        'arrival_airport' => 'TIA',
        'departure_time' => '06:40:00',
        'arrival_time' => '13:20:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:30:00',
        'airline' => 'Lufthansa',
        'price' => 300.00,
        'outbound_duration' => '6h40',
        'outbound_stops' => 1,
        'return_duration' => '5h00',
        'return_stops' => 1,
    ],
];

$db->beginTransaction();
try {
    // Supprimer les vols existants pour NCE
    $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND departure_airport = ?');
    $stmt->execute([$tripId, $departureDate, $returnDate, 'NCE']);
    
    // Insérer les vols
    $stmt = $db->prepare(
        'INSERT INTO flights (trip_id, departure_airport, arrival_airport, departure_date, return_date, '
        . 'departure_time, arrival_time, return_departure_time, return_arrival_time, '
        . 'airline, flight_number, price, available_seats, is_active, '
        . 'outbound_duration, outbound_stops, return_duration, return_stops) '
        . 'VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    
    foreach ($flights as $f) {
        $stmt->execute([
            $tripId,
            $f['departure_airport'],
            $f['arrival_airport'],
            $departureDate,
            $returnDate,
            $f['departure_time'],
            $f['arrival_time'],
            $f['return_departure_time'],
            $f['return_arrival_time'],
            $f['airline'],
            null,
            $f['price'],
            20,
            1,
            $f['outbound_duration'],
            $f['outbound_stops'],
            $f['return_duration'],
            $f['return_stops'],
        ]);
    }
    
    $db->commit();
    echo "OK Nice inserted: " . count($flights) . " vols\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

// Vérification
$stmt = $db->prepare('SELECT departure_time, outbound_duration, outbound_stops, price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = ? ORDER BY price');
$stmt->execute([$tripId, $departureDate, 'NCE']);
echo "Vols Nice:\n";
foreach ($stmt->fetchAll() as $r) {
    $total = 1645 + floatval($r['price']);
    echo sprintf("- %s (%s, %d escale) → supplément %.0f€ → total %.0f€\n", $r['departure_time'], $r['outbound_duration'], $r['outbound_stops'], $r['price'], $total);
}
