<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$trips = [76, 80];

foreach ($trips as $tripId) {
    echo "=== Voyage ID $tripId ===\n";
    
    // Récupérer tous les départs
    $stmt = $db->prepare("SELECT id, departure_date FROM trip_departures WHERE trip_id = ? AND is_active = 1 ORDER BY departure_date ASC");
    $stmt->execute([$tripId]);
    $departures = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Départs: " . count($departures) . "\n\n";
    
    $departuresWithoutFlights = [];
    
    foreach ($departures as $dep) {
        $departureDate = $dep['departure_date'];
        $dateObj = new DateTime($departureDate);
        $dateObj->modify('-1 day');
        $departureDateMinus1 = $dateObj->format('Y-m-d');
        $dateObj->modify('-1 day');
        $departureDateMinus2 = $dateObj->format('Y-m-d');
        
        // Vérifier les vols pour ce départ (comme l'API)
        $stmt2 = $db->prepare("
            SELECT COUNT(*) as cnt
            FROM flights 
            WHERE trip_id = ? 
            AND (departure_date = ? OR departure_date = ? OR departure_date = ?)
            AND is_active = 1
        ");
        $stmt2->execute([$tripId, $departureDate, $departureDateMinus1, $departureDateMinus2]);
        $count = $stmt2->fetch(PDO::FETCH_ASSOC);
        
        if ($count['cnt'] == 0) {
            $departuresWithoutFlights[] = $dep;
            echo "  ⚠️  Départ ID " . $dep['id'] . " (" . $dep['departure_date'] . ") : AUCUN VOL\n";
        } else {
            echo "  ✅ Départ ID " . $dep['id'] . " (" . $dep['departure_date'] . ") : " . $count['cnt'] . " vols\n";
        }
    }
    
    if (count($departuresWithoutFlights) > 0) {
        echo "\n⚠️  " . count($departuresWithoutFlights) . " départs sans vols !\n";
    } else {
        echo "\n✅ Tous les départs ont des vols\n";
    }
    
    echo "\n";
}

