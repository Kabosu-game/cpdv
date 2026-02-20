<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Trouver tous les voyages qui semblent être en Afrique
$stmt = $db->query("
    SELECT DISTINCT t.id, t.title
    FROM trips t
    LEFT JOIN trip_categories tc ON t.id = tc.trip_id
    LEFT JOIN categories c ON tc.category_id = c.id
    WHERE (
        t.title LIKE '%Afrique%' 
        OR t.title LIKE '%Kenya%'
        OR t.title LIKE '%Tanzanie%'
        OR t.title LIKE '%Maroc%'
        OR t.title LIKE '%Marrakech%'
        OR t.title LIKE '%Égypte%'
        OR t.title LIKE '%Louxor%'
        OR t.title LIKE '%Zanzibar%'
        OR t.title LIKE '%Madagascar%'
        OR t.title LIKE '%Nosy%'
        OR t.title LIKE '%Namibie%'
        OR t.title LIKE '%Sénégal%'
        OR t.title LIKE '%Sénégalaise%'
        OR t.title LIKE '%Afrique du Sud%'
    )
    AND t.is_active = 1
    ORDER BY t.id
");

$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "=== Voyages en Afrique ===\n\n";

$tripsWithoutFlights = [];

foreach ($trips as $trip) {
    $tripId = $trip['id'];
    
    // Vérifier s'il y a des départs actifs
    $stmt2 = $db->prepare("SELECT COUNT(*) as cnt FROM trip_departures WHERE trip_id = ? AND is_active = 1");
    $stmt2->execute([$tripId]);
    $departuresCount = $stmt2->fetch(PDO::FETCH_ASSOC);
    
    if ($departuresCount['cnt'] == 0) {
        continue; // Pas de départs, on skip
    }
    
    // Vérifier s'il y a des vols
    $stmt3 = $db->prepare("SELECT COUNT(*) as cnt FROM flights WHERE trip_id = ? AND is_active = 1");
    $stmt3->execute([$tripId]);
    $flightsCount = $stmt3->fetch(PDO::FETCH_ASSOC);
    
    echo "ID $tripId - " . $trip['title'] . "\n";
    echo "  Départs: " . $departuresCount['cnt'] . "\n";
    echo "  Vols: " . $flightsCount['cnt'] . "\n";
    
    if ($flightsCount['cnt'] == 0) {
        $tripsWithoutFlights[] = $trip;
        echo "  ⚠️  PAS DE VOLS !\n";
    } else {
        echo "  ✅ OK\n";
    }
    echo "\n";
}

if (count($tripsWithoutFlights) > 0) {
    echo "=== Voyages sans vols ===\n";
    foreach ($tripsWithoutFlights as $trip) {
        echo "  - ID " . $trip['id'] . ": " . $trip['title'] . "\n";
    }
} else {
    echo "✅ Tous les voyages en Afrique ont des vols !\n";
}

