<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Récupérer les colonnes disponibles dans la table flights
$columns = $db->query("SHOW COLUMNS FROM flights")->fetchAll(PDO::FETCH_COLUMN);

$trips = [
    ['id' => 78, 'title' => 'Week-end à Marrakech', 'airport' => 'RAK'],
    ['id' => 81, 'title' => "L'Hôtel des Copines à Marrakech", 'airport' => 'RAK']
];

$totalFlightsInserted = 0;

foreach ($trips as $tripInfo) {
    $tripId = $tripInfo['id'];
    $arrivalAirport = $tripInfo['airport'];
    
    echo "\n=== " . $tripInfo['title'] . " (ID: $tripId) ===\n";
    
    // Récupérer tous les départs actifs
    $stmt = $db->prepare("SELECT id, departure_date, return_date FROM trip_departures WHERE trip_id = ? AND is_active = 1 ORDER BY departure_date ASC");
    $stmt->execute([$tripId]);
    $departures = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Départs trouvés: " . count($departures) . "\n";
    
    $tripFlightsInserted = 0;
    
    foreach ($departures as $dep) {
        $departureId = $dep['id'];
        $departureDate = new DateTime($dep['departure_date']);
        $returnDate = new DateTime($dep['return_date']);
        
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
        
        $flights[] = [
            'trip_id' => $tripId,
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
            'airline' => 'Royal Air Maroc',
            'price' => 150.00,
            'outbound_duration' => '14h00',
            'outbound_stops' => 1,
            'return_duration' => '15h00',
            'return_stops' => 1
        ];
        
        // ===== BRUXELLES (BRU) - 1 vol =====
        $flights[] = [
            'trip_id' => $tripId,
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
            'airline' => 'Brussels Airlines',
            'price' => 0.00,
            'outbound_duration' => '14h35',
            'outbound_stops' => 1,
            'return_duration' => '15h15',
            'return_stops' => 1
        ];
        
        // ===== MARSEILLE (MRS) - 2 vols =====
        $flights[] = [
            'trip_id' => $tripId,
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
        
        $flights[] = [
            'trip_id' => $tripId,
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
            'airline' => 'Royal Air Maroc',
            'price' => 180.00,
            'outbound_duration' => '16h10',
            'outbound_stops' => 2,
            'return_duration' => '14h30',
            'return_stops' => 1
        ];
        
        // ===== TOULOUSE (TLS) - 2 vols =====
        $flights[] = [
            'trip_id' => $tripId,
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
        
        $flights[] = [
            'trip_id' => $tripId,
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
        
        // ===== BORDEAUX (BOD) - 1 vol =====
        $flights[] = [
            'trip_id' => $tripId,
            'departure_airport' => 'BOD',
            'arrival_airport' => $arrivalAirport,
            'departure_date' => $flightDepartureDate->format('Y-m-d'),
            'arrival_date' => $flightArrivalDate->format('Y-m-d'),
            'departure_time' => '06:00:00',
            'arrival_time' => '20:40:00',
            'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
            'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
            'return_departure_time' => '22:00:00',
            'return_arrival_time' => '11:50:00',
            'airline' => 'Air France',
            'price' => 0.00,
            'outbound_duration' => '12h40',
            'outbound_stops' => 1,
            'return_duration' => '15h50',
            'return_stops' => 1
        ];
        
        // ===== NANTES (NTE) - 1 vol =====
        $flights[] = [
            'trip_id' => $tripId,
            'departure_airport' => 'NTE',
            'arrival_airport' => $arrivalAirport,
            'departure_date' => $flightDepartureDate->format('Y-m-d'),
            'arrival_date' => $flightArrivalDate->format('Y-m-d'),
            'departure_time' => '06:05:00',
            'arrival_time' => '20:40:00',
            'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
            'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
            'return_departure_time' => '22:00:00',
            'return_arrival_time' => '18:00:00',
            'airline' => 'Air France',
            'price' => 0.00,
            'outbound_duration' => '12h35',
            'outbound_stops' => 1,
            'return_duration' => '22h00',
            'return_stops' => 2
        ];
        
        // ===== LYON (LYS) - 1 vol =====
        $flights[] = [
            'trip_id' => $tripId,
            'departure_airport' => 'LYS',
            'arrival_airport' => $arrivalAirport,
            'departure_date' => $flightDepartureDate->format('Y-m-d'),
            'arrival_date' => $flightArrivalDate->format('Y-m-d'),
            'departure_time' => '08:15:00',
            'arrival_time' => '07:30:00',
            'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
            'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
            'return_departure_time' => '17:15:00',
            'return_arrival_time' => '13:00:00',
            'airline' => 'Qatar Airways',
            'price' => 0.00,
            'outbound_duration' => '21h15',
            'outbound_stops' => 2,
            'return_duration' => '21h45',
            'return_stops' => 2
        ];
        
        // ===== NICE (NCE) - 1 vol =====
        $flights[] = [
            'trip_id' => $tripId,
            'departure_airport' => 'NCE',
            'arrival_airport' => $arrivalAirport,
            'departure_date' => $flightDepartureDate->format('Y-m-d'),
            'arrival_date' => $flightArrivalDate->format('Y-m-d'),
            'departure_time' => '15:00:00',
            'arrival_time' => '07:30:00',
            'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
            'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
            'return_departure_time' => '17:15:00',
            'return_arrival_time' => '12:50:00',
            'airline' => 'Qatar Airways',
            'price' => 0.00,
            'outbound_duration' => '14h30',
            'outbound_stops' => 1,
            'return_duration' => '21h35',
            'return_stops' => 2
        ];
        
        // Construire dynamiquement la requête INSERT pour les vols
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
        
        if (!empty($insertColumns)) {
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
                $tripFlightsInserted += $count;
                $totalFlightsInserted += $count;
                
            } catch (PDOException $e) {
                echo "  ❌ Erreur pour le départ ID $departureId : " . $e->getMessage() . "\n";
            }
        }
    }
    
    echo "  ✅ Vols insérés: $tripFlightsInserted\n";
}

echo "\n=== RÉSUMÉ GLOBAL ===\n";
echo "Total de vols insérés: $totalFlightsInserted\n";
echo "Villes couvertes: Paris (CDG), Bruxelles (BRU), Marseille (MRS), Toulouse (TLS), Bordeaux (BOD), Nantes (NTE), Lyon (LYS), Nice (NCE)\n";

