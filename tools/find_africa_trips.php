<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Chercher les voyages en Afrique (par catégorie ou titre)
$stmt = $db->prepare("
    SELECT DISTINCT t.id, t.title
    FROM trips t
    LEFT JOIN trip_categories tc ON t.id = tc.trip_id
    LEFT JOIN categories c ON tc.category_id = c.id
    WHERE (c.name LIKE '%Afrique%' OR c.name LIKE '%afrique%' 
           OR t.title LIKE '%Afrique%' OR t.title LIKE '%afrique%'
           OR t.title LIKE '%Tanzanie%' OR t.title LIKE '%tanzanie%'
           OR t.title LIKE '%Kenya%' OR t.title LIKE '%kenya%'
           OR t.title LIKE '%Maroc%' OR t.title LIKE '%maroc%'
           OR t.title LIKE '%Égypte%' OR t.title LIKE '%égypte%'
           OR t.title LIKE '%Zanzibar%' OR t.title LIKE '%zanzibar%'
           OR t.title LIKE '%Louxor%' OR t.title LIKE '%louxor%'
           OR t.title LIKE '%Caire%' OR t.title LIKE '%caire%'
           OR t.title LIKE '%Safari%' OR t.title LIKE '%safari%'
           OR t.title LIKE '%Pyramides%' OR t.title LIKE '%pyramides%'
           OR t.title LIKE '%Nil%' OR t.title LIKE '%nil%')
    AND t.is_active = 1
    ORDER BY t.id ASC
");
$stmt->execute();
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "=== Voyages en Afrique trouvés ===\n\n";

foreach ($trips as $trip) {
    echo "ID: " . $trip['id'] . " - " . $trip['title'] . "\n";
    
    // Vérifier les départs
    $stmt2 = $db->prepare("SELECT id, departure_date, return_date, price, is_active FROM trip_departures WHERE trip_id = ? AND is_active = 1 ORDER BY departure_date ASC");
    $stmt2->execute([$trip['id']]);
    $departures = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    
    echo "  Départs: " . count($departures) . "\n";
    
    // Vérifier les vols existants
    $stmt3 = $db->prepare("SELECT COUNT(*) as cnt FROM flights WHERE trip_id = ? AND is_active = 1");
    $stmt3->execute([$trip['id']]);
    $flights = $stmt3->fetch(PDO::FETCH_ASSOC);
    echo "  Vols existants: " . $flights['cnt'] . "\n";
    
    // Vérifier l'aéroport d'arrivée (depuis les vols existants ou depuis le titre)
    $stmt4 = $db->prepare("SELECT DISTINCT arrival_airport FROM flights WHERE trip_id = ? AND is_active = 1 LIMIT 1");
    $stmt4->execute([$trip['id']]);
    $arrival = $stmt4->fetch(PDO::FETCH_ASSOC);
    $arrivalAirport = $arrival['arrival_airport'] ?? null;
    
    if (!$arrivalAirport) {
        // Essayer de deviner depuis le titre
        if (stripos($trip['title'], 'Zanzibar') !== false) {
            $arrivalAirport = 'ZNZ';
        } elseif (stripos($trip['title'], 'Tanzanie') !== false || stripos($trip['title'], 'Safari') !== false) {
            $arrivalAirport = 'JRO'; // Kilimandjaro
        } elseif (stripos($trip['title'], 'Louxor') !== false || stripos($trip['title'], 'Caire') !== false || stripos($trip['title'], 'Égypte') !== false) {
            $arrivalAirport = 'LXR'; // Louxor
        } else {
            $arrivalAirport = 'UNKNOWN';
        }
    }
    
    echo "  Aéroport d'arrivée: " . $arrivalAirport . "\n";
    echo "\n";
}

echo "\nTotal: " . count($trips) . " voyages\n";

