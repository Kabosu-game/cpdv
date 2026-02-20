<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Liste (non exhaustive) des pays africains tels qu'ils apparaissent dans la colonne `destination`
$africaCountries = [
    'Algérie','Angola','Bénin','Botswana','Burkina Faso','Burundi','Cameroun','Cap-Vert','Comores','Congo','Côte d\'Ivoire',
    'Djibouti','Égypte','Éthiopie','Gabon','Gambie','Ghana','Guinée','Guinée-Bissau','Kenya','Lesotho','Libéria','Libye',
    'Madagascar','Malawi','Mali','Mauritanie','Maurice','Maroc','Mozambique','Namibie','Niger','Nigéria','Ouganda','Rwanda',
    'Sénégal','Seychelles','Sierra Leone','Somalie','Soudan','Soudan du Sud','Swaziland','Tanzanie','Togo','Tunisie','Zambie','Zimbabwe',
    'Afrique du Sud'
];

// Aéroports de départ à générer (mêmes que les scripts existants)
$departureAirports = ['CDG','BRU','MRS','TLS','BOD','NTE','LYS','NCE'];

function getReasonablePrice(PDO $db, $depAirport, $arrAirport, $tripPriceFrom) {
    // 1) avg for same route
    $stmt = $db->prepare("SELECT AVG(price) AS avgp FROM flights WHERE departure_airport = ? AND arrival_airport = ? AND price > 0");
    $stmt->execute([$depAirport, $arrAirport]);
    $avg = $stmt->fetchColumn();
    if ($avg && $avg > 0) return round($avg, 2);

    // 2) avg for same arrival
    $stmt = $db->prepare("SELECT AVG(price) AS avgp FROM flights WHERE arrival_airport = ? AND price > 0");
    $stmt->execute([$arrAirport]);
    $avg = $stmt->fetchColumn();
    if ($avg && $avg > 0) return round($avg, 2);

    // 3) avg for same departure
    $stmt = $db->prepare("SELECT AVG(price) AS avgp FROM flights WHERE departure_airport = ? AND price > 0");
    $stmt->execute([$depAirport]);
    $avg = $stmt->fetchColumn();
    if ($avg && $avg > 0) return round($avg, 2);

    // 4) fallback to a fraction of the trip base price or a default
    if ($tripPriceFrom && $tripPriceFrom > 0) {
        $fallback = max(80, round($tripPriceFrom * 0.25, 2));
    } else {
        $fallback = 350.00;
    }

    return $fallback;
}

// Récupérer les voyages dont la destination est en Afrique
$inClause = implode(',', array_fill(0, count($africaCountries), '?'));
$stmt = $db->prepare("SELECT id, title, destination, price_from FROM trips WHERE destination IN ($inClause) AND is_active = 1");
$stmt->execute($africaCountries);
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($trips)) {
    echo "Aucun voyage africain trouvé (vérifiez la liste des pays).\n";
    exit;
}

$totalInserted = 0;
foreach ($trips as $trip) {
    $tripId = $trip['id'];
    $arrivalAirport = null;
    // Essayer de deviner l'aéroport d'arrivée depuis les scripts existants ou depuis le champ destination
    // Par défaut on utilisera l'aéroport principal pour quelques pays connus
    $country = $trip['destination'];
    $countryMap = [
        'Égypte' => 'CAI', 'Maroc' => 'RAK', 'Kenya' => 'NBO', 'Namibie' => 'WDH', 'Sénégal' => 'DSS',
        'Afrique du Sud' => 'CPT', 'Tunisie' => 'TUN', 'Maurice' => 'MRU', 'Mozambique' => 'MPM'
    ];
    if (isset($countryMap[$country])) $arrivalAirport = $countryMap[$country];

    echo "\n=== Trip: {$trip['title']} (ID: $tripId) - Destination: $country ===\n";

    // Récupérer départs
    $stmt = $db->prepare("SELECT id, departure_date, return_date FROM trip_departures WHERE trip_id = ? AND is_active = 1 ORDER BY departure_date ASC");
    $stmt->execute([$tripId]);
    $departures = $stmt->fetchAll(PDO::FETCH_ASSOC);
    if (empty($departures)) {
        echo "  Aucun départ actif trouvé.\n";
        continue;
    }

    foreach ($departures as $dep) {
        $depId = $dep['id'];
        $depDate = new DateTime($dep['departure_date']);
        $retDate = new DateTime($dep['return_date']);

        $flightDepartureDate = (clone $depDate)->modify('-1 day')->format('Y-m-d');
        $flightArrivalDate = $depDate->format('Y-m-d');
        $flightReturnDepartureDate = $retDate->format('Y-m-d');
        $flightReturnArrivalDate = (clone $retDate)->modify('+1 day')->format('Y-m-d');

        foreach ($departureAirports as $depAirport) {
            // Déterminer arrivalAirport if not set: try lookup of existing flights for this trip
            if (!$arrivalAirport) {
                $stmtA = $db->prepare("SELECT arrival_airport FROM flights WHERE trip_id = ? LIMIT 1");
                $stmtA->execute([$tripId]);
                $arrivalAirport = $stmtA->fetchColumn() ?: null;
                if (!$arrivalAirport) {
                    // fallback: skip this trip if we cannot determine an arrival airport
                    echo "  ⚠ Impossible de déterminer l'aéroport d'arrivée pour le trip $tripId, saut.\n";
                    break 1;
                }
            }

            // Eviter les doublons (même départ, même aéroport)
            $check = $db->prepare("SELECT COUNT(1) FROM flights WHERE trip_departure_id = ? AND departure_airport = ? AND arrival_airport = ? AND departure_date = ?");
            $check->execute([$depId, $depAirport, $arrivalAirport, $flightDepartureDate]);
            if ($check->fetchColumn() > 0) {
                echo "  Déjà des vols pour departure_id $depId depuis $depAirport -> $arrivalAirport, skip.\n";
                continue;
            }

            // Construire un vol simple (adapté depuis les scripts existants)
            $flight = [
                'trip_id' => $tripId,
                'trip_departure_id' => $depId,
                'departure_airport' => $depAirport,
                'arrival_airport' => $arrivalAirport,
                'departure_date' => $flightDepartureDate,
                'arrival_date' => $flightArrivalDate,
                'departure_time' => '21:00:00',
                'arrival_time' => '12:00:00',
                'return_departure_date' => $flightReturnDepartureDate,
                'return_arrival_date' => $flightReturnArrivalDate,
                'return_departure_time' => '17:00:00',
                'return_arrival_time' => '06:30:00',
                'airline' => 'Mixed',
                'outbound_duration' => '13h00',
                'outbound_stops' => 1,
                'return_duration' => '14h30',
                'return_stops' => 1,
            ];

            // Calculer prix raisonnable
            $price = getReasonablePrice($db, $depAirport, $arrivalAirport, $trip['price_from']);
            // Petite variation aléatoire pour éviter prix identiques
            $variation = round(($price * (rand(-7, 7) / 100)), 2);
            $flight['price'] = max(50, round($price + $variation, 2));

            // Insertion
            $cols = [];
            $vals = [];
            $ph = [];
            $columns = $db->query("SHOW COLUMNS FROM flights")->fetchAll(PDO::FETCH_COLUMN);
            foreach ($columns as $col) {
                if (array_key_exists($col, $flight)) {
                    $cols[] = $col;
                    $vals[] = $flight[$col];
                    $ph[] = '?';
                }
            }
            if (in_array('is_active', $columns) && !in_array('is_active', $cols)) {
                $cols[] = 'is_active'; $vals[] = 1; $ph[] = '?';
            }
            if (in_array('created_at', $columns) && !in_array('created_at', $cols)) {
                $cols[] = 'created_at'; $vals[] = date('Y-m-d H:i:s'); $ph[] = '?';
            }

            if (empty($cols)) {
                echo "  Aucune colonne valide pour insertion, skip.\n";
                continue;
            }

            $sql = "INSERT INTO flights (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $ph) . ")";
            try {
                $stmtIns = $db->prepare($sql);
                $stmtIns->execute($vals);
                $totalInserted++;
                echo "  + Vol inséré: departure_id $depId ($depAirport -> $arrivalAirport) prix: {$flight['price']}\n";
            } catch (PDOException $e) {
                echo "  ❌ Erreur insertion departure_id $depId: " . $e->getMessage() . "\n";
            }
        }
    }
}

echo "\n=== FIN: vols insérés: $totalInserted ===\n";

?>
