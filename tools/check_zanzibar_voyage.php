<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Chercher le voyage "Zanzibar"
$stmt = $db->prepare("SELECT id, title FROM trips WHERE title LIKE '%Zanzibar%' OR title LIKE '%zanzibar%'");
$stmt->execute();
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "=== Voyages Zanzibar trouvés ===\n";
foreach ($trips as $trip) {
    echo "ID: " . $trip['id'] . " - " . $trip['title'] . "\n";
    
    // Vérifier les départs
    $stmt2 = $db->prepare("SELECT id, departure_date, return_date, price, is_active, available_spots FROM trip_departures WHERE trip_id = ? ORDER BY departure_date ASC");
    $stmt2->execute([$trip['id']]);
    $departures = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    
    echo "  Départs: " . count($departures) . "\n";
    foreach ($departures as $dep) {
        echo "    - ID " . $dep['id'] . ": " . $dep['departure_date'] . " → " . ($dep['return_date'] ?? 'N/A') . " (" . ($dep['is_active'] ? 'Actif' : 'Inactif') . ", " . ($dep['available_spots'] ?? 0) . " places)\n";
    }
    
    // Vérifier les vols existants
    $stmt3 = $db->prepare("SELECT COUNT(*) as cnt FROM flights WHERE trip_id = ? AND is_active = 1");
    $stmt3->execute([$trip['id']]);
    $flights = $stmt3->fetch(PDO::FETCH_ASSOC);
    echo "  Vols existants: " . $flights['cnt'] . "\n";
    
    // Vérifier les extras/excursions
    try {
        $stmt4 = $db->prepare("SELECT COUNT(*) as cnt FROM trip_departure_extras WHERE trip_id = ? AND is_active = 1");
        $stmt4->execute([$trip['id']]);
        $extras = $stmt4->fetch(PDO::FETCH_ASSOC);
        echo "  Extras/Excursions: " . $extras['cnt'] . "\n";
    } catch (Exception $e) {
        echo "  Extras/Excursions: Table n'existe pas encore\n";
    }
    
    echo "\n";
}

