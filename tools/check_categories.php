<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Vérifier toutes les catégories
$stmt = $db->query("SELECT id, name FROM categories ORDER BY name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "=== Toutes les catégories ===\n";
foreach ($categories as $cat) {
    echo "ID: " . $cat['id'] . " - " . $cat['name'] . "\n";
}

echo "\n=== Voyages par catégorie ===\n";
foreach ($categories as $cat) {
    $stmt2 = $db->prepare("
        SELECT COUNT(DISTINCT t.id) as cnt 
        FROM trips t
        JOIN trip_categories tc ON t.id = tc.trip_id
        WHERE tc.category_id = ? AND t.is_active = 1
    ");
    $stmt2->execute([$cat['id']]);
    $count = $stmt2->fetch(PDO::FETCH_ASSOC);
    
    if ($count['cnt'] > 0) {
        echo $cat['name'] . ": " . $count['cnt'] . " voyages\n";
    }
}

// Vérifier les voyages qui semblent être en Afrique
echo "\n=== Voyages qui semblent être en Afrique (par titre) ===\n";
$stmt3 = $db->query("
    SELECT t.id, t.title, GROUP_CONCAT(c.name SEPARATOR ', ') as categories
    FROM trips t
    LEFT JOIN trip_categories tc ON t.id = tc.trip_id
    LEFT JOIN categories c ON tc.category_id = c.id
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
    GROUP BY t.id
    ORDER BY t.id
");
$africaTrips = $stmt3->fetchAll(PDO::FETCH_ASSOC);

echo "Total: " . count($africaTrips) . " voyages\n\n";
foreach ($africaTrips as $trip) {
    echo "ID " . $trip['id'] . " - " . $trip['title'] . "\n";
    echo "  Catégories: " . ($trip['categories'] ?? 'Aucune') . "\n\n";
}

