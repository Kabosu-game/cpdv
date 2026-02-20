<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Récupérer les colonnes disponibles dans la table flights
$columns = $db->query("SHOW COLUMNS FROM flights")->fetchAll(PDO::FETCH_COLUMN);

// Voyages à traiter
$trips = [
    [
        'id' => 76,
        'title' => "Nosy Bé, petit paradis de Madagascar",
        'arrival_airport' => 'NOS', // Nosy Be
        'departures' => [
            ['departure_date' => '2026-06-15', 'return_date' => '2026-06-22', 'price' => 1890.00],
            ['departure_date' => '2026-07-06', 'return_date' => '2026-07-13', 'price' => 1990.00],
            ['departure_date' => '2026-07-20', 'return_date' => '2026-07-27', 'price' => 1990.00],
            ['departure_date' => '2026-08-03', 'return_date' => '2026-08-10', 'price' => 1990.00],
            ['departure_date' => '2026-08-17', 'return_date' => '2026-08-24', 'price' => 1990.00],
            ['departure_date' => '2026-09-07', 'return_date' => '2026-09-14', 'price' => 1890.00],
            ['departure_date' => '2026-09-21', 'return_date' => '2026-09-28', 'price' => 1890.00],
            ['departure_date' => '2026-10-05', 'return_date' => '2026-10-12', 'price' => 1890.00],
        ]
    ],
    [
        'id' => 80,
        'title' => "Surf, yoga & immersion marocaine",
        'arrival_airport' => 'AGA', // Agadir
        'departures' => [
            ['departure_date' => '2026-03-15', 'return_date' => '2026-03-22', 'price' => 890.00],
            ['departure_date' => '2026-04-12', 'return_date' => '2026-04-19', 'price' => 920.00],
            ['departure_date' => '2026-05-10', 'return_date' => '2026-05-17', 'price' => 920.00],
            ['departure_date' => '2026-06-07', 'return_date' => '2026-06-14', 'price' => 950.00],
            ['departure_date' => '2026-07-05', 'return_date' => '2026-07-12', 'price' => 980.00],
            ['departure_date' => '2026-08-02', 'return_date' => '2026-08-09', 'price' => 980.00],
            ['departure_date' => '2026-09-06', 'return_date' => '2026-09-13', 'price' => 950.00],
            ['departure_date' => '2026-10-04', 'return_date' => '2026-10-11', 'price' => 920.00],
        ]
    ]
];

$totalDeparturesCreated = 0;
$totalFlightsInserted = 0;

foreach ($trips as $tripInfo) {
    $tripId = $tripInfo['id'];
    $arrivalAirport = $tripInfo['arrival_airport'];
    
    echo "\n=== " . $tripInfo['title'] . " (ID: $tripId) ===\n";
    
    $tripDeparturesCreated = 0;
    $tripFlightsInserted = 0;
    
    foreach ($tripInfo['departures'] as $depData) {
        // Créer le départ
        $stmt = $db->prepare("
            INSERT INTO trip_departures (trip_id, departure_date, return_date, price, available_spots, is_active, is_guaranteed)
            VALUES (?, ?, ?, ?, 12, 1, 0)
        ");
        $stmt->execute([
            $tripId,
            $depData['departure_date'],
            $depData['return_date'],
            $depData['price']
        ]);
        $departureId = $db->lastInsertId();
        $tripDeparturesCreated++;
        $totalDeparturesCreated++;
        
        $departureDate = new DateTime($depData['departure_date']);
        $returnDate = new DateTime($depData['return_date']);
        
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
            'arrival_time' => '12:55:00',
            'return_departure_date' => $flightReturnDepartureDate->format('Y-m-d'),
            'return_arrival_date' => $flightReturnArrivalDate->format('Y-m-d'),
            'return_departure_time' => '17:20:00',
            'return_arrival_time' => '06:30:00',
            'airline' => ($arrivalAirport == 'AGA') ? 'Air France' : 'Air Madagascar',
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
            'airline' => ($arrivalAirport == 'AGA') ? 'Royal Air Maroc' : 'Air France',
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
            'airline' => ($arrivalAirport == 'AGA') ? 'Brussels Airlines' : 'Ethiopian Air',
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
            'airline' => ($arrivalAirport == 'AGA') ? 'Air France' : 'Air Madagascar',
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
            'airline' => ($arrivalAirport == 'AGA') ? 'Royal Air Maroc' : 'Qatar Airways',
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
            'airline' => ($arrivalAirport == 'AGA') ? 'Air France' : 'Air Madagascar',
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
            'airline' => ($arrivalAirport == 'AGA') ? 'Air France' : 'Air Madagascar',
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
            'airline' => ($arrivalAirport == 'AGA') ? 'Air France' : 'Air Madagascar',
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
            'airline' => ($arrivalAirport == 'AGA') ? 'Air France' : 'Air Madagascar',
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
            'airline' => ($arrivalAirport == 'AGA') ? 'Qatar Airways' : 'Qatar Airways',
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
            'airline' => ($arrivalAirport == 'AGA') ? 'Qatar Airways' : 'Qatar Airways',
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
    
    echo "  ✅ Départs créés: $tripDeparturesCreated\n";
    echo "  ✅ Vols insérés: $tripFlightsInserted\n";
}

echo "\n\n=== RÉSUMÉ GLOBAL ===\n";
echo "Total de départs créés: $totalDeparturesCreated\n";
echo "Total de vols insérés: $totalFlightsInserted\n";
echo "Villes couvertes: Paris (CDG), Bruxelles (BRU), Marseille (MRS), Toulouse (TLS), Bordeaux (BOD), Nantes (NTE), Lyon (LYS), Nice (NCE)\n";

