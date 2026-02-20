<?php

/**
 * Script pour insérer les vols du premier départ de "Louxor j'adore"
 * Départ: 2026-02-21 → 2026-02-28
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripTitle = "Louxor j'adore";
$stmt = $db->prepare("SELECT id, title FROM trips WHERE title = ? LIMIT 1");
$stmt->execute([$tripTitle]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    echo "ERREUR: Voyage '{$tripTitle}' non trouve!\n";
    exit(1);
}

$tripId = $trip['id'];
$departureDate = '2026-02-21';  // Date principale du départ
$returnDate = '2026-02-28';     // Date principale du retour

echo "Voyage trouve: ID {$tripId} - {$trip['title']}\n";
echo "Depart: {$departureDate} → {$returnDate}\n\n";

// ============================================
// MODIFIER LES DONNÉES CI-DESSOUS
// ============================================

// Vols à insérer - Remplacez par vos données
$flights = [
    // Exemple de structure (à remplacer par vos données réelles)
    // [
    //     'departure_airport' => 'CDG',  // Code IATA de l'aéroport de départ
    //     'arrival_airport' => 'LXR',    // Code IATA de l'aéroport d'arrivée (Louxor)
    //     'departure_date' => '2026-02-20',  // Date de départ du vol (souvent la veille)
    //     'arrival_date' => '2026-02-21',    // Date d'arrivée
    //     'departure_time' => '21:15:00',
    //     'arrival_time' => '06:30:00',
    //     'return_departure_date' => '2026-02-28',
    //     'return_arrival_date' => '2026-02-29',  // Souvent le lendemain
    //     'return_departure_time' => '17:20:00',
    //     'return_arrival_time' => '23:45:00',
    //     'airline' => 'Air France',
    //     'price' => 0.00,  // Supplément de prix en euros
    //     'outbound_duration' => '9h15',  // Format: XhYY ou XXhYY
    //     'outbound_stops' => 1,  // Nombre d'escales
    //     'return_duration' => '6h25',
    //     'return_stops' => 1
    // ],
];

// ============================================
// NE PAS MODIFIER CI-DESSOUS
// ============================================

if (empty($flights)) {
    echo "ERREUR: Aucun vol a inserer. Veuillez remplir le tableau \$flights avec les donnees.\n";
    exit(1);
}

// Vérifier si les colonnes optionnelles existent
$columnsCheck = $db->query("SHOW COLUMNS FROM flights");
$columns = $columnsCheck->fetchAll(PDO::FETCH_COLUMN);

$hasOutboundDuration = in_array('outbound_duration', $columns);
$hasOutboundStops = in_array('outbound_stops', $columns);
$hasReturnDuration = in_array('return_duration', $columns);
$hasReturnStops = in_array('return_stops', $columns);
$hasArrivalDate = in_array('arrival_date', $columns);
$hasReturnArrivalDate = in_array('return_arrival_date', $columns);

// Construire la requête INSERT dynamiquement
$insertCols = ['trip_id', 'departure_airport', 'arrival_airport', 'departure_date', 'return_date',
                'departure_time', 'arrival_time', 'return_departure_time', 'return_arrival_time',
                'airline', 'price', 'is_active'];
$insertVals = ['?', '?', '?', '?', '?', '?', '?', '?', '?', '?', '?', '1'];

if ($hasArrivalDate) {
    $insertCols[] = 'arrival_date';
    $insertVals[] = '?';
}
if ($hasReturnArrivalDate) {
    $insertCols[] = 'return_arrival_date';
    $insertVals[] = '?';
}
if ($hasOutboundDuration) {
    $insertCols[] = 'outbound_duration';
    $insertVals[] = '?';
}
if ($hasOutboundStops) {
    $insertCols[] = 'outbound_stops';
    $insertVals[] = '?';
}
if ($hasReturnDuration) {
    $insertCols[] = 'return_duration';
    $insertVals[] = '?';
}
if ($hasReturnStops) {
    $insertCols[] = 'return_stops';
    $insertVals[] = '?';
}

$sql = 'INSERT INTO flights (' . implode(', ', $insertCols) . ') VALUES (' . implode(', ', $insertVals) . ')';
$stmt = $db->prepare($sql);

$db->beginTransaction();
try {
    $inserted = 0;
    
    foreach ($flights as $f) {
        $params = [
            $tripId,
            $f['departure_airport'],
            $f['arrival_airport'],
            $f['departure_date'],
            $returnDate,  // return_date principal du voyage
            $f['departure_time'],
            $f['arrival_time'],
            $f['return_departure_time'],
            $f['return_arrival_time'],
            $f['airline'],
            $f['price']
        ];
        
        if ($hasArrivalDate) {
            $params[] = $f['arrival_date'];
        }
        if ($hasReturnArrivalDate) {
            $params[] = $f['return_arrival_date'];
        }
        if ($hasOutboundDuration) {
            $params[] = $f['outbound_duration'];
        }
        if ($hasOutboundStops) {
            $params[] = $f['outbound_stops'];
        }
        if ($hasReturnDuration) {
            $params[] = $f['return_duration'];
        }
        if ($hasReturnStops) {
            $params[] = $f['return_stops'];
        }
        
        $stmt->execute($params);
        $inserted++;
        
        echo "VOL INSERE: {$f['departure_airport']} → {$f['arrival_airport']} : {$f['departure_date']} {$f['departure_time']} / Retour: {$f['return_departure_time']} (+ {$f['price']} EUR) [{$f['airline']}]\n";
    }
    
    $db->commit();
    
    echo "\n=== RESULTAT ===\n";
    echo "Vols inseres: $inserted\n";
    
} catch (Exception $e) {
    $db->rollBack();
    echo "ERREUR: " . $e->getMessage() . "\n";
    exit(1);
}

?>

