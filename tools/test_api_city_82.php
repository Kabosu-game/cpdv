<?php
// Tester l'API pour une ville spécifique (Paris) pour le voyage 82
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 82;
$departureId = 1127; // Premier départ
$city = 'Paris';

// Récupérer la date de départ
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
    
    echo "=== Test API pour ville spécifique ===\n";
    echo "Voyage: $tripId\n";
    echo "Départ: $departureId\n";
    echo "Ville: $city\n";
    echo "Date départ: $departureDate\n";
    echo "Date -1: $departureDateMinus1\n";
    echo "Date -2: $departureDateMinus2\n\n";
    
    // Mapping ville -> codes aéroports (comme dans l'API)
    $cityToAirports = [
        'Paris' => ['ORY', 'CDG'],
        'Toulouse' => ['TLS'],
        'Nice' => ['NCE'],
        'Genève' => ['GVA'],
        'Bruxelles' => ['BRU'],
        'Bâle-Mulhouse' => ['BSL'],
        'Marseille' => ['MRS'],
        'Lyon' => ['LYS'],
        'Bordeaux' => ['BOD'],
        'Nantes' => ['NTE']
    ];
    
    if (isset($cityToAirports[$city])) {
        $codes = $cityToAirports[$city];
        $placeholders = implode(',', array_fill(0, count($codes), '?'));
        
        echo "Codes aéroports pour $city: " . implode(', ', $codes) . "\n\n";
        
        $stmt = $db->prepare("
            SELECT * FROM flights 
            WHERE trip_id = ? 
            AND (departure_date = ? OR departure_date = ? OR departure_date = ?)
            AND departure_airport IN ($placeholders)
            AND is_active = 1
            ORDER BY price ASC, departure_time ASC
        ");
        $params = array_merge([$tripId, $departureDate, $departureDateMinus1, $departureDateMinus2], $codes);
        $stmt->execute($params);
        $flights = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "=== Vols trouvés ===\n";
        if (count($flights) > 0) {
            echo "Nombre de vols: " . count($flights) . "\n\n";
            foreach ($flights as $i => $flight) {
                echo "Vol " . ($i + 1) . ":\n";
                echo "  Aéroport départ: " . $flight['departure_airport'] . "\n";
                echo "  Date départ: " . $flight['departure_date'] . "\n";
                echo "  Heure départ: " . $flight['departure_time'] . "\n";
                echo "  Prix: " . $flight['price'] . " €\n";
                echo "  Compagnie: " . ($flight['airline'] ?? 'N/A') . "\n";
                echo "\n";
            }
        } else {
            echo "⚠️  AUCUN VOL TROUVÉ !\n\n";
            
            // Vérifier les vols sans filtre de ville
            $stmt2 = $db->prepare("
                SELECT departure_airport, departure_date, COUNT(*) as cnt
                FROM flights 
                WHERE trip_id = ? 
                AND (departure_date = ? OR departure_date = ? OR departure_date = ?)
                AND is_active = 1
                GROUP BY departure_airport, departure_date
            ");
            $stmt2->execute([$tripId, $departureDate, $departureDateMinus1, $departureDateMinus2]);
            $allFlights = $stmt2->fetchAll(PDO::FETCH_ASSOC);
            
            echo "Vols sans filtre de ville:\n";
            foreach ($allFlights as $f) {
                echo "  " . $f['departure_airport'] . " - " . $f['departure_date'] . " - " . $f['cnt'] . " vols\n";
            }
        }
    } else {
        echo "⚠️  Ville non reconnue dans le mapping\n";
    }
}

