<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$searchTerms = ['pyramides', 'Nil', 'rives'];
$trips = [];

foreach ($searchTerms as $term) {
    $stmt = $db->prepare("SELECT id, title FROM trips WHERE title LIKE ?");
    $stmt->execute(["%{$term}%"]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $trips = array_merge($trips, $results);
}

// Supprimer les doublons
$uniqueTrips = [];
foreach ($trips as $trip) {
    $uniqueTrips[$trip['id']] = $trip;
}

echo "=== VOYAGES TROUVES ===\n";
foreach ($uniqueTrips as $trip) {
    echo "ID: {$trip['id']} - {$trip['title']}\n";
}

?>

