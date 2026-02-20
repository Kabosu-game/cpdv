<?php
// Tester l'API pour Marseille pour le voyage 82
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 82;
$departureId = 1127;
$city = 'Marseille';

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
    
    // Mapping ville -> codes aéroports (comme dans l'API corrigée)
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
        
        echo "=== Test API pour $city ===\n";
        echo "Codes aéroports: " . implode(', ', $codes) . "\n";
        echo "Date départ: $departureDate\n";
        echo "Date -1: $departureDateMinus1\n\n";
        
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
        
        echo "=== Résultat ===\n";
        if (count($flights) > 0) {
            echo "✅ " . count($flights) . " vols trouvés\n";
            foreach ($flights as $i => $flight) {
                echo "  Vol " . ($i + 1) . ": " . $flight['departure_airport'] . " - " . $flight['departure_date'] . " " . $flight['departure_time'] . " - " . $flight['price'] . " €\n";
            }
        } else {
            echo "⚠️  AUCUN VOL TROUVÉ\n";
        }
    }
}

