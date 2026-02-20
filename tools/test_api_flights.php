<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

// Simuler l'appel API /api/flights?trip_id=104&departure_id=1446
$_GET['trip_id'] = 104;
$_GET['departure_id'] = 1446;
$_GET['airport'] = '';

$tripId = $_GET['trip_id'];
$departureId = $_GET['departure_id'];

$db = Database::getInstance()->getConnection();

// Ordre de tri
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
    'Bâle-Mulhouse' => 10,
    'Bâle-Mûlhouse' => 10
];

// Vérifier si des vols existent
$stmt = $db->prepare("SELECT departure_date FROM trip_departures WHERE id = ?");
$stmt->execute([$departureId]);
$departure = $stmt->fetch();
$departureDate = $departure ? $departure['departure_date'] : null;

echo "Departure date: $departureDate\n";

$stmt = $db->prepare("SELECT COUNT(*) as cnt FROM flights WHERE trip_id = ? AND is_active = 1");
$stmt->execute([$tripId]);
$flightCount = $stmt->fetch()['cnt'];
echo "Vols actifs pour trip_id=$tripId: $flightCount\n";

// Tester le fallback city_prices
$stmt = $db->prepare("SELECT city_name, total_price FROM trip_departure_city_prices WHERE trip_id = ? AND trip_departure_id = ? AND is_active = 1 ORDER BY total_price ASC, city_name ASC");
$stmt->execute([$tripId, $departureId]);
$cityRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "City prices trouvés: " . count($cityRows) . "\n";

if (!empty($cityRows)) {
    $airports = [];
    foreach ($cityRows as $row) {
        $cityName = $row['city_name'] ?? '';
        if ($cityName === '') continue;
        $totalPrice = floatval($row['total_price'] ?? 0);
        $airports[] = [
            'type' => 'city',
            'name' => $cityName,
            'value' => $cityName,
            'codes' => [],
            'price' => $totalPrice,
            'available' => true,
            'sort_order' => $cityOrder[$cityName] ?? 999
        ];
    }
    
    usort($airports, function($a, $b) {
        return $a['sort_order'] - $b['sort_order'];
    });
    
    echo "\nJSON output:\n";
    echo json_encode($airports, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
