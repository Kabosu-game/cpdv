<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 83;

// Vérifier le voyage
$stmt = $db->prepare("SELECT id, title, is_active FROM trips WHERE id = ?");
$stmt->execute([$tripId]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if ($trip) {
    echo "Voyage ID $tripId: " . $trip['title'] . "\n";
    echo "Actif: " . ($trip['is_active'] ? 'Oui' : 'Non') . "\n\n";
    
    // Vérifier les départs
    $stmt2 = $db->prepare("SELECT id, departure_date, return_date, is_active FROM trip_departures WHERE trip_id = ? ORDER BY departure_date ASC LIMIT 5");
    $stmt2->execute([$tripId]);
    $departures = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    echo "Départs: " . count($departures) . "\n";
    
    // Vérifier les vols
    $stmt3 = $db->prepare("SELECT COUNT(*) as cnt FROM flights WHERE trip_id = ? AND is_active = 1");
    $stmt3->execute([$tripId]);
    $flights = $stmt3->fetch(PDO::FETCH_ASSOC);
    echo "Vols: " . $flights['cnt'] . "\n";
    
    // Vérifier les extras
    try {
        $stmt4 = $db->prepare("SELECT COUNT(*) as cnt FROM trip_departure_extras WHERE trip_id = ? AND is_active = 1");
        $stmt4->execute([$tripId]);
        $extras = $stmt4->fetch(PDO::FETCH_ASSOC);
        echo "Extras: " . $extras['cnt'] . "\n";
    } catch (Exception $e) {
        echo "Extras: Table n'existe pas\n";
    }
} else {
    echo "Voyage non trouvé\n";
}

