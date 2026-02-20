<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Chercher les voyages dans la catégorie Afrique
$stmt = $db->prepare("
    SELECT DISTINCT t.id, t.title
    FROM trips t
    JOIN trip_categories tc ON t.id = tc.trip_id
    JOIN categories c ON tc.category_id = c.id
    WHERE (c.name LIKE '%Afrique%' OR c.name LIKE '%afrique%')
    AND t.is_active = 1
    ORDER BY t.id ASC
");
$stmt->execute();
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "=== Voyages dans la catégorie AFRIQUE ===\n\n";

foreach ($trips as $trip) {
    echo "ID: " . $trip['id'] . " - " . $trip['title'] . "\n";
    
    // Vérifier les départs
    $stmt2 = $db->prepare("SELECT COUNT(*) as cnt FROM trip_departures WHERE trip_id = ? AND is_active = 1");
    $stmt2->execute([$trip['id']]);
    $departures = $stmt2->fetch(PDO::FETCH_ASSOC);
    
    // Vérifier les vols
    $stmt3 = $db->prepare("SELECT COUNT(*) as cnt FROM flights WHERE trip_id = ? AND is_active = 1");
    $stmt3->execute([$trip['id']]);
    $flights = $stmt3->fetch(PDO::FETCH_ASSOC);
    
    echo "  Départs: " . $departures['cnt'] . " | Vols: " . $flights['cnt'] . "\n\n";
}

echo "=== TOTAL ===\n";
echo "Nombre de voyages dans la catégorie Afrique: " . count($trips) . "\n";

// Aussi vérifier par mots-clés dans le titre
echo "\n=== Voyages trouvés par mots-clés (titre) ===\n";
$stmt4 = $db->prepare("
    SELECT DISTINCT t.id, t.title
    FROM trips t
    WHERE (t.title LIKE '%Afrique%' OR t.title LIKE '%afrique%'
           OR t.title LIKE '%Tanzanie%' OR t.title LIKE '%tanzanie%'
           OR t.title LIKE '%Kenya%' OR t.title LIKE '%kenya%'
           OR t.title LIKE '%Maroc%' OR t.title LIKE '%maroc%'
           OR t.title LIKE '%Égypte%' OR t.title LIKE '%égypte%'
           OR t.title LIKE '%Zanzibar%' OR t.title LIKE '%zanzibar%'
           OR t.title LIKE '%Louxor%' OR t.title LIKE '%louxor%'
           OR t.title LIKE '%Madagascar%' OR t.title LIKE '%madagascar%'
           OR t.title LIKE '%Namibie%' OR t.title LIKE '%namibie%'
           OR t.title LIKE '%Sénégal%' OR t.title LIKE '%sénégal%')
    AND t.is_active = 1
    ORDER BY t.id ASC
");
$stmt4->execute();
$tripsByTitle = $stmt4->fetchAll(PDO::FETCH_ASSOC);

echo "Nombre de voyages trouvés par mots-clés: " . count($tripsByTitle) . "\n";

