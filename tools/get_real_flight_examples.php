<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

echo "=== Exemples de vrais vols par ville ===\n";

$cities = ['CDG', 'LYS', 'MRS', 'TLS', 'NCE', 'BOD', 'NTE', 'BRU', 'GVA', 'BSL'];

foreach ($cities as $city) {
    echo "\n--- $city ---\n";
    $stmt = $db->prepare("SELECT departure_airport, arrival_airport, airline, flight_number, departure_time, arrival_time, outbound_duration, outbound_stops 
                         FROM flights WHERE departure_airport = ? AND airline != 'Mixed' LIMIT 3");
    $stmt->execute([$city]);
    
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $flight) {
        echo "  {$flight['departure_airport']} → {$flight['arrival_airport']} | {$flight['airline']} | {$flight['flight_number']} | {$flight['departure_time']}→{$flight['arrival_time']} | {$flight['outbound_duration']} ({$flight['outbound_stops']} escale(s))\n";
    }
}
