<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 72;

// Vérifier le voyage
$stmt = $db->prepare("SELECT id, title FROM trips WHERE id = ?");
$stmt->execute([$tripId]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

echo "Voyage ID $tripId: " . $trip['title'] . "\n\n";

// Vérifier les vols
$stmt2 = $db->prepare("SELECT COUNT(*) as cnt FROM flights WHERE trip_id = ? AND is_active = 1");
$stmt2->execute([$tripId]);
$flights = $stmt2->fetch(PDO::FETCH_ASSOC);
echo "Vols actifs: " . $flights['cnt'] . "\n";

// Vérifier les extras
try {
    $stmt3 = $db->prepare("SELECT COUNT(*) as cnt FROM trip_departure_extras WHERE trip_id = ? AND is_active = 1");
    $stmt3->execute([$tripId]);
    $extras = $stmt3->fetch(PDO::FETCH_ASSOC);
    echo "Extras: " . $extras['cnt'] . "\n";
} catch (Exception $e) {
    echo "Extras: Table n'existe pas\n";
}

// Vérifier les départs
$stmt4 = $db->prepare("SELECT COUNT(*) as cnt FROM trip_departures WHERE trip_id = ? AND is_active = 1");
$stmt4->execute([$tripId]);
$departures = $stmt4->fetch(PDO::FETCH_ASSOC);
echo "Départs: " . $departures['cnt'] . "\n\n";

// Vérifier les réservations en brouillon pour ce voyage
$stmt5 = $db->prepare("
    SELECT id, user_id, step_completed, departure_id, status 
    FROM reservations 
    WHERE trip_id = ? AND status = 'draft'
    ORDER BY id DESC
    LIMIT 5
");
$stmt5->execute([$tripId]);
$reservations = $stmt5->fetchAll(PDO::FETCH_ASSOC);

echo "Réservations en brouillon pour ce voyage:\n";
foreach ($reservations as $res) {
    echo "  ID {$res['id']} - User {$res['user_id']} - step_completed: {$res['step_completed']} - departure_id: " . ($res['departure_id'] ?? 'NULL') . "\n";
}

