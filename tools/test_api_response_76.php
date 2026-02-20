<?php
// Simuler exactement ce que l'API retourne
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 76;
$departureId = 2015;

// Récupérer la date de départ
$stmt = $db->prepare("SELECT departure_date, price FROM trip_departures WHERE id = ?");
$stmt->execute([$departureId]);
$departure = $stmt->fetch();

if ($departure) {
    $departureDate = $departure['departure_date'];
    $basePrice = floatval($departure['price']);
    
    $dateObj = new DateTime($departureDate);
    $dateObj->modify('-1 day');
    $departureDateMinus1 = $dateObj->format('Y-m-d');
    $dateObj->modify('-1 day');
    $departureDateMinus2 = $dateObj->format('Y-m-d');
    
    // Récupérer les aéroports (comme l'API)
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
    
    echo "=== Réponse API (JSON) ===\n";
    echo json_encode($airports, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    echo "\n\n";
    echo "Nombre de villes retournées: " . count($airports) . "\n";
}

