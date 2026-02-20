<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$userId = 33; // User ID de la réservation 80

echo "=== Réservations pour user ID $userId ===\n\n";

$stmt = $db->prepare("
    SELECT r.*, 
           t.title as trip_title, t.slug as trip_slug,
           td.departure_date, td.return_date
    FROM reservations r
    LEFT JOIN trips t ON r.trip_id = t.id
    LEFT JOIN trip_departures td ON r.departure_id = td.id
    WHERE r.user_id = ? 
    ORDER BY COALESCE(r.reservation_date, r.created_at) DESC
");
$stmt->execute([$userId]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Nombre de réservations trouvées: " . count($reservations) . "\n\n";

foreach ($reservations as $res) {
    echo "ID: " . $res['id'] . "\n";
    echo "  Trip: " . ($res['trip_title'] ?? 'N/A') . "\n";
    echo "  Status: " . $res['status'] . "\n";
    echo "  Step completed: " . $res['step_completed'] . "\n";
    echo "  Departure date: " . ($res['departure_date'] ?? 'NULL') . "\n";
    echo "  Return date: " . ($res['return_date'] ?? 'NULL') . "\n";
    echo "  Created at: " . $res['created_at'] . "\n";
    echo "\n";
}

