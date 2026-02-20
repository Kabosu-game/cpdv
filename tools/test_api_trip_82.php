<?php
// Simuler exactement ce que l'API retourne pour le voyage 82
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 82;

// Récupérer le premier départ
$stmt = $db->prepare("SELECT id, departure_date, price FROM trip_departures WHERE trip_id = ? AND is_active = 1 ORDER BY departure_date ASC LIMIT 1");
$stmt->execute([$tripId]);
$departure = $stmt->fetch();

if ($departure) {
    $departureId = $departure['id'];
    $departureDate = $departure['departure_date'];
    $basePrice = floatval($departure['price']);
    
    echo "=== Test API pour voyage $tripId ===\n";
    echo "Départ ID: $departureId\n";
    echo "Date départ: $departureDate\n";
    echo "Prix de base: $basePrice €\n\n";
    
    $dateObj = new DateTime($departureDate);
    $dateObj->modify('-1 day');
    $departureDateMinus1 = $dateObj->format('Y-m-d');
    $dateObj->modify('-1 day');
    $departureDateMinus2 = $dateObj->format('Y-m-d');
    
    echo "Dates recherchées:\n";
    echo "  - Date départ: $departureDate\n";
    echo "  - Date -1 jour: $departureDateMinus1\n";
    echo "  - Date -2 jours: $departureDateMinus2\n\n";
    
    // Récupérer les aéroports (comme l'API)
    $stmt = $db->prepare("
        SELECT 
            departure_airport,
            MIN(price) as min_price,
            COUNT(*) as flight_count
        FROM flights 
        WHERE trip_id = ? 
        AND (departure_date = ? OR departure_date = ? OR departure_date = ?)
        AND is_active = 1
        GROUP BY departure_airport
    ");
    $stmt->execute([$tripId, $departureDate, $departureDateMinus1, $departureDateMinus2]);
    $airportsData = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "=== Aéroports trouvés ===\n";
    if (count($airportsData) > 0) {
        foreach ($airportsData as $airport) {
            echo "  " . $airport['departure_airport'] . " - Prix min: " . $airport['min_price'] . " € - " . $airport['flight_count'] . " vols\n";
        }
    } else {
        echo "  ⚠️  AUCUN AÉROPORT TROUVÉ !\n";
        
        // Vérifier les vols bruts
        $stmt2 = $db->prepare("
            SELECT departure_airport, departure_date, price, is_active
            FROM flights 
            WHERE trip_id = ? 
            AND (departure_date = ? OR departure_date = ? OR departure_date = ?)
            LIMIT 10
        ");
        $stmt2->execute([$tripId, $departureDate, $departureDateMinus1, $departureDateMinus2]);
        $rawFlights = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        
        echo "\n  Vols bruts trouvés: " . count($rawFlights) . "\n";
        foreach ($rawFlights as $f) {
            $active = $f['is_active'] ? 'ACTIF' : 'INACTIF';
            echo "    " . $f['departure_airport'] . " - " . $f['departure_date'] . " - " . $f['price'] . " € ($active)\n";
        }
        
        // Vérifier tous les vols pour ce voyage
        $stmt3 = $db->prepare("
            SELECT departure_airport, departure_date, COUNT(*) as cnt
            FROM flights 
            WHERE trip_id = ?
            GROUP BY departure_airport, departure_date
            ORDER BY departure_date ASC
            LIMIT 20
        ");
        $stmt3->execute([$tripId]);
        $allFlights = $stmt3->fetchAll(PDO::FETCH_ASSOC);
        
        echo "\n  Tous les vols pour ce voyage (échantillon):\n";
        foreach ($allFlights as $f) {
            echo "    " . $f['departure_airport'] . " - " . $f['departure_date'] . " - " . $f['cnt'] . " vols\n";
        }
    }
    
    // Simuler la réponse API complète
    if (count($airportsData) > 0) {
        $cityOrder = [
            'Paris' => 1,
            'Marseille' => 2,
            'Toulouse' => 3,
            'Nice' => 4,
            'Lyon' => 5,
            'Nantes' => 6,
            'Bordeaux' => 7,
            'Genève' => 8,
            'Bruxelles' => 9,
            'Bâle-Mulhouse' => 10
        ];
        
        $airportToCity = [
            'ORY' => 'Paris',
            'CDG' => 'Paris',
            'TLS' => 'Toulouse',
            'NCE' => 'Nice',
            'GVA' => 'Genève',
            'BRU' => 'Bruxelles',
            'BSL' => 'Bâle-Mulhouse',
            'MRS' => 'Marseille',
            'LYS' => 'Lyon',
            'BOD' => 'Bordeaux',
            'NTE' => 'Nantes'
        ];
        
        $citiesData = [];
        foreach ($airportsData as $airportData) {
            $airportCode = $airportData['departure_airport'];
            $minPrice = floatval($airportData['min_price']);
            $cityName = $airportToCity[$airportCode] ?? $airportCode;
            
            if (!isset($citiesData[$cityName])) {
                $citiesData[$cityName] = ['min_price' => $minPrice, 'codes' => []];
            } else {
                $citiesData[$cityName]['min_price'] = min($citiesData[$cityName]['min_price'], $minPrice);
            }
            $citiesData[$cityName]['codes'][] = $airportCode;
        }
        
        $airports = [];
        foreach ($citiesData as $cityName => $data) {
            $totalPrice = $basePrice + $data['min_price'];
            $airports[] = [
                'type' => 'city',
                'name' => $cityName,
                'value' => $cityName,
                'codes' => $data['codes'],
                'price' => $totalPrice,
                'available' => true,
                'sort_order' => $cityOrder[$cityName] ?? 999
            ];
        }
        
        usort($airports, function($a, $b) {
            return $a['sort_order'] - $b['sort_order'];
        });
        
        echo "\n=== Réponse API (JSON) ===\n";
        echo json_encode($airports, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        echo "\n\nNombre de villes: " . count($airports) . "\n";
    }
}

