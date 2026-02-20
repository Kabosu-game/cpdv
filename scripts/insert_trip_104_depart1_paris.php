<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$departureDate = '2026-07-04';
$returnDate = '2026-07-11';

$db->beginTransaction();
try {
    $stmt = $db->prepare(
        'DELETE FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND arrival_airport = ? AND departure_airport IN ("ORY", "CDG")'
    );
    $stmt->execute([$tripId, $departureDate, $returnDate, 'TIA']);
    $db->commit();
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Delete failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

function flightExists(PDO $db, int $tripId, string $departureDate, string $returnDate, string $departureAirport, string $arrivalAirport, string $departureTime, string $returnDepartureTime, string $airline, float $price): bool {
    $stmt = $db->prepare(
        'SELECT 1 FROM flights '
        . 'WHERE trip_id = ? '
        . 'AND departure_date = ? '
        . 'AND return_date = ? '
        . 'AND departure_airport = ? '
        . 'AND arrival_airport = ? '
        . 'AND COALESCE(departure_time, "00:00:00") = ? '
        . 'AND COALESCE(return_departure_time, "00:00:00") = ? '
        . 'AND COALESCE(airline, "") = ? '
        . 'AND price = ? '
        . 'LIMIT 1'
    );
    $stmt->execute([$tripId, $departureDate, $returnDate, $departureAirport, $arrivalAirport, $departureTime, $returnDepartureTime, $airline, $price]);
    return (bool)$stmt->fetchColumn();
}

function insertFlight(PDO $db, array $f): void {
    if (flightExists(
        $db,
        $f['trip_id'],
        $f['departure_date'],
        $f['return_date'],
        $f['departure_airport'],
        $f['arrival_airport'],
        $f['departure_time'],
        $f['return_departure_time'],
        $f['airline'],
        $f['price']
    )) {
        return;
    }

    $stmt = $db->prepare(
        'INSERT INTO flights ('
        . 'trip_id, departure_airport, arrival_airport, departure_date, return_date, '
        . 'departure_time, arrival_time, return_departure_time, return_arrival_time, '
        . 'airline, flight_number, price, available_seats, is_active'
        . ') VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );

    $stmt->execute([
        $f['trip_id'],
        $f['departure_airport'],
        $f['arrival_airport'],
        $f['departure_date'],
        $f['return_date'],
        $f['departure_time'],
        $f['arrival_time'],
        $f['return_departure_time'],
        $f['return_arrival_time'],
        $f['airline'],
        null,
        $f['price'],
        20,
        1,
    ]);
}

$flights = [
    // Transavia ORY (+0)
    [
        'trip_id' => $tripId,
        'departure_airport' => 'ORY',
        'arrival_airport' => 'TIA',
        'departure_date' => $departureDate,
        'return_date' => $returnDate,
        'departure_time' => '16:00:00',
        'arrival_time' => '18:35:00',
        'return_departure_time' => '19:20:00',
        'return_arrival_time' => '22:05:00',
        'airline' => 'Transavia',
        'price' => 0.00,
    ],
    // Lufthansa CDG (+285)
    [
        'trip_id' => $tripId,
        'departure_airport' => 'CDG',
        'arrival_airport' => 'TIA',
        'departure_date' => $departureDate,
        'return_date' => $returnDate,
        'departure_time' => '12:00:00',
        'arrival_time' => '17:40:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:35:00',
        'airline' => 'Lufthansa',
        'price' => 285.00,
    ],
    // Lufthansa CDG (+360)
    [
        'trip_id' => $tripId,
        'departure_airport' => 'CDG',
        'arrival_airport' => 'TIA',
        'departure_date' => $departureDate,
        'return_date' => $returnDate,
        'departure_time' => '07:15:00',
        'arrival_time' => '13:20:00',
        'return_departure_time' => '18:30:00',
        'return_arrival_time' => '23:35:00',
        'airline' => 'Lufthansa',
        'price' => 360.00,
    ],
];

$db->beginTransaction();
try {
    foreach ($flights as $f) {
        insertFlight($db, $f);
    }
    $db->commit();
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

$stmt = $db->prepare(
    'SELECT id, departure_airport, arrival_airport, departure_time, arrival_time, return_departure_time, return_arrival_time, airline, price '
    . 'FROM flights WHERE trip_id = ? AND departure_date = ? AND return_date = ? AND (departure_airport = "ORY" OR departure_airport = "CDG") '
    . 'ORDER BY departure_airport, departure_time, price'
);
$stmt->execute([$tripId, $departureDate, $returnDate]);
$rows = $stmt->fetchAll();

echo 'OK Paris inserted/verified. rows=' . count($rows) . PHP_EOL;
foreach ($rows as $r) {
    echo sprintf(
        "- id=%d %s->%s %s-%s / %s-%s %s price=%.2f\n",
        $r['id'],
        $r['departure_airport'],
        $r['arrival_airport'],
        $r['departure_time'],
        $r['arrival_time'],
        $r['return_departure_time'],
        $r['return_arrival_time'],
        $r['airline'] ?? '',
        (float)$r['price']
    );
}
