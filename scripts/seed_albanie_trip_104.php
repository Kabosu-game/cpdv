<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;

$args = $argv ?? [];
$resetFlightsOnly = in_array('--reset-flights-only', $args, true);
$resetFlights = $resetFlightsOnly || in_array('--reset-flights', $args, true);

if ($resetFlights) {
    $db->beginTransaction();
    try {
        $stmt = $db->prepare('DELETE FROM flights WHERE trip_id = ?');
        $stmt->execute([$tripId]);
        $deleted = $stmt->rowCount();
        $db->commit();
        echo "OK. trip_id={$tripId} flights_deleted={$deleted}" . PHP_EOL;
        if ($resetFlightsOnly) {
            exit(0);
        }
    } catch (Throwable $e) {
        $db->rollBack();
        fwrite(STDERR, "Reset failed: " . $e->getMessage() . PHP_EOL);
        exit(1);
    }
}

// --- Helpers ---
function departureExists(PDO $db, int $tripId, string $departureDate): bool {
    $stmt = $db->prepare('SELECT 1 FROM trip_departures WHERE trip_id = ? AND departure_date = ? LIMIT 1');
    $stmt->execute([$tripId, $departureDate]);
    return (bool)$stmt->fetchColumn();
}

function insertDeparture(PDO $db, int $tripId, string $departureDate, string $returnDate, float $pricePromo): void {
    if (departureExists($db, $tripId, $departureDate)) {
        return;
    }

    $stmt = $db->prepare(
        'INSERT INTO trip_departures (trip_id, departure_date, return_date, price, available_spots, is_guaranteed, is_active) '
        . 'VALUES (?, ?, ?, ?, 12, 0, 1)'
    );
    $stmt->execute([$tripId, $departureDate, $returnDate, $pricePromo]);
}

function flightExists(PDO $db, int $tripId, string $departureDate, string $returnDate, string $departureAirport, ?string $airline, ?string $departureTime, ?string $returnDepartureTime): bool {
    $stmt = $db->prepare(
        'SELECT 1 FROM flights '
        . 'WHERE trip_id = ? '
        . 'AND departure_date = ? '
        . 'AND return_date = ? '
        . 'AND departure_airport = ? '
        . 'AND COALESCE(airline, "") = COALESCE(?, "") '
        . 'AND COALESCE(departure_time, "00:00:00") = COALESCE(?, "00:00:00") '
        . 'AND COALESCE(return_departure_time, "00:00:00") = COALESCE(?, "00:00:00") '
        . 'LIMIT 1'
    );
    $stmt->execute([$tripId, $departureDate, $returnDate, $departureAirport, $airline ?? '', $departureTime, $returnDepartureTime]);
    return (bool)$stmt->fetchColumn();
}

function insertFlight(PDO $db, array $f): void {
    if (flightExists(
        $db,
        $f['trip_id'],
        $f['departure_date'],
        $f['return_date'],
        $f['departure_airport'],
        $f['airline'],
        $f['departure_time'],
        $f['return_departure_time']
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
        $f['flight_number'],
        $f['price'],
        $f['available_seats'],
        $f['is_active'],
    ]);
}

// --- Seed departures (prix promo) ---
$departures = [
    ['2026-07-04', '2026-07-11', 1645.00],
    ['2026-07-11', '2026-07-18', 1840.00],
    ['2026-08-01', '2026-08-08', 1920.00],
    ['2026-08-08', '2026-08-15', 1950.00],
    ['2026-09-05', '2026-09-12', 1455.00],
];

$db->beginTransaction();
try {
    foreach ($departures as [$d1, $d2, $p]) {
        insertDeparture($db, $tripId, $d1, $d2, $p);
    }

    // --- Seed flights for departure 1 (2026-07-04 -> 2026-07-11) ---
    $departureDate = '2026-07-04';
    $returnDate = '2026-07-11';

    $flights = [
        // Paris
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
            'flight_number' => null,
            'price' => 1645.00,
            'available_seats' => 20,
            'is_active' => 1,
        ],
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
            'flight_number' => null,
            'price' => 1930.00,
            'available_seats' => 20,
            'is_active' => 1,
        ],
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
            'flight_number' => null,
            'price' => 2005.00,
            'available_seats' => 20,
            'is_active' => 1,
        ],

        // Toulouse
        [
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
            'flight_number' => null,
            'price' => 1935.00,
            'available_seats' => 20,
            'is_active' => 1,
        ],

        // Nice
        [
            'trip_id' => $tripId,
            'departure_airport' => 'NCE',
            'arrival_airport' => 'TIA',
            'departure_date' => $departureDate,
            'return_date' => $returnDate,
            'departure_time' => '13:20:00',
            'arrival_time' => '17:40:00',
            'return_departure_time' => '18:30:00',
            'return_arrival_time' => '23:30:00',
            'airline' => 'Lufthansa',
            'flight_number' => null,
            'price' => 1940.00,
            'available_seats' => 20,
            'is_active' => 1,
        ],
        [
            'trip_id' => $tripId,
            'departure_airport' => 'NCE',
            'arrival_airport' => 'TIA',
            'departure_date' => $departureDate,
            'return_date' => $returnDate,
            'departure_time' => '06:40:00',
            'arrival_time' => '13:20:00',
            'return_departure_time' => '18:30:00',
            'return_arrival_time' => '23:30:00',
            'airline' => 'Lufthansa',
            'flight_number' => null,
            'price' => 1945.00,
            'available_seats' => 20,
            'is_active' => 1,
        ],

        // Geneve
        [
            'trip_id' => $tripId,
            'departure_airport' => 'GVA',
            'arrival_airport' => 'TIA',
            'departure_date' => $departureDate,
            'return_date' => $returnDate,
            'departure_time' => '07:15:00',
            'arrival_time' => '13:55:00',
            'return_departure_time' => '09:45:00',
            'return_arrival_time' => '13:50:00',
            'airline' => 'Swiss',
            'flight_number' => null,
            'price' => 1995.00,
            'available_seats' => 20,
            'is_active' => 1,
        ],
        [
            'trip_id' => $tripId,
            'departure_airport' => 'GVA',
            'arrival_airport' => 'TIA',
            'departure_date' => $departureDate,
            'return_date' => $returnDate,
            'departure_time' => '07:15:00',
            'arrival_time' => '13:55:00',
            'return_departure_time' => '14:40:00',
            'return_arrival_time' => '18:55:00',
            'airline' => 'Swiss',
            'flight_number' => null,
            'price' => 2115.00,
            'available_seats' => 20,
            'is_active' => 1,
        ],

        // Bruxelles
        [
            'trip_id' => $tripId,
            'departure_airport' => 'BRU',
            'arrival_airport' => 'TIA',
            'departure_date' => $departureDate,
            'return_date' => $returnDate,
            'departure_time' => '06:50:00',
            'arrival_time' => '11:20:00',
            'return_departure_time' => '12:05:00',
            'return_arrival_time' => '19:10:00',
            'airline' => 'Austrian',
            'flight_number' => null,
            'price' => 2005.00,
            'available_seats' => 20,
            'is_active' => 1,
        ],
        [
            'trip_id' => $tripId,
            'departure_airport' => 'BRU',
            'arrival_airport' => 'TIA',
            'departure_date' => $departureDate,
            'return_date' => $returnDate,
            'departure_time' => '08:30:00',
            'arrival_time' => '13:20:00',
            'return_departure_time' => '18:30:00',
            'return_arrival_time' => '22:55:00',
            'airline' => 'Lufthansa',
            'flight_number' => null,
            'price' => 2145.00,
            'available_seats' => 20,
            'is_active' => 1,
        ],
        [
            'trip_id' => $tripId,
            'departure_airport' => 'BRU',
            'arrival_airport' => 'TIA',
            'departure_date' => $departureDate,
            'return_date' => $returnDate,
            'departure_time' => '08:30:00',
            'arrival_time' => '13:20:00',
            'return_departure_time' => '14:20:00',
            'return_arrival_time' => '20:40:00',
            'airline' => 'Lufthansa',
            'flight_number' => null,
            'price' => 2155.00,
            'available_seats' => 20,
            'is_active' => 1,
        ],
        [
            'trip_id' => $tripId,
            'departure_airport' => 'BRU',
            'arrival_airport' => 'TIA',
            'departure_date' => $departureDate,
            'return_date' => $returnDate,
            'departure_time' => '12:45:00',
            'arrival_time' => '17:40:00',
            'return_departure_time' => '18:30:00',
            'return_arrival_time' => '22:55:00',
            'airline' => 'Lufthansa',
            'flight_number' => null,
            'price' => 2210.00,
            'available_seats' => 20,
            'is_active' => 1,
        ],
        [
            'trip_id' => $tripId,
            'departure_airport' => 'BRU',
            'arrival_airport' => 'TIA',
            'departure_date' => $departureDate,
            'return_date' => $returnDate,
            'departure_time' => '07:00:00',
            'arrival_time' => '13:20:00',
            'return_departure_time' => '18:30:00',
            'return_arrival_time' => '22:55:00',
            'airline' => 'Lufthansa',
            'flight_number' => null,
            'price' => 2215.00,
            'available_seats' => 20,
            'is_active' => 1,
        ],
        [
            'trip_id' => $tripId,
            'departure_airport' => 'BRU',
            'arrival_airport' => 'TIA',
            'departure_date' => $departureDate,
            'return_date' => $returnDate,
            'departure_time' => '12:45:00',
            'arrival_time' => '17:40:00',
            'return_departure_time' => '14:20:00',
            'return_arrival_time' => '20:40:00',
            'airline' => 'Lufthansa',
            'flight_number' => null,
            'price' => 2220.00,
            'available_seats' => 20,
            'is_active' => 1,
        ],
        [
            'trip_id' => $tripId,
            'departure_airport' => 'BRU',
            'arrival_airport' => 'TIA',
            'departure_date' => $departureDate,
            'return_date' => $returnDate,
            'departure_time' => '07:00:00',
            'arrival_time' => '13:20:00',
            'return_departure_time' => '14:20:00',
            'return_arrival_time' => '20:40:00',
            'airline' => 'Lufthansa',
            'flight_number' => null,
            'price' => 2230.00,
            'available_seats' => 20,
            'is_active' => 1,
        ],
    ];

    foreach ($flights as $f) {
        insertFlight($db, $f);
    }

    $db->commit();
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, "Seed failed: " . $e->getMessage() . PHP_EOL);
    exit(1);
}

// Quick report
$nbDepartures = $db->query('SELECT COUNT(*) FROM trip_departures WHERE trip_id = ' . (int)$tripId)->fetchColumn();
$nbFlights = $db->query('SELECT COUNT(*) FROM flights WHERE trip_id = ' . (int)$tripId)->fetchColumn();

echo "OK. trip_id={$tripId} departures={$nbDepartures} flights={$nbFlights}" . PHP_EOL;
