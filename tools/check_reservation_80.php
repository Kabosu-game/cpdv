<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$reservationId = 80;

echo "=== Vérification réservation ID $reservationId ===\n\n";

$stmt = $db->prepare("
    SELECT r.*, 
           t.title as trip_title,
           td.departure_date, td.return_date,
           f.departure_date as flight_departure_date, f.return_date as flight_return_date
    FROM reservations r
    LEFT JOIN trips t ON r.trip_id = t.id
    LEFT JOIN trip_departures td ON r.departure_id = td.id
    LEFT JOIN flights f ON r.flight_id = f.id
    WHERE r.id = ?
");
$stmt->execute([$reservationId]);
$reservation = $stmt->fetch(PDO::FETCH_ASSOC);

if ($reservation) {
    echo "✅ Réservation trouvée\n";
    echo "User ID: " . $reservation['user_id'] . "\n";
    echo "Trip ID: " . $reservation['trip_id'] . "\n";
    echo "Trip Title: " . ($reservation['trip_title'] ?? 'N/A') . "\n";
    echo "Status: " . $reservation['status'] . "\n";
    echo "Step completed: " . $reservation['step_completed'] . "\n";
    echo "Departure ID: " . ($reservation['departure_id'] ?? 'NULL') . "\n";
    echo "Departure date (trip_departures): " . ($reservation['departure_date'] ?? 'NULL') . "\n";
    echo "Return date (trip_departures): " . ($reservation['return_date'] ?? 'NULL') . "\n";
    echo "Flight ID: " . ($reservation['flight_id'] ?? 'NULL') . "\n";
    echo "Flight departure date: " . ($reservation['flight_departure_date'] ?? 'NULL') . "\n";
    echo "Created at: " . $reservation['created_at'] . "\n";
    echo "Updated at: " . ($reservation['updated_at'] ?? 'NULL') . "\n";
} else {
    echo "❌ Réservation non trouvée\n";
}

