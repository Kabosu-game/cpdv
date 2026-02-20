<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

echo "=== Vérification des vols mis à jour ===\n";

$stmt = $db->query("SELECT DISTINCT airline, COUNT(*) as count FROM flights WHERE is_active = 1 GROUP BY airline ORDER BY count DESC");
echo "\nRépartition des compagnies:\n";
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    echo "  {$row['airline']}: {$row['count']} vols\n";
}

echo "\n=== Exemples de vols mis à jour ===\n";
$stmt2 = $db->prepare("SELECT departure_airport, arrival_airport, airline, flight_number, departure_time, arrival_time 
                     FROM flights WHERE airline != 'Mixed' ORDER BY RAND() LIMIT 10");
$stmt2->execute();

foreach ($stmt2->fetchAll(PDO::FETCH_ASSOC) as $flight) {
    echo "  {$flight['departure_airport']} → {$flight['arrival_airport']} | {$flight['airline']} {$flight['flight_number']} | {$flight['departure_time']}→{$flight['arrival_time']}\n";
}
