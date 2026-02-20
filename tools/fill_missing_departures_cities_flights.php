<?php
/**
 * Remplit UNIQUEMENT les vides :
 * - Voyages sans départs → crée 1 départ (date +60j, prix = price_from)
 * - Départs sans villes → ajoute les 10 villes avec prix cohérents
 * - Villes sans vols → génère 1 vol par ville avec prix raisonnable
 * Ne modifie PAS les voyages qui ont déjà départs + vols.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Villes standard (ordre et suppléments) — noms identiques à ApiController/DestinationsController pour l'affichage
$standardCities = [
    ['city_name' => 'Paris', 'supplement' => 0],
    ['city_name' => 'Genève', 'supplement' => 5],
    ['city_name' => 'Bâle-Mulhouse', 'supplement' => 110],
    ['city_name' => 'Lyon', 'supplement' => 180],
    ['city_name' => 'Marseille', 'supplement' => 185],
    ['city_name' => 'Bruxelles', 'supplement' => 195],
    ['city_name' => 'Bordeaux', 'supplement' => 205],
    ['city_name' => 'Toulouse', 'supplement' => 240],
    ['city_name' => 'Nice', 'supplement' => 335],
    ['city_name' => 'Nantes', 'supplement' => 345],
];

// Ville -> code aéroport (noms identiques à la vue pour regroupement vols)
$cityToAirport = [
    'Paris' => 'CDG',
    'Genève' => 'GVA',
    'Bâle-Mulhouse' => 'BSL',
    'Lyon' => 'LYS',
    'Marseille' => 'MRS',
    'Bruxelles' => 'BRU',
    'Bordeaux' => 'BOD',
    'Toulouse' => 'TLS',
    'Nice' => 'NCE',
    'Nantes' => 'NTE',
];

// Destination (trips.destination) -> aéroport d'arrivée si pas de vol existant
$destinationToArrivalAirport = [
    'Égypte' => 'LXR',
    'Vietnam' => 'SGN',
    'Bali' => 'DPS',
    'Madère' => 'FNC',
    'Finlande' => 'HEL',
    'Maroc' => 'RAK',
    'Kenya' => 'NBO',
    'Sri Lanka' => 'CMB',
    'Inde' => 'DEL',
    'Namibie' => 'WDH',
    'États-Unis' => 'JFK',
    'Afrique du Sud' => 'CPT',
    'Maldives' => 'MLE',
    'Albanie' => 'TIA',
    'Lettonie' => 'RIX',
    'Danemark' => 'CPH',
    'Estonie' => 'TLL',
    'Lituanie' => 'VNO',
    'Tanzanie' => 'ZNZ',
    'Madagascar' => 'NOS',
    'Thaïlande' => 'BKK',
];

// Voyages dont la destination en base est une phrase : mapping trip_id => aéroport d'arrivée
$tripIdToArrivalAirport = [
    73 => 'MRU',   // Escapade mauricienne
    77 => 'OZZ',   // Ouarzazate
    104 => 'PMI',  // Majorque / semaine fun
    108 => 'CPH',  // Copenhague / bonheur durable
];

// Mots-clés dans la destination (texte long) => aéroport d'arrivée
$destinationKeywords = [
    'Tunisie' => 'TUN', 'Ouarzazate' => 'OZZ', 'Maroc' => 'RAK', 'danoise' => 'CPH', 'Copenhague' => 'CPH',
    'baltes' => 'RIX', 'Baltes' => 'RIX', 'Finlande' => 'HEL', 'Laponie' => 'HEL', 'Lettone' => 'RIX', 'Riga' => 'RIX',
    'Majorque' => 'PMI', 'Costa Brava' => 'BCN', 'Norvège' => 'OSL', 'Cracovie' => 'KRK', 'Porto' => 'OPO',
    'Peniche' => 'LIS', 'Lisbonne' => 'LIS', 'Portugal' => 'LIS', 'Péloponnèse' => 'ATH', 'Ermioni' => 'ATH',
    'Athènes' => 'ATH', 'Crète' => 'HER', 'Grèce' => 'ATH', 'Stockholm' => 'ARN', 'Suède' => 'ARN',
    'Budapest' => 'BUD', 'Hongrie' => 'BUD', 'Irlande' => 'DUB', 'Islande' => 'KEF', 'Venise' => 'VCE',
    'Sicile' => 'CTA', 'Rome' => 'FCO', 'Italie' => 'FCO', 'Amman' => 'AMM', 'Jordanie' => 'AMM',
    'Mascate' => 'MCT', 'Oman' => 'MCT', 'République Dominicaine' => 'PUJ', 'Panama' => 'PTY',
    'Mexique' => 'MEX', 'Guadeloupe' => 'PTP', 'Cuba' => 'HAV', 'Costa Rica' => 'SJO',
    'Hawaii' => 'HNL', 'Louisiane' => 'MSY', 'New York' => 'JFK', 'Miami' => 'MIA', 'Rio' => 'GIG',
    'Brésil' => 'GRU', 'Bahia' => 'SSA', 'Carnaval' => 'GIG', 'Eldorado' => 'BOG', 'Colombie' => 'BOG',
    'Cambodge' => 'REP', 'Corée' => 'ICN', 'Rajasthan' => 'JAI', 'Inde' => 'DEL', 'Japon' => 'NRT',
    'Mongolie' => 'ULN', 'Ouzbékistan' => 'TAS', 'Tahiti' => 'PPT', 'Saint-Gervais' => 'GVA', 'Courchevel' => 'GVA',
    'Maurice' => 'MRU', 'mauricienne' => 'MRU', 'île intense' => 'MRU', 'Madère' => 'FNC',
];

function getArrivalAirport(PDO $db, $tripId, $destination) {
    global $destinationToArrivalAirport, $destinationKeywords, $tripIdToArrivalAirport;
    $dest = trim($destination ?? '');
    // Priorité 1 : vol existant pour ce voyage
    $stmt = $db->prepare("SELECT arrival_airport FROM flights WHERE trip_id = ? AND is_active = 1 LIMIT 1");
    $stmt->execute([$tripId]);
    $code = $stmt->fetchColumn();
    if ($code) return $code;
    // Priorité 2 : mapping explicite par trip_id (destinations en phrase)
    if (isset($tripIdToArrivalAirport[$tripId])) return $tripIdToArrivalAirport[$tripId];
    if ($dest === '') return null;
    if (isset($destinationToArrivalAirport[$dest])) return $destinationToArrivalAirport[$dest];
    // Priorité 3 : mot-clé dans la destination
    foreach ($destinationKeywords as $keyword => $airport) {
        if (stripos($dest, $keyword) !== false) return $airport;
    }
    return null;
}

function getReasonableFlightPrice(PDO $db, $depAirport, $arrAirport, $tripPriceFrom) {
    $stmt = $db->prepare("SELECT AVG(price) AS avgp FROM flights WHERE departure_airport = ? AND arrival_airport = ? AND price > 0");
    $stmt->execute([$depAirport, $arrAirport]);
    $avg = $stmt->fetchColumn();
    if ($avg && $avg > 0) return round($avg, 2);
    $stmt = $db->prepare("SELECT AVG(price) AS avgp FROM flights WHERE arrival_airport = ? AND price > 0");
    $stmt->execute([$arrAirport]);
    $avg = $stmt->fetchColumn();
    if ($avg && $avg > 0) return round($avg, 2);
    $stmt = $db->prepare("SELECT AVG(price) AS avgp FROM flights WHERE departure_airport = ? AND price > 0");
    $stmt->execute([$depAirport]);
    $avg = $stmt->fetchColumn();
    if ($avg && $avg > 0) return round($avg, 2);
    if ($tripPriceFrom && $tripPriceFrom > 0) {
        return max(80, round($tripPriceFrom * 0.25, 2));
    }
    return 350.00;
}

// Colonnes flights (détectées une fois)
$flightColumns = null;

function insertFlight(PDO $db, array $flight) {
    global $flightColumns;
    if ($flightColumns === null) {
        $flightColumns = $db->query("SHOW COLUMNS FROM flights")->fetchAll(PDO::FETCH_COLUMN);
    }
    $cols = [];
    $vals = [];
    $ph = [];
    foreach ($flightColumns as $col) {
        if (array_key_exists($col, $flight)) {
            $cols[] = $col;
            $vals[] = $flight[$col];
            $ph[] = '?';
        }
    }
    if (in_array('is_active', $flightColumns) && !in_array('is_active', $cols)) {
        $cols[] = 'is_active'; $vals[] = 1; $ph[] = '?';
    }
    if (in_array('created_at', $flightColumns) && !in_array('created_at', $cols)) {
        $cols[] = 'created_at'; $vals[] = date('Y-m-d H:i:s'); $ph[] = '?';
    }
    if (empty($cols)) return false;
    $sql = "INSERT INTO flights (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $ph) . ")";
    $stmt = $db->prepare($sql);
    $stmt->execute($vals);
    return true;
}

// --- Récupérer tous les voyages actifs
$stmt = $db->query("SELECT id, title, destination, duration_days, price_from FROM trips WHERE is_active = 1 ORDER BY id");
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stats = ['departures_created' => 0, 'cities_added' => 0, 'flights_added' => 0];

foreach ($trips as $trip) {
    $tripId = (int) $trip['id'];
    $durationDays = (int) $trip['duration_days'];
    if ($durationDays < 1) $durationDays = 7;
    $priceFrom = (float) $trip['price_from'];

    // Départs existants (tous, pour remplir villes/vols)
    $stmt = $db->prepare("SELECT id, departure_date, return_date, price FROM trip_departures WHERE trip_id = ? AND is_active = 1 ORDER BY departure_date");
    $stmt->execute([$tripId]);
    $departures = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Départs futurs uniquement (ce que la page destination affiche : departure_date >= CURDATE())
    $today = (new DateTime())->format('Y-m-d');
    $futureDepartures = array_filter($departures, function ($d) use ($today) {
        return ($d['departure_date'] ?? '') >= $today;
    });

    // 1) Aucun départ futur → créer 1 départ pour que la page affiche quelque chose
    if (empty($futureDepartures)) {
        $depDate = (new DateTime())->modify('+60 days')->format('Y-m-d');
        $retDate = (new DateTime($depDate))->modify("+{$durationDays} days")->format('Y-m-d');
        $ins = $db->prepare("INSERT INTO trip_departures (trip_id, departure_date, return_date, price, available_spots, is_active) VALUES (?, ?, ?, ?, 12, 1)");
        $ins->execute([$tripId, $depDate, $retDate, $priceFrom]);
        $newDep = ['id' => (int)$db->lastInsertId(), 'departure_date' => $depDate, 'return_date' => $retDate, 'price' => $priceFrom];
        array_unshift($departures, $newDep);
        $stats['departures_created']++;
        echo "[Trip $tripId] Créé 1 départ futur: $depDate → $retDate, prix $priceFrom €\n";
    }

    $arrivalAirport = getArrivalAirport($db, $tripId, $trip['destination']);
    if (!$arrivalAirport) {
        echo "[Trip $tripId] Pas d'aéroport d'arrivée connu (destination: {$trip['destination']}), on saute la génération de vols.\n";
    }

    foreach ($departures as $dep) {
        $depId = (int) $dep['id'];
        $depDate = $dep['departure_date'];
        $retDate = $dep['return_date'];
        $basePrice = (float) ($dep['price'] ?? $priceFrom);

        // 2) Départ sans villes → ajouter les 10 villes
        $stmt = $db->prepare("SELECT COUNT(*) FROM trip_departure_city_prices WHERE trip_id = ? AND trip_departure_id = ? AND is_active = 1");
        $stmt->execute([$tripId, $depId]);
        $cityCount = (int) $stmt->fetchColumn();

        if ($cityCount === 0) {
            $insCity = $db->prepare("INSERT INTO trip_departure_city_prices (trip_id, trip_departure_id, city_name, total_price, is_active) VALUES (?, ?, ?, ?, 1) ON DUPLICATE KEY UPDATE total_price = VALUES(total_price), is_active = 1");
            foreach ($standardCities as $c) {
                $totalPrice = $basePrice + $c['supplement'];
                $insCity->execute([$tripId, $depId, $c['city_name'], $totalPrice]);
                $stats['cities_added']++;
            }
            echo "[Trip $tripId / Départ $depId] Ajouté 10 villes de départ (base $basePrice €)\n";
        }

        // 3) Pour chaque ville du départ : si pas de vol pour cette ville → en créer un
        $stmt = $db->prepare("SELECT city_name FROM trip_departure_city_prices WHERE trip_id = ? AND trip_departure_id = ? AND is_active = 1");
        $stmt->execute([$tripId, $depId]);
        $cities = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $dateObj = new DateTime($depDate);
        $dateObj->modify('-1 day');
        $flightDepDate = $dateObj->format('Y-m-d');
        $flightArrDate = $depDate;
        $flightRetDepDate = $retDate;
        $dateObj2 = new DateTime($retDate);
        $dateObj2->modify('+1 day');
        $flightRetArrDate = $dateObj2->format('Y-m-d');

        foreach ($cities as $cityName) {
            $airport = $cityToAirport[$cityName] ?? null;
            if (!$airport) continue;

            $dMinus2 = (new DateTime($depDate))->modify('-2 days')->format('Y-m-d');
            $stmt = $db->prepare("SELECT COUNT(*) FROM flights WHERE trip_id = ? AND departure_airport = ? AND (departure_date = ? OR departure_date = ? OR departure_date = ?) AND is_active = 1");
            $stmt->execute([$tripId, $airport, $depDate, $flightDepDate, $dMinus2]);
            if ($stmt->fetchColumn() > 0) continue; // déjà un vol pour cette ville

            if (!$arrivalAirport) continue;

            $price = getReasonableFlightPrice($db, $airport, $arrivalAirport, $priceFrom);
            $variation = round($price * (rand(-5, 5) / 100), 2);
            $price = max(50, round($price + $variation, 2));

            $flight = [
                'trip_id' => $tripId,
                'departure_airport' => $airport,
                'arrival_airport' => $arrivalAirport,
                'departure_date' => $flightDepDate,
                'arrival_date' => $flightArrDate,
                'return_date' => $flightRetDepDate,
                'departure_time' => '21:00:00',
                'arrival_time' => '12:00:00',
                'return_departure_date' => $flightRetDepDate,
                'return_arrival_date' => $flightRetArrDate,
                'return_departure_time' => '17:00:00',
                'return_arrival_time' => '06:30:00',
                'airline' => 'Mixed',
                'outbound_duration' => '12h00',
                'outbound_stops' => 1,
                'return_duration' => '13h30',
                'return_stops' => 1,
                'price' => $price,
            ];
            try {
                insertFlight($db, $flight);
                $stats['flights_added']++;
                echo "[Trip $tripId / Départ $depId] Vol ajouté: $airport → $arrivalAirport ($cityName) {$price} €\n";
            } catch (Exception $e) {
                echo "[Trip $tripId / Départ $depId] Erreur vol $airport: " . $e->getMessage() . "\n";
            }
        }
    }
}

echo "\n=== RÉSUMÉ ===\n";
echo "Départs créés: {$stats['departures_created']}\n";
echo "Villes (lignes) ajoutées: {$stats['cities_added']}\n";
echo "Vols ajoutés: {$stats['flights_added']}\n";
