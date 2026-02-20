<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Chercher TOUS les voyages qui pourraient être en Afrique
// Par mots-clés dans le titre
$stmt = $db->prepare("
    SELECT DISTINCT t.id, t.title
    FROM trips t
    WHERE (t.title LIKE '%Afrique%' OR t.title LIKE '%afrique%'
           OR t.title LIKE '%Tanzanie%' OR t.title LIKE '%tanzanie%'
           OR t.title LIKE '%Kenya%' OR t.title LIKE '%kenya%'
           OR t.title LIKE '%Maroc%' OR t.title LIKE '%maroc%'
           OR t.title LIKE '%Égypte%' OR t.title LIKE '%égypte%'
           OR t.title LIKE '%Zanzibar%' OR t.title LIKE '%zanzibar%'
           OR t.title LIKE '%Louxor%' OR t.title LIKE '%louxor%'
           OR t.title LIKE '%Caire%' OR t.title LIKE '%caire%'
           OR t.title LIKE '%Safari%' OR t.title LIKE '%safari%'
           OR t.title LIKE '%Pyramides%' OR t.title LIKE '%pyramides%'
           OR t.title LIKE '%Nil%' OR t.title LIKE '%nil%'
           OR t.title LIKE '%Madagascar%' OR t.title LIKE '%madagascar%'
           OR t.title LIKE '%Nosy%' OR t.title LIKE '%nosy%'
           OR t.title LIKE '%Sénégal%' OR t.title LIKE '%sénégal%'
           OR t.title LIKE '%Cap-Vert%' OR t.title LIKE '%cap-vert%'
           OR t.title LIKE '%Namibie%' OR t.title LIKE '%namibie%'
           OR t.title LIKE '%Botswana%' OR t.title LIKE '%botswana%'
           OR t.title LIKE '%Zimbabwe%' OR t.title LIKE '%zimbabwe%'
           OR t.title LIKE '%Zambie%' OR t.title LIKE '%zambie%'
           OR t.title LIKE '%Maurice%' OR t.title LIKE '%maurice%'
           OR t.title LIKE '%Seychelles%' OR t.title LIKE '%seychelles%'
           OR t.title LIKE '%Tunisie%' OR t.title LIKE '%tunisie%'
           OR t.title LIKE '%Algérie%' OR t.title LIKE '%algérie%')
    AND t.is_active = 1
    ORDER BY t.id ASC
");
$stmt->execute();
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "=== TOUS les voyages en Afrique trouvés ===\n\n";

foreach ($trips as $trip) {
    echo "ID: " . $trip['id'] . " - " . $trip['title'] . "\n";
    
    // Vérifier les départs (actifs et inactifs)
    $stmt2 = $db->prepare("SELECT COUNT(*) as cnt FROM trip_departures WHERE trip_id = ?");
    $stmt2->execute([$trip['id']]);
    $allDeps = $stmt2->fetch(PDO::FETCH_ASSOC);
    
    $stmt3 = $db->prepare("SELECT COUNT(*) as cnt FROM trip_departures WHERE trip_id = ? AND is_active = 1");
    $stmt3->execute([$trip['id']]);
    $activeDeps = $stmt3->fetch(PDO::FETCH_ASSOC);
    
    echo "  Départs totaux: " . $allDeps['cnt'] . " (actifs: " . $activeDeps['cnt'] . ")\n";
    
    // Vérifier les vols
    $stmt4 = $db->prepare("SELECT COUNT(*) as cnt FROM flights WHERE trip_id = ? AND is_active = 1");
    $stmt4->execute([$trip['id']]);
    $flights = $stmt4->fetch(PDO::FETCH_ASSOC);
    echo "  Vols: " . $flights['cnt'] . "\n";
    
    echo "\n";
}

echo "Total: " . count($trips) . " voyages\n";

