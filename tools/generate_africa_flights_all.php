<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Récupérer les colonnes disponibles dans la table flights
$columns = $db->query("SHOW COLUMNS FROM flights")->fetchAll(PDO::FETCH_COLUMN);

// Liste des voyages en Afrique à traiter (ceux qui n'ont pas encore de vols ou peu)
$africaTrips = [
    [
        'id' => 74,
        'title' => "Farniente & safari au Kenya",
        'arrival_airport' => 'NBO', // Nairobi
        'skip' => false
    ],
    [
        'id' => 75,
        'title' => "Kenya, en piste !",
        'arrival_airport' => 'NBO', // Nairobi
        'skip' => false
    ],
    [
        'id' => 79,
        'title' => "Circuit marocain : Marrakech, Essaouira et Agafay",
        'arrival_airport' => 'RAK', // Marrakech
        'skip' => false
    ],
    [
        'id' => 151,
        'title' => "Des pyramides aux rives du Nil",
        'arrival_airport' => 'CAI', // Le Caire
        'skip' => false
    ],
    // ID 150 (Louxor) et ID 80 (pas de départs) sont skipés
];

$totalFlightsInserted = 0;

foreach ($africaTrips as $tripInfo) {
    $tripId = $tripInfo['id'];
    $arrivalAirport = $tripInfo['arrival_airport'];
    
    if ($tripInfo['skip']) {
        continue;
    }
    
    echo "\n=== " . $tripInfo['title'] . " (ID: $tripId) ===\n";
    
    // Récupérer tous les départs pour ce voyage
    $stmt = $db->prepare("SELECT id, departure_date, return_date FROM trip_departures WHERE trip_id = ? AND is_active = 1 ORDER BY departure_date ASC");
    $stmt->execute([$tripId]);
    $departures = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($departures)) {
        echo "  ⚠️  Aucun départ trouvé, passage au suivant\n";
        continue;
    }
    
    echo "  Départs à traiter: " . count($departures) . "\n";
    
    $tripFlightsInserted = 0;
    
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
        
        // Générer des vols selon la logique : certaines villes avec plusieurs vols, d'autres avec un seul
        // Pour l'Afrique, on utilise principalement Air France, Ethiopian Air, Royal Air Maroc, etc.
        
        // ===== PARIS (CDG) - Toujours 2 vols =====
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
            'airline' => ($arrivalAirport == 'RAK' || $arrivalAirport == 'CAI') ? 'Air France' : 'Ethiopian Air',
            'price' => 0.00,
            'outbound_duration' => '13h40',
            'outbound_stops' => 1,
            'return_duration' => '15h10',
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
            'arrival_time' => '07:30:00',
            'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
            'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
            'return_departure_time' => '17:15:00',
            'return_arrival_time' => '06:15:00',
            'airline' => ($arrivalAirport == 'RAK' || $arrivalAirport == 'CAI') ? 'Royal Air Maroc' : 'Qatar Airways',
            'price' => 150.00,
            'outbound_duration' => '14h00',
            'outbound_stops' => 1,
            'return_duration' => '15h00',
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
            'arrival_time' => '13:20:00',
            'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
            'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
            'return_departure_time' => '18:00:00',
            'return_arrival_time' => '07:15:00',
            'airline' => ($arrivalAirport == 'RAK' || $arrivalAirport == 'CAI') ? 'Brussels Airlines' : 'Ethiopian Air',
            'price' => 0.00,
            'outbound_duration' => '14h35',
            'outbound_stops' => 1,
            'return_duration' => '15h15',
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
            'arrival_time' => '21:10:00',
            'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
            'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
            'return_departure_time' => '22:00:00',
            'return_arrival_time' => '12:20:00',
            'airline' => ($arrivalAirport == 'RAK' || $arrivalAirport == 'CAI') ? 'Air France' : 'Ethiopian Air',
            'price' => 0.00,
            'outbound_duration' => '12h40',
            'outbound_stops' => 1,
            'return_duration' => '16h20',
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
            'arrival_time' => '07:30:00',
            'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
            'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
            'return_departure_time' => '17:15:00',
            'return_arrival_time' => '05:45:00',
            'airline' => ($arrivalAirport == 'RAK' || $arrivalAirport == 'CAI') ? 'Royal Air Maroc' : 'Qatar Airways',
            'price' => 180.00,
            'outbound_duration' => '16h10',
            'outbound_stops' => 2,
            'return_duration' => '14h30',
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
            'arrival_time' => '20:50:00',
            'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
            'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
            'return_departure_time' => '22:00:00',
            'return_arrival_time' => '11:30:00',
            'airline' => ($arrivalAirport == 'RAK' || $arrivalAirport == 'CAI') ? 'Air France' : 'Ethiopian Air',
            'price' => 0.00,
            'outbound_duration' => '12h35',
            'outbound_stops' => 1,
            'return_duration' => '15h30',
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
            'arrival_time' => '20:50:00',
            'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
            'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
            'return_departure_time' => '22:00:00',
            'return_arrival_time' => '16:25:00',
            'airline' => ($arrivalAirport == 'RAK' || $arrivalAirport == 'CAI') ? 'Air France' : 'Ethiopian Air',
            'price' => 85.00,
            'outbound_duration' => '12h35',
            'outbound_stops' => 1,
            'return_duration' => '20h25',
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
            'arrival_time' => '20:40:00',
            'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
            'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
            'return_departure_time' => '22:00:00',
            'return_arrival_time' => '11:50:00',
            'airline' => ($arrivalAirport == 'RAK' || $arrivalAirport == 'CAI') ? 'Air France' : 'Ethiopian Air',
            'price' => 0.00,
            'outbound_duration' => '12h40',
            'outbound_stops' => 1,
            'return_duration' => '15h50',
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
            'arrival_time' => '20:40:00',
            'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
            'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
            'return_departure_time' => '22:00:00',
            'return_arrival_time' => '18:00:00',
            'airline' => ($arrivalAirport == 'RAK' || $arrivalAirport == 'CAI') ? 'Air France' : 'Ethiopian Air',
            'price' => 0.00,
            'outbound_duration' => '12h35',
            'outbound_stops' => 1,
            'return_duration' => '22h00',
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
            'arrival_time' => '07:30:00',
            'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
            'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
            'return_departure_time' => '17:15:00',
            'return_arrival_time' => '13:00:00',
            'airline' => ($arrivalAirport == 'RAK' || $arrivalAirport == 'CAI') ? 'Qatar Airways' : 'Qatar Airways',
            'price' => 0.00,
            'outbound_duration' => '21h15',
            'outbound_stops' => 2,
            'return_duration' => '21h45',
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
            'arrival_time' => '07:30:00',
            'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
            'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
            'return_departure_time' => '17:15:00',
            'return_arrival_time' => '12:50:00',
            'airline' => ($arrivalAirport == 'RAK' || $arrivalAirport == 'CAI') ? 'Qatar Airways' : 'Qatar Airways',
            'price' => 0.00,
            'outbound_duration' => '14h30',
            'outbound_stops' => 1,
            'return_duration' => '21h35',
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
            $tripFlightsInserted += $count;
            $totalFlightsInserted += $count;
            
        } catch (PDOException $e) {
            echo "  ❌ Erreur pour le départ ID $departureId : " . $e->getMessage() . "\n";
        }
    }
    
    echo "  ✅ Total pour ce voyage: $tripFlightsInserted vols insérés\n";
}

echo "\n\n=== RÉSUMÉ GLOBAL ===\n";
echo "Total de vols insérés: $totalFlightsInserted\n";
echo "Villes couvertes: Paris (CDG), Bruxelles (BRU), Marseille (MRS), Toulouse (TLS), Bordeaux (BOD), Nantes (NTE), Lyon (LYS), Nice (NCE)\n";

