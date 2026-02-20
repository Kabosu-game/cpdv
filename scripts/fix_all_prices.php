<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$departureDate = '2026-07-04';
$basePrice = 1645;

// Prix totaux attendus par ville
$cityTotals = [
    'Paris' => 1645,      // supplément min = 0
    'Toulouse' => 1935,   // supplément min = 290
    'Nice' => 1940,       // supplément min = 295
    'Genève' => 1995,     // supplément min = 350
    'Bruxelles' => 2005,  // supplément min = 360
];

// Mapping ville -> aéroports
$cityAirports = [
    'Toulouse' => ['TLS'],
    'Nice' => ['NCE'],
    'Genève' => ['GVA'],
    'Bruxelles' => ['BRU'],
];

foreach ($cityAirports as $city => $airports) {
    $minSupplement = $cityTotals[$city] - $basePrice;
    
    foreach ($airports as $airport) {
        // Récupérer le prix minimum actuel pour calculer l'offset
        $stmt = $db->prepare("SELECT MIN(price) as min_price FROM flights WHERE trip_id = ? AND departure_date = ? AND departure_airport = ?");
        $stmt->execute([$tripId, $departureDate, $airport]);
        $row = $stmt->fetch();
        $currentMin = floatval($row['min_price'] ?? 0);
        
        // Calculer l'offset à ajouter
        $offset = $minSupplement - $currentMin;
        
        if ($offset != 0) {
            $stmt = $db->prepare("UPDATE flights SET price = price + ? WHERE trip_id = ? AND departure_date = ? AND departure_airport = ?");
            $stmt->execute([$offset, $tripId, $departureDate, $airport]);
            echo "$city ($airport): ajout offset $offset € (min actuel: $currentMin → nouveau min: $minSupplement)\n";
        } else {
            echo "$city ($airport): OK (min = $minSupplement €)\n";
        }
    }
}

echo "\n=== Vérification ===\n";
$stmt = $db->prepare("
    SELECT departure_airport, MIN(price) as min_supplement 
    FROM flights 
    WHERE trip_id = ? AND departure_date = ? 
    GROUP BY departure_airport 
    ORDER BY min_supplement
");
$stmt->execute([$tripId, $departureDate]);
foreach ($stmt->fetchAll() as $r) {
    $total = $basePrice + floatval($r['min_supplement']);
    echo sprintf("%s: supplément min %.0f € → total %.0f €\n", $r['departure_airport'], $r['min_supplement'], $total);
}
