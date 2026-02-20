<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 76;
$departureId = 2015; // Premier départ créé

// Simuler exactement ce que fait l'API
$stmt = $db->prepare("SELECT departure_date FROM trip_departures WHERE id = ?");
$stmt->execute([$departureId]);
$departure = $stmt->fetch();

if ($departure) {
    $departureDate = $departure['departure_date'];
    $dateObj = new DateTime($departureDate);
    $dateObj->modify('-1 day');
    $departureDateMinus1 = $dateObj->format('Y-m-d');
    $dateObj->modify('-1 day');
    $departureDateMinus2 = $dateObj->format('Y-m-d');
    
    echo "=== Test API pour voyage $tripId, départ $departureId ===\n";
    echo "Date départ: $departureDate\n";
    echo "Date -1: $departureDateMinus1\n";
    echo "Date -2: $departureDateMinus2\n\n";
    
    // Récupérer les aéroports (comme l'API le fait)
    $stmt = $db->prepare("
        SELECT 
            departure_airport,
            MIN(price) as min_price
        FROM flights 
        WHERE trip_id = ? 
        AND (departure_date = ? OR departure_date = ? OR departure_date = ?)
        AND is_active = 1
        GROUP BY departure_airport
    ");
    $stmt->execute([$tripId, $departureDate, $departureDateMinus1, $departureDateMinus2]);
    $airportsData = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "=== Résultat API (aéroports) ===\n";
    if (count($airportsData) > 0) {
        foreach ($airportsData as $airport) {
            echo "  " . $airport['departure_airport'] . " - Prix min: " . $airport['min_price'] . " €\n";
        }
    } else {
        echo "  ⚠️  AUCUN AÉROPORT TROUVÉ !\n";
        
        // Vérifier les vols bruts
        $stmt2 = $db->prepare("
            SELECT departure_airport, departure_date, price
            FROM flights 
            WHERE trip_id = ? 
            AND (departure_date = ? OR departure_date = ? OR departure_date = ?)
            AND is_active = 1
            LIMIT 10
        ");
        $stmt2->execute([$tripId, $departureDate, $departureDateMinus1, $departureDateMinus2]);
        $rawFlights = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        
        echo "\n  Vols bruts trouvés: " . count($rawFlights) . "\n";
        foreach ($rawFlights as $f) {
            echo "    " . $f['departure_airport'] . " - " . $f['departure_date'] . " - " . $f['price'] . " €\n";
        }
    }
} else {
    echo "Départ non trouvé\n";
}

