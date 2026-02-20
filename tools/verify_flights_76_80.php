<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$trips = [76, 80];

foreach ($trips as $tripId) {
    echo "=== Voyage ID $tripId ===\n";
    
    // Vérifier les départs
    $stmt = $db->prepare("SELECT id, departure_date, return_date FROM trip_departures WHERE trip_id = ? AND is_active = 1 ORDER BY departure_date ASC");
    $stmt->execute([$tripId]);
    $departures = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Départs actifs: " . count($departures) . "\n";
    
    if (count($departures) > 0) {
        $firstDep = $departures[0];
        echo "Premier départ: ID " . $firstDep['id'] . " - " . $firstDep['departure_date'] . "\n";
        
        // Vérifier les vols pour ce voyage
        $stmt2 = $db->prepare("SELECT COUNT(*) as cnt FROM flights WHERE trip_id = ? AND is_active = 1");
        $stmt2->execute([$tripId]);
        $allFlights = $stmt2->fetch(PDO::FETCH_ASSOC);
        echo "Vols totaux pour ce voyage: " . $allFlights['cnt'] . "\n";
        
        // Vérifier les vols pour le premier départ spécifiquement
        $departureDate = new DateTime($firstDep['departure_date']);
        $flightDate = clone $departureDate;
        $flightDate->modify('-1 day');
        
        $stmt3 = $db->prepare("
            SELECT COUNT(*) as cnt, departure_airport 
            FROM flights 
            WHERE trip_id = ? 
            AND trip_departure_id = ?
            AND is_active = 1
            GROUP BY departure_airport
        ");
        $stmt3->execute([$tripId, $firstDep['id']]);
        $flightsByAirport = $stmt3->fetchAll(PDO::FETCH_ASSOC);
        
        echo "Vols pour le premier départ (ID " . $firstDep['id'] . "):\n";
        if (count($flightsByAirport) > 0) {
            foreach ($flightsByAirport as $f) {
                echo "  - " . $f['departure_airport'] . ": " . $f['cnt'] . " vols\n";
            }
        } else {
            echo "  ⚠️  AUCUN VOL TROUVÉ pour ce départ !\n";
            
            // Vérifier si des vols existent avec la date de départ
            $stmt4 = $db->prepare("
                SELECT COUNT(*) as cnt 
                FROM flights 
                WHERE trip_id = ? 
                AND departure_date = ?
                AND is_active = 1
            ");
            $stmt4->execute([$tripId, $flightDate->format('Y-m-d')]);
            $flightsByDate = $stmt4->fetch(PDO::FETCH_ASSOC);
            echo "  Vols avec date " . $flightDate->format('Y-m-d') . ": " . $flightsByDate['cnt'] . "\n";
        }
    }
    
    echo "\n";
}

