<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

echo "=== Analyse des vols 'Mixed' avant remplacement ===\n";

// Compter par voyage
$stmt = $db->query("SELECT trip_id, COUNT(*) as count FROM flights WHERE airline = 'Mixed' GROUP BY trip_id ORDER BY count DESC LIMIT 10");
echo "\nTop 10 des voyages avec le plus de vols 'Mixed':\n";
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    echo "  Trip ID {$row['trip_id']}: {$row['count']} vols\n";
}

// Compter par aéroport de départ
$stmt2 = $db->query("SELECT departure_airport, COUNT(*) as count FROM flights WHERE airline = 'Mixed' GROUP BY departure_airport ORDER BY count DESC");
echo "\nRépartition par aéroport de départ:\n";
foreach ($stmt2->fetchAll(PDO::FETCH_ASSOC) as $row) {
    echo "  {$row['departure_airport']}: {$row['count']} vols\n";
}

// Total des vols dans la base
$stmt3 = $db->query("SELECT COUNT(*) as total FROM flights");
$total = $stmt3->fetch(PDO::FETCH_ASSOC);
echo "\nTotal des vols dans la base: {$total['total']}\n";

// Pourcentage de vols 'Mixed'
$stmt4 = $db->query("SELECT COUNT(*) as mixed FROM flights WHERE airline = 'Mixed'");
$mixed = $stmt4->fetch(PDO::FETCH_ASSOC);
$percentage = ($mixed['mixed'] / $total['total']) * 100;
echo "Vols 'Mixed': {$mixed['mixed']} (" . round($percentage, 1) . "%)\n";
