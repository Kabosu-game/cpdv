<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Mapping des aéroports de départ vers destinations réalistes pour les voyages européens
$airportMapping = [
    'CDG' => ['RIX', 'HEL', 'ARN', 'CPH', 'OSL', 'VNO', 'TLL', 'RVR'],
    'LYS' => ['RIX', 'HEL', 'ARN', 'CPH', 'OSL', 'VNO', 'TLL', 'RVR'],
    'MRS' => ['RIX', 'HEL', 'ARN', 'CPH', 'OSL', 'VNO', 'TLL', 'RVR'],
    'TLS' => ['RIX', 'HEL', 'ARN', 'CPH', 'OSL', 'VNO', 'TLL', 'RVR'],
    'NCE' => ['RIX', 'HEL', 'ARN', 'CPH', 'OSL', 'VNO', 'TLL', 'RVR'],
    'BOD' => ['RIX', 'HEL', 'ARN', 'CPH', 'OSL', 'VNO', 'TLL', 'RVR'],
    'NTE' => ['RIX', 'HEL', 'ARN', 'CPH', 'OSL', 'VNO', 'TLL', 'RVR'],
    'BRU' => ['RIX', 'HEL', 'ARN', 'CPH', 'OSL', 'VNO', 'TLL', 'RVR'],
    'GVA' => ['RIX', 'HEL', 'ARN', 'CPH', 'OSL', 'VNO', 'TLL', 'RVR'],
    'BSL' => ['RIX', 'HEL', 'ARN', 'CPH', 'OSL', 'VNO', 'TLL', 'RVR'],
];

// Compagnies aériennes européennes réalistes
$airlines = ['Air France', 'Lufthansa', 'Swiss', 'British Airways', 'Brussels Airlines', 'KLM', 'SAS', 'Finnair', 'LOT', 'Austrian Airlines'];

// Générateur de numéros de vol réalistes
function generateFlightNumber($airline) {
    $prefixes = [
        'Air France' => 'AF',
        'Lufthansa' => 'LH',
        'Swiss' => 'LX',
        'British Airways' => 'BA',
        'Brussels Airlines' => 'SN',
        'KLM' => 'KL',
        'SAS' => 'SK',
        'Finnair' => 'AY',
        'LOT' => 'LO',
        'Austrian Airlines' => 'OS'
    ];
    
    $prefix = $prefixes[$airline] ?? 'XX';
    $number = rand(1000, 9999);
    return $prefix . $number;
}

// Récupérer tous les vols avec compagnie "Mixed"
$stmt = $db->query("SELECT * FROM flights WHERE airline = 'Mixed' AND is_active = 1");
$mixedFlights = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Traitement de " . count($mixedFlights) . " vols 'Mixed'...\n";

$updated = 0;
foreach ($mixedFlights as $flight) {
    $depAirport = $flight['departure_airport'];
    
    // Si l'aéroport de départ est dans notre mapping, choisir une destination réaliste
    if (isset($airportMapping[$depAirport])) {
        $destinations = $airportMapping[$depAirport];
        $arrivalAirport = $destinations[array_rand($destinations)];
    } else {
        // Sinon, utiliser une destination par défaut
        $arrivalAirport = 'RIX'; // Riga comme destination par défaut
    }
    
    // Choisir une compagnie aléatoire
    $airline = $airlines[array_rand($airlines)];
    $flightNumber = generateFlightNumber($airline);
    
    // Mettre à jour le vol
    $updateStmt = $db->prepare("UPDATE flights SET 
        departure_airport = ?, 
        arrival_airport = ?, 
        airline = ?, 
        flight_number = ? 
        WHERE id = ?");
    
    $updateStmt->execute([$depAirport, $arrivalAirport, $airline, $flightNumber, $flight['id']]);
    $updated++;
    
    if ($updated % 100 == 0) {
        echo "$updated vols mis à jour...\n";
    }
}

echo "\nTerminé: $updated vols mis à jour avec de vraies compagnies aériennes.\n";
