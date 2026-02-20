<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 76;

// Vérifier le voyage
$stmt = $db->prepare("SELECT id, title FROM trips WHERE id = ?");
$stmt->execute([$tripId]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if ($trip) {
    echo "Voyage ID $tripId: " . $trip['title'] . "\n\n";
    
    // Vérifier les départs
    $stmt2 = $db->prepare("SELECT id, departure_date, return_date, is_active FROM trip_departures WHERE trip_id = ? AND is_active = 1 ORDER BY departure_date ASC");
    $stmt2->execute([$tripId]);
    $departures = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    echo "Départs actifs: " . count($departures) . "\n";
    if (count($departures) > 0) {
        echo "Premiers départs:\n";
        foreach (array_slice($departures, 0, 3) as $dep) {
            echo "  - ID " . $dep['id'] . ": " . $dep['departure_date'] . " → " . ($dep['return_date'] ?? 'N/A') . "\n";
        }
    }
    
    // Vérifier les vols
    $stmt3 = $db->prepare("SELECT COUNT(*) as cnt FROM flights WHERE trip_id = ? AND is_active = 1");
    $stmt3->execute([$tripId]);
    $flights = $stmt3->fetch(PDO::FETCH_ASSOC);
    echo "\nVols actifs: " . $flights['cnt'] . "\n";
    
    // Vérifier les extras
    try {
        $stmt4 = $db->prepare("SELECT COUNT(*) as cnt FROM trip_departure_extras WHERE trip_id = ? AND is_active = 1");
        $stmt4->execute([$tripId]);
        $extras = $stmt4->fetch(PDO::FETCH_ASSOC);
        echo "Extras/Excursions: " . $extras['cnt'] . "\n";
    } catch (Exception $e) {
        echo "Extras/Excursions: Table n'existe pas\n";
    }
    
    // Vérifier la catégorie
    $stmt5 = $db->prepare("
        SELECT c.name 
        FROM categories c
        JOIN trip_categories tc ON c.id = tc.category_id
        WHERE tc.trip_id = ?
    ");
    $stmt5->execute([$tripId]);
    $categories = $stmt5->fetchAll(PDO::FETCH_COLUMN);
    echo "\nCatégories: " . implode(', ', $categories) . "\n";
} else {
    echo "Voyage non trouvé\n";
}

