<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 87; // Zanzibar, welcome to paradise !
$departureId = 1073; // Départ 15/03/2026 → 22/03/2026
$arrivalAirport = 'ZNZ'; // Zanzibar

// Récupérer les colonnes disponibles dans la table flights
$columns = $db->query("SHOW COLUMNS FROM flights")->fetchAll(PDO::FETCH_COLUMN);

$flights = [
    // ===== BORDEAUX (BOD) =====
    // Vol 1 - Air France - +0€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'BOD',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '06:00:00',
        'arrival_time' => '20:40:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '11:50:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '12h40',
        'outbound_stops' => 1,
        'return_duration' => '15h50',
        'return_stops' => 1
    ],
    // Vol 2 - Air France - +0€ (alternative)
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'BOD',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '06:00:00',
        'arrival_time' => '20:40:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '13:25:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '12h40',
        'outbound_stops' => 1,
        'return_duration' => '17h25',
        'return_stops' => 1
    ],
    // Vol 3 - Air France - +35€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'BOD',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '06:00:00',
        'arrival_time' => '20:40:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '17:40:00',
        'airline' => 'Air France',
        'price' => 35.00,
        'outbound_duration' => '12h40',
        'outbound_stops' => 1,
        'return_duration' => '21h40',
        'return_stops' => 2
    ],
    // Vol 4 - Air France - +35€ (alternative)
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'BOD',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '06:00:00',
        'arrival_time' => '20:40:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '19:15:00',
        'airline' => 'Air France',
        'price' => 35.00,
        'outbound_duration' => '12h40',
        'outbound_stops' => 1,
        'return_duration' => '23h15',
        'return_stops' => 2
    ],
    // Vol 5 - Air France - +95€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'BOD',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '06:00:00',
        'arrival_time' => '20:40:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '14:45:00',
        'airline' => 'Air France',
        'price' => 95.00,
        'outbound_duration' => '12h40',
        'outbound_stops' => 1,
        'return_duration' => '18h45',
        'return_stops' => 2
    ],
    // Vol 6-8 - Air France - +95€ (alternatives)
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'BOD',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '06:00:00',
        'arrival_time' => '20:40:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '17:40:00',
        'airline' => 'Air France',
        'price' => 95.00,
        'outbound_duration' => '12h40',
        'outbound_stops' => 1,
        'return_duration' => '21h40',
        'return_stops' => 2
    ],
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'BOD',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '06:00:00',
        'arrival_time' => '20:40:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '19:15:00',
        'airline' => 'Air France',
        'price' => 95.00,
        'outbound_duration' => '12h40',
        'outbound_stops' => 1,
        'return_duration' => '23h15',
        'return_stops' => 2
    ],
    // Vol 9 - Qatar Airways - +950€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'BOD',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '10:00:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '14:40:00',
        'airline' => 'Qatar Airways',
        'price' => 950.00,
        'outbound_duration' => '19h30',
        'outbound_stops' => 2,
        'return_duration' => '23h25',
        'return_stops' => 2
    ],
    
    // ===== NANTES (NTE) =====
    // Vol 1 - Air France - +0€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NTE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '06:05:00',
        'arrival_time' => '20:40:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '18:00:00',
        'airline' => 'Air France',
        'price' => 0.00,
        'outbound_duration' => '12h35',
        'outbound_stops' => 1,
        'return_duration' => '22h00',
        'return_stops' => 2
    ],
    // Vol 2 - Air France - +115€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NTE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '06:05:00',
        'arrival_time' => '20:40:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '11:20:00',
        'airline' => 'Air France',
        'price' => 115.00,
        'outbound_duration' => '12h35',
        'outbound_stops' => 1,
        'return_duration' => '15h20',
        'return_stops' => 1
    ],
    // Vol 3 - Air France - +65€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NTE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '06:05:00',
        'arrival_time' => '20:40:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '18:00:00',
        'airline' => 'Air France',
        'price' => 65.00,
        'outbound_duration' => '12h35',
        'outbound_stops' => 1,
        'return_duration' => '22h00',
        'return_stops' => 2
    ],
    // Vol 4 - Air France - +150€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NTE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '06:05:00',
        'arrival_time' => '20:40:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '15:10:00',
        'airline' => 'Air France',
        'price' => 150.00,
        'outbound_duration' => '12h35',
        'outbound_stops' => 1,
        'return_duration' => '19h10',
        'return_stops' => 2
    ],
    // Vol 5 - Air France - +250€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NTE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '06:05:00',
        'arrival_time' => '20:40:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '22:00:00',
        'return_arrival_time' => '15:10:00',
        'airline' => 'Air France',
        'price' => 250.00,
        'outbound_duration' => '12h35',
        'outbound_stops' => 1,
        'return_duration' => '19h10',
        'return_stops' => 2
    ],
    // Vol 6 - Qatar Airways - +805€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NTE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '09:30:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '12:30:00',
        'airline' => 'Qatar Airways',
        'price' => 805.00,
        'outbound_duration' => '20h00',
        'outbound_stops' => 2,
        'return_duration' => '21h15',
        'return_stops' => 2
    ],
    
    // ===== GENÈVE (GVA) =====
    // Vol 1 - Qatar Airways - +0€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'GVA',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:25:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '06:15:00',
        'airline' => 'Qatar Airways',
        'price' => 0.00,
        'outbound_duration' => '14h05',
        'outbound_stops' => 1,
        'return_duration' => '15h00',
        'return_stops' => 1
    ],
    // Vol 2 - Qatar Airways - +145€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'GVA',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:25:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '12:10:00',
        'airline' => 'Qatar Airways',
        'price' => 145.00,
        'outbound_duration' => '14h05',
        'outbound_stops' => 1,
        'return_duration' => '20h55',
        'return_stops' => 2
    ],
    // Vol 3-4 - Qatar Airways - +190€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'GVA',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:25:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '14:35:00',
        'airline' => 'Qatar Airways',
        'price' => 190.00,
        'outbound_duration' => '14h05',
        'outbound_stops' => 1,
        'return_duration' => '23h20',
        'return_stops' => 2
    ],
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'GVA',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:25:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '15:30:00',
        'airline' => 'Qatar Airways',
        'price' => 190.00,
        'outbound_duration' => '14h05',
        'outbound_stops' => 1,
        'return_duration' => '24h15',
        'return_stops' => 2
    ],
    // Vol 5-7 - Qatar Airways - +245€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'GVA',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:25:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '11:10:00',
        'airline' => 'Qatar Airways',
        'price' => 245.00,
        'outbound_duration' => '14h05',
        'outbound_stops' => 1,
        'return_duration' => '19h55',
        'return_stops' => 2
    ],
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'GVA',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:25:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '12:10:00',
        'airline' => 'Qatar Airways',
        'price' => 245.00,
        'outbound_duration' => '14h05',
        'outbound_stops' => 1,
        'return_duration' => '20h55',
        'return_stops' => 2
    ],
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'GVA',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:25:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '14:35:00',
        'airline' => 'Qatar Airways',
        'price' => 245.00,
        'outbound_duration' => '14h05',
        'outbound_stops' => 1,
        'return_duration' => '23h20',
        'return_stops' => 2
    ],
    // Vol 8-10 - Qatar Airways - +360€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'GVA',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:25:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '11:10:00',
        'airline' => 'Qatar Airways',
        'price' => 360.00,
        'outbound_duration' => '14h05',
        'outbound_stops' => 1,
        'return_duration' => '19h55',
        'return_stops' => 2
    ],
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'GVA',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:25:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '12:10:00',
        'airline' => 'Qatar Airways',
        'price' => 360.00,
        'outbound_duration' => '14h05',
        'outbound_stops' => 1,
        'return_duration' => '20h55',
        'return_stops' => 2
    ],
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'GVA',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:25:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '14:35:00',
        'airline' => 'Qatar Airways',
        'price' => 360.00,
        'outbound_duration' => '14h05',
        'outbound_stops' => 1,
        'return_duration' => '23h20',
        'return_stops' => 2
    ],
    // Vol 11 - Qatar Airways - +380€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'GVA',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:25:00',
        'arrival_time' => '13:10:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '06:15:00',
        'airline' => 'Qatar Airways',
        'price' => 380.00,
        'outbound_duration' => '19h45',
        'outbound_stops' => 2,
        'return_duration' => '15h00',
        'return_stops' => 1
    ],
    // Vol 12 - Qatar Airways - +525€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'GVA',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:25:00',
        'arrival_time' => '13:10:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '12:10:00',
        'airline' => 'Qatar Airways',
        'price' => 525.00,
        'outbound_duration' => '19h45',
        'outbound_stops' => 2,
        'return_duration' => '20h55',
        'return_stops' => 2
    ],
    // Vol 13-14 - Qatar Airways - +570€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'GVA',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:25:00',
        'arrival_time' => '13:10:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '14:35:00',
        'airline' => 'Qatar Airways',
        'price' => 570.00,
        'outbound_duration' => '19h45',
        'outbound_stops' => 2,
        'return_duration' => '23h20',
        'return_stops' => 2
    ],
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'GVA',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:25:00',
        'arrival_time' => '13:10:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '15:30:00',
        'airline' => 'Qatar Airways',
        'price' => 570.00,
        'outbound_duration' => '19h45',
        'outbound_stops' => 2,
        'return_duration' => '24h15',
        'return_stops' => 2
    ],
    // Vol 15 - Qatar Airways - +625€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'GVA',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:25:00',
        'arrival_time' => '13:10:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '11:10:00',
        'airline' => 'Qatar Airways',
        'price' => 625.00,
        'outbound_duration' => '19h45',
        'outbound_stops' => 2,
        'return_duration' => '19h55',
        'return_stops' => 2
    ],
    
    // ===== NICE (NCE) =====
    // Vol 1 - Qatar Airways - +0€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NCE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:00:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '12:50:00',
        'airline' => 'Qatar Airways',
        'price' => 0.00,
        'outbound_duration' => '14h30',
        'outbound_stops' => 1,
        'return_duration' => '21h35',
        'return_stops' => 2
    ],
    // Vol 2 - Qatar Airways - +0€ (alternative)
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NCE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:00:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '14:35:00',
        'airline' => 'Qatar Airways',
        'price' => 0.00,
        'outbound_duration' => '14h30',
        'outbound_stops' => 1,
        'return_duration' => '23h20',
        'return_stops' => 2
    ],
    // Vol 3 - Qatar Airways - +115€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NCE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:00:00',
        'arrival_time' => '13:10:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '12:50:00',
        'airline' => 'Qatar Airways',
        'price' => 115.00,
        'outbound_duration' => '20h10',
        'outbound_stops' => 2,
        'return_duration' => '21h35',
        'return_stops' => 2
    ],
    // Vol 4 - Qatar Airways - +115€ (alternative)
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NCE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:00:00',
        'arrival_time' => '13:10:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '14:35:00',
        'airline' => 'Qatar Airways',
        'price' => 115.00,
        'outbound_duration' => '20h10',
        'outbound_stops' => 2,
        'return_duration' => '23h20',
        'return_stops' => 2
    ],
    // Vol 5-6 - Qatar Airways - +130€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NCE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:00:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '12:50:00',
        'airline' => 'Qatar Airways',
        'price' => 130.00,
        'outbound_duration' => '14h30',
        'outbound_stops' => 1,
        'return_duration' => '21h35',
        'return_stops' => 2
    ],
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NCE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:00:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '14:35:00',
        'airline' => 'Qatar Airways',
        'price' => 130.00,
        'outbound_duration' => '14h30',
        'outbound_stops' => 1,
        'return_duration' => '23h20',
        'return_stops' => 2
    ],
    // Vol 7-10 - Qatar Airways - +210€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NCE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:00:00',
        'arrival_time' => '13:10:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '12:50:00',
        'airline' => 'Qatar Airways',
        'price' => 210.00,
        'outbound_duration' => '20h10',
        'outbound_stops' => 2,
        'return_duration' => '21h35',
        'return_stops' => 2
    ],
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NCE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:00:00',
        'arrival_time' => '13:10:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '14:35:00',
        'airline' => 'Qatar Airways',
        'price' => 210.00,
        'outbound_duration' => '20h10',
        'outbound_stops' => 2,
        'return_duration' => '23h20',
        'return_stops' => 2
    ],
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NCE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:00:00',
        'arrival_time' => '13:10:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '12:50:00',
        'airline' => 'Qatar Airways',
        'price' => 210.00,
        'outbound_duration' => '20h10',
        'outbound_stops' => 2,
        'return_duration' => '21h35',
        'return_stops' => 2
    ],
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NCE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '15:00:00',
        'arrival_time' => '13:10:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '14:35:00',
        'airline' => 'Qatar Airways',
        'price' => 210.00,
        'outbound_duration' => '20h10',
        'outbound_stops' => 2,
        'return_duration' => '23h20',
        'return_stops' => 2
    ],
    // Vol 11-12 - Qatar Airways - +920€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NCE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '09:00:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '12:50:00',
        'airline' => 'Qatar Airways',
        'price' => 920.00,
        'outbound_duration' => '20h30',
        'outbound_stops' => 2,
        'return_duration' => '21h35',
        'return_stops' => 2
    ],
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NCE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '09:00:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '14:35:00',
        'airline' => 'Qatar Airways',
        'price' => 920.00,
        'outbound_duration' => '20h30',
        'outbound_stops' => 2,
        'return_duration' => '23h20',
        'return_stops' => 2
    ],
    // Vol 13 - Qatar Airways - +1050€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'NCE',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '09:00:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '12:50:00',
        'airline' => 'Qatar Airways',
        'price' => 1050.00,
        'outbound_duration' => '20h30',
        'outbound_stops' => 2,
        'return_duration' => '21h35',
        'return_stops' => 2
    ],
    
    // ===== LYON (LYS) =====
    // Vol 1 - Qatar Airways - +0€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'LYS',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '08:15:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '13:00:00',
        'airline' => 'Qatar Airways',
        'price' => 0.00,
        'outbound_duration' => '21h15',
        'outbound_stops' => 2,
        'return_duration' => '21h45',
        'return_stops' => 2
    ],
    // Vol 2 - Qatar Airways - +100€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'LYS',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '08:15:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '14:10:00',
        'airline' => 'Qatar Airways',
        'price' => 100.00,
        'outbound_duration' => '21h15',
        'outbound_stops' => 2,
        'return_duration' => '22h55',
        'return_stops' => 2
    ],
    // Vol 3 - Qatar Airways - +105€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'LYS',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '08:15:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '13:00:00',
        'airline' => 'Qatar Airways',
        'price' => 105.00,
        'outbound_duration' => '21h15',
        'outbound_stops' => 2,
        'return_duration' => '21h45',
        'return_stops' => 2
    ],
    // Vol 4 - Qatar Airways - +225€
    [
        'trip_id' => $tripId,
        'trip_departure_id' => $departureId,
        'departure_airport' => 'LYS',
        'arrival_airport' => $arrivalAirport,
        'departure_date' => '2026-03-14',
        'arrival_date' => '2026-03-15',
        'departure_time' => '08:15:00',
        'arrival_time' => '07:30:00',
        'return_departure_date' => '2026-03-22',
        'return_arrival_date' => '2026-03-23',
        'return_departure_time' => '17:15:00',
        'return_arrival_time' => '13:00:00',
        'airline' => 'Qatar Airways',
        'price' => 225.00,
        'outbound_duration' => '21h15',
        'outbound_stops' => 2,
        'return_duration' => '21h45',
        'return_stops' => 2
    ],
];

// Construire dynamiquement la requête INSERT en fonction des colonnes disponibles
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
    
    // Ajouter les colonnes par défaut si elles existent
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
    
    $insertColumns = $cols; // On garde la même structure pour tous
    $insertValues[] = $vals;
    $placeholders[] = '(' . implode(', ', $phs) . ')';
}

if (empty($insertColumns)) {
    die("Aucune colonne valide trouvée dans la table flights\n");
}

$sql = "INSERT INTO flights (" . implode(', ', $insertColumns) . ") VALUES " . implode(', ', $placeholders);

try {
    $stmt = $db->prepare($sql);
    
    // Aplatir le tableau de valeurs
    $flatValues = [];
    foreach ($insertValues as $vals) {
        foreach ($vals as $val) {
            $flatValues[] = $val;
        }
    }
    
    $stmt->execute($flatValues);
    
    echo "✅ " . count($flights) . " vols insérés avec succès pour le départ ID $departureId (15/03/2026 → 22/03/2026)\n";
    echo "Villes couvertes : Bordeaux (BOD), Nantes (NTE), Genève (GVA), Nice (NCE), Lyon (LYS)\n";
    
} catch (PDOException $e) {
    echo "❌ Erreur lors de l'insertion : " . $e->getMessage() . "\n";
    echo "SQL : " . $sql . "\n";
}

