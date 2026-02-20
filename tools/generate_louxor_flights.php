<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 150; // Louxor j'adore
$arrivalAirport = 'LXR'; // Louxor

// Récupérer les colonnes disponibles dans la table flights
$columns = $db->query("SHOW COLUMNS FROM flights")->fetchAll(PDO::FETCH_COLUMN);

// Récupérer tous les départs pour ce voyage
$stmt = $db->prepare("SELECT id, departure_date, return_date FROM trip_departures WHERE trip_id = ? AND is_active = 1 ORDER BY departure_date ASC");
$stmt->execute([$tripId]);
$departures = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($departures)) {
    die("Aucun départ trouvé pour ce voyage\n");
}

echo "=== Génération des vols pour " . count($departures) . " départs ===\n";
echo "Voyage: Louxor j'adore (ID: $tripId)\n";
echo "Aéroport d'arrivée: $arrivalAirport\n\n";

$totalInserted = 0;

foreach ($departures as $departure) {
    $departureId = $departure['id'];
    $departureDate = new DateTime($departure['departure_date']);
    $returnDate = new DateTime($departure['return_date']);
    
    // Date de départ du vol (généralement la veille)
    $flightDepartureDate = clone $departureDate;
    $flightDepartureDate->modify('-1 day');
    
    // Date d'arrivée du vol (jour du départ)
    $flightArrivalDate = clone $departureDate;
    
    // Date de départ retour (jour du retour)
    $flightReturnDepartureDate = clone $returnDate;
    
    // Date d'arrivée retour (généralement le lendemain)
    $flightReturnArrivalDate = clone $returnDate;
    $flightReturnArrivalDate->modify('+1 day');
    
    $flights = [];
    
    // ===== PARIS (CDG) - 2 vols =====
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'CDG',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '21:15:00',
        'arrival_time' => '06:30:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '17:20:00',
        'return_arrival_time' => '22:45:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '11h15',
        'outbound_stops' => 1,
        'return_duration' => '9h25',
        'return_stops' => 1
    ];
    
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'CDG',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '14:30:00',
        'arrival_time' => '22:15:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '12:00:00',
        'return_arrival_time' => '18:30:00',
        'airline' => 'EgyptAir',
        'price' => 120.00,
        'outbound_duration' => '11h45',
        'outbound_stops' => 1,
        'return_duration' => '10h30',
        'return_stops' => 1
    ];
    
    // ===== BRUXELLES (BRU) - 1 vol =====
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'BRU',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '20:45:00',
        'arrival_time' => '07:15:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '23:30:00',
        'airline' => 'Brussels Airlines',
        'price' => 0.00,
        'outbound_duration' => '12h30',
        'outbound_stops' => 1,
        'return_duration' => '9h30',
        'return_stops' => 1
    ];
    
    // ===== MARSEILLE (MRS) - 2 vols =====
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'MRS',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '06:30:00',
        'arrival_time' => '18:45:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '09:20:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '10h15',
        'outbound_stops' => 1,
        'return_duration' => '11h20',
        'return_stops' => 1
    ];
    
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'MRS',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '13:20:00',
        'arrival_time' => '01:30:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '06:45:00',
        'airline' => 'EgyptAir',
        'price' => 150.00,
        'outbound_duration' => '12h10',
        'outbound_stops' => 2,
        'return_duration' => '13h30',
        'return_stops' => 1
    ];
    
    // ===== TOULOUSE (TLS) - 2 vols =====
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'TLS',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '06:15:00',
        'arrival_time' => '19:20:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '10:15:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '11h05',
        'outbound_stops' => 1,
        'return_duration' => '12h15',
        'return_stops' => 1
    ];
    
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'TLS',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '06:15:00',
        'arrival_time' => '19:20:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '15:45:00',
        'airline' => 'Air France',
        'price' => 85.00,
        'outbound_duration' => '11h05',
        'outbound_stops' => 1,
        'return_duration' => '17h45',
        'return_stops' => 2
    ];
    
    // ===== BORDEAUX (BOD) - 1 vol =====
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'BOD',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '06:00:00',
        'arrival_time' => '18:30:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '10:50:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '10h30',
        'outbound_stops' => 1,
        'return_duration' => '12h50',
        'return_stops' => 1
    ];
    
    // ===== NANTES (NTE) - 1 vol =====
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NTE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '06:05:00',
        'arrival_time' => '19:15:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '17:30:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '11h10',
        'outbound_stops' => 1,
        'return_duration' => '19h30',
        'return_stops' => 2
    ];
    
    // ===== LYON (LYS) - 1 vol =====
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'LYS',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '08:15:00',
        'arrival_time' => '20:45:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '12:30:00',
        'airline' => 'EgyptAir',
        'price' => 0.00,
        'outbound_duration' => '12h30',
        'outbound_stops' => 2,
        'return_duration' => '19h15',
        'return_stops' => 2
    ];
    
    // ===== NICE (NCE) - 1 vol =====
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NCE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '15:00:00',
        'arrival_time' => '01:15:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '11:20:00',
        'airline' => 'EgyptAir',
        'price' => 0.00,
        'outbound_duration' => '10h15',
        'outbound_stops' => 1,
        'return_duration' => '18h05',
        'return_stops' => 2
    ];
    
    // Construire dynamiquement la requête INSERT
    $insertColumns = [];
    $insertValues = [];
    $placeholders = [];
    
    foreach ($flights as $flight) {
        $cols = [];
        $vals = [];
        $phs = [];
        
        foreach ($columns as $col) {
            if (array_key_exists($col, $flight)) {
                $cols[] = $col;
                $vals[] = $flight[$col];
                $phs[] = '?';
            }
        }
        
        if (in_array('is_active', $columns) && !isset($flight['is_active'])) {
            $cols[] = 'is_active';
            $vals[] = 1;
            $phs[] = '?';
        }
        
        if (in_array('created_at', $columns) && !isset($flight['created_at'])) {
            $cols[] = 'created_at';
            $vals[] = date('Y-m-d H:i:s');
            $phs[] = '?';
        }
        
        $insertColumns = $cols;
        $insertValues[] = $vals;
        $placeholders[] = '(' . implode(', ', $phs) . ')';
    }
    
    if (empty($insertColumns)) {
        echo "  ⚠️  Aucune colonne valide pour le départ ID $departureId\n";
        continue;
    }
    
    $sql = "INSERT INTO flights (" . implode(', ', $insertColumns) . ") VALUES " . implode(', ', $placeholders);
    
    try {
        $stmt = $db->prepare($sql);
        
        $flatValues = [];
        foreach ($insertValues as $vals) {
            foreach ($vals as $val) {
                $flatValues[] = $val;
            }
        }
        
        $stmt->execute($flatValues);
        
        $count = count($flights);
        $totalInserted += $count;
        echo "✅ Départ " . $departureDate->format('d/m/Y') . " → " . $returnDate->format('d/m/Y') . " (ID: $departureId) : $count vols insérés\n";
        
    } catch (PDOException $e) {
        echo "❌ Erreur pour le départ ID $departureId : " . $e->getMessage() . "\n";
    }
}

echo "\n=== RÉSUMÉ ===\n";
echo "Total de vols insérés : $totalInserted\n";
echo "Villes couvertes : Paris (CDG), Bruxelles (BRU), Marseille (MRS), Toulouse (TLS), Bordeaux (BOD), Nantes (NTE), Lyon (LYS), Nice (NCE)\n";

