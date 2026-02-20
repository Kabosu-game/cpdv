<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

echo "=== Analyse de la génération des vols ===\n";

// Vérifier les vols créés récemment (aujourd'hui)
$stmt = $db->query("SELECT COUNT(*) as today FROM flights WHERE DATE(created_at) = CURDATE()");
$today = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Vols créés aujourd'hui: {$today['today']}\n";

// Répartition par voyage des vols créés aujourd'hui
$stmt2 = $db->query("SELECT trip_id, COUNT(*) as count FROM flights WHERE DATE(created_at) = CURDATE() GROUP BY trip_id ORDER BY count DESC");
echo "\nVols créés aujourd'hui par voyage:\n";
foreach ($stmt2->fetchAll(PDO::FETCH_ASSOC) as $row) {
    echo "  Trip ID {$row['trip_id']}: {$row['count']} vols\n";
}

// Total des vols actifs
$stmt3 = $db->query("SELECT COUNT(*) as total FROM flights WHERE is_active = 1");
$total = $stmt3->fetch(PDO::FETCH_ASSOC);
echo "\nTotal des vols actifs: {$total['total']}\n";

// Vérifier les voyages pour lesquels on a inséré des prix par ville
$cityPriceTrips = [104, 106, 107, 105, 149]; // Albanie, Finlande, Riga, Balte, Copenhague
echo "\nVols pour les voyages avec prix par ville:\n";
foreach ($cityPriceTrips as $tripId) {
    $stmt4 = $db->prepare("SELECT COUNT(*) as count FROM flights WHERE trip_id = ? AND is_active = 1");
    $stmt4->execute([$tripId]);
    $count = $stmt4->fetch(PDO::FETCH_ASSOC);
    echo "  Trip ID $tripId: {$count['count']} vols\n";
}
