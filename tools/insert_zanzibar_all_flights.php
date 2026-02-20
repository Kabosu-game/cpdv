<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 87; // Zanzibar, welcome to paradise !
$arrivalAirport = 'ZNZ'; // Zanzibar

// Récupérer tous les départs pour ce voyage
$stmt = $db->prepare("SELECT id, departure_date, return_date FROM trip_departures WHERE trip_id = ? AND is_active = 1 ORDER BY departure_date ASC");
$stmt->execute([$tripId]);
$departures = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($departures)) {
    die("Aucun départ trouvé pour ce voyage\n");
}

echo "=== Génération des vols pour " . count($departures) . " départs ===\n\n";

// Récupérer les colonnes disponibles dans la table flights
$columns = $db->query("SHOW COLUMNS FROM flights")->fetchAll(PDO::FETCH_COLUMN);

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
    
    // ===== PARIS (CDG) =====
    // Vol 1 - Air France - +0€ (le plus populaire)
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'CDG',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '21:15:00',
        'arrival_time' => '12:55:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '17:20:00',
        'return_arrival_time' => '06:30:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '13h40',
        'outbound_stops' => 1,
        'return_duration' => '15h10',
        'return_stops' => 1
    ];
    
    // Vol 2 - Qatar Airways - +150€
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'CDG',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '14:30:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '06:15:00',
        'airline' => 'Qatar Airways',
        'price' => 150.00,
        'outbound_duration' => '14h00',
        'outbound_stops' => 1,
        'return_duration' => '15h00',
        'return_stops' => 1
    ];
    
    // ===== BRUXELLES (BRU) =====
    // Vol 1 - Air France - +0€
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'BRU',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '20:45:00',
        'arrival_time' => '13:20:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '18:00:00',
        'return_arrival_time' => '07:15:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '14h35',
        'outbound_stops' => 1,
        'return_duration' => '15h15',
        'return_stops' => 1
    ];
    
    // ===== MARSEILLE (MRS) =====
    // Vol 1 - Air France - +0€
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'MRS',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '06:30:00',
        'arrival_time' => '21:10:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '12:20:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '12h40',
        'outbound_stops' => 1,
        'return_duration' => '16h20',
        'return_stops' => 1
    ];
    
    // Vol 2 - Qatar Airways - +180€
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'MRS',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '13:20:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '05:45:00',
        'airline' => 'Qatar Airways',
        'price' => 180.00,
        'outbound_duration' => '16h10',
        'outbound_stops' => 2,
        'return_duration' => '14h30',
        'return_stops' => 1
    ];
    
    // ===== TOULOUSE (TLS) =====
    // Vol 1 - Air France - +0€
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'TLS',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '06:15:00',
        'arrival_time' => '20:50:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '11:30:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '12h35',
        'outbound_stops' => 1,
        'return_duration' => '15h30',
        'return_stops' => 1
    ];
    
    // Vol 2 - Air France - +85€
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'TLS',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '06:15:00',
        'arrival_time' => '20:50:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '16:25:00',
        'airline' => 'Air France',
        'price' => 85.00,
        'outbound_duration' => '12h35',
        'outbound_stops' => 1,
        'return_duration' => '20h25',
        'return_stops' => 2
    ];
    
    // ===== BÂLE-MULHOUSE (BSL) =====
    // Vol 1 - Air France - +0€
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'BSL',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '07:00:00',
        'arrival_time' => '21:25:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '22:30:00',
        'return_arrival_time' => '12:10:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '12h25',
        'outbound_stops' => 1,
        'return_duration' => '15h40',
        'return_stops' => 1
    ];
    
    // Vol 2 - Qatar Airways - +220€
    $flights[] = [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'BSL',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => $flightDepartureDate->format('Y-m-d'),
        'arrival_date' => $flightArrivalDate->format('Y-m-d'),
        'departure_time' => '15:45:00',
        'arrival_time' => '08:15:00',
        'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
        'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '07:00:00',
        'airline' => 'Qatar Airways',
        'price' => 220.00,
        'outbound_duration' => '14h30',
        'outbound_stops' => 1,
        'return_duration' => '15h45',
        'return_stops' => 1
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
        echo "⚠️  Aucune colonne valide pour le départ ID $departureId\n";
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
echo "Villes couvertes : Paris (CDG), Bruxelles (BRU), Marseille (MRS), Toulouse (TLS), Bâle-Mulhouse (BSL)\n";

