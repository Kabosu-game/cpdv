<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Vérifier le voyage 72
$stmt = $db->prepare('SELECT id, title FROM trips WHERE id = 72');
$stmt->execute();
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if ($trip) {
    echo "Voyage ID 72: " . $trip['title'] . "\n";
    
    // Vérifier les vols
    $stmt2 = $db->prepare('SELECT COUNT(*) as cnt FROM flights WHERE trip_id = 72 AND is_active = 1');
    $stmt2->execute();
    $flights = $stmt2->fetch(PDO::FETCH_ASSOC);
    echo "Vols actifs: " . $flights['cnt'] . "\n";
    
    // Vérifier les extras/excursions
    $stmt3 = $db->prepare('SELECT COUNT(*) as cnt FROM trip_departure_extras WHERE trip_id = 72 AND is_active = 1');
    $stmt3->execute();
    $extras = $stmt3->fetch(PDO::FETCH_ASSOC);
    echo "Extras/Excursions actifs: " . $extras['cnt'] . "\n";
    
    // Vérifier les départs
    $stmt4 = $db->prepare('SELECT COUNT(*) as cnt FROM trip_departures WHERE trip_id = 72 AND is_active = 1');
    $stmt4->execute();
    $departures = $stmt4->fetch(PDO::FETCH_ASSOC);
    echo "Départs actifs: " . $departures['cnt'] . "\n";
    
    $hasFlightsOrExtras = ($flights['cnt'] > 0 || $extras['cnt'] > 0);
    echo "\nhasFlightsOrExtras devrait être: " . ($hasFlightsOrExtras ? 'true' : 'false') . "\n";
} else {
    echo "Voyage non trouvé\n";
}

