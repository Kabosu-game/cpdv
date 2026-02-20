<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 76;

// Récupérer le premier départ
$stmt = $db->prepare("SELECT id, departure_date, return_date FROM trip_departures WHERE trip_id = ? AND is_active = 1 ORDER BY departure_date ASC LIMIT 1");
$stmt->execute([$tripId]);
$departure = $stmt->fetch(PDO::FETCH_ASSOC);

if ($departure) {
    echo "=== Premier départ ===\n";
    echo "ID: " . $departure['id'] . "\n";
    echo "Date départ: " . $departure['departure_date'] . "\n";
    
    $departureDate = $departure['departure_date'];
    $dateObj = new DateTime($departureDate);
    $dateObj->modify('-1 day');
    $departureDateMinus1 = $dateObj->format('Y-m-d');
    $dateObj->modify('-1 day');
    $departureDateMinus2 = $dateObj->format('Y-m-d');
    
    echo "Date départ -1 jour: $departureDateMinus1\n";
    echo "Date départ -2 jours: $departureDateMinus2\n\n";
    
    // Vérifier les vols avec ces dates (comme l'API)
    $stmt2 = $db->prepare("
        SELECT COUNT(*) as cnt, departure_airport
        FROM flights 
        WHERE trip_id = ? 
        AND (departure_date = ? OR departure_date = ? OR departure_date = ?)
        AND is_active = 1
        GROUP BY departure_airport
    ");
    $stmt2->execute([$tripId, $departureDate, $departureDateMinus1, $departureDateMinus2]);
    $flights = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    
    echo "=== Vols trouvés par l'API ===\n";
    if (count($flights) > 0) {
        foreach ($flights as $f) {
            echo "  " . $f['departure_airport'] . ": " . $f['cnt'] . " vols\n";
        }
    } else {
        echo "  ⚠️  AUCUN VOL TROUVÉ avec ces dates !\n";
        
        // Vérifier quels vols existent pour ce voyage
        $stmt3 = $db->prepare("
            SELECT departure_date, departure_airport, COUNT(*) as cnt
            FROM flights 
            WHERE trip_id = ? AND is_active = 1
            GROUP BY departure_date, departure_airport
            ORDER BY departure_date ASC
            LIMIT 10
        ");
        $stmt3->execute([$tripId]);
        $allFlights = $stmt3->fetchAll(PDO::FETCH_ASSOC);
        
        echo "\n  Vols existants pour ce voyage:\n";
        foreach ($allFlights as $f) {
            echo "    Date: " . $f['departure_date'] . " - " . $f['departure_airport'] . ": " . $f['cnt'] . " vols\n";
        }
    }
} else {
    echo "Aucun départ trouvé\n";
}

