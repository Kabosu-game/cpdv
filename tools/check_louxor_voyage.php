<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripTitle = "Louxor j'adore";
$stmt = $db->prepare("SELECT id, title, destination, duration_days FROM trips WHERE title = ? LIMIT 1");
$stmt->execute([$tripTitle]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    echo "ERREUR: Voyage '{$tripTitle}' non trouve!\n";
    exit(1);
}

$tripId = $trip['id'];
echo "=== VOYAGE TROUVE ===\n";
echo "ID: {$tripId}\n";
echo "Titre: {$trip['title']}\n";
echo "Destination: {$trip['destination']}\n";
echo "Duree: {$trip['duration_days']} jours\n\n";

// Vérifier les dates de départ
echo "=== DATES DE DEPART ===\n";
$departuresStmt = $db->prepare("
    SELECT id, departure_date, return_date, price, available_spots, is_active, is_guaranteed
    FROM trip_departures
    WHERE trip_id = ?
    ORDER BY departure_date
");
$departuresStmt->execute([$tripId]);
$departures = $departuresStmt->fetchAll(PDO::FETCH_ASSOC);

if (count($departures) == 0) {
    echo "AUCUNE DATE DE DEPART enregistree pour ce voyage.\n";
} else {
    foreach ($departures as $dep) {
        $status = $dep['is_active'] ? 'ACTIF' : 'INACTIF';
        $guaranteed = $dep['is_guaranteed'] ? ' [GARANTI]' : '';
        echo sprintf(
            "ID %d: %s → %s | Prix: %.2f EUR | Places: %d | %s%s\n",
            $dep['id'],
            $dep['departure_date'],
            $dep['return_date'],
            $dep['price'],
            $dep['available_spots'],
            $status,
            $guaranteed
        );
    }
}

// Vérifier les vols existants
echo "\n=== VOLS EXISTANTS ===\n";
$flightsStmt = $db->prepare("
    SELECT 
        COUNT(*) as total_vols,
        COUNT(DISTINCT departure_airport) as nb_aeroports,
        COUNT(DISTINCT departure_date) as nb_dates
    FROM flights
    WHERE trip_id = ?
");
$flightsStmt->execute([$tripId]);
$stats = $flightsStmt->fetch(PDO::FETCH_ASSOC);

echo "Total de vols: {$stats['total_vols']}\n";
echo "Aeroports de depart: {$stats['nb_aeroports']}\n";
echo "Dates de depart differentes: {$stats['nb_dates']}\n";

if ($stats['total_vols'] > 0) {
    echo "\n=== DETAIL PAR AEROPORT ===\n";
    $airportStmt = $db->prepare("
        SELECT 
            departure_airport,
            COUNT(*) as nb_vols,
            MIN(price) as prix_min,
            MAX(price) as prix_max
        FROM flights
        WHERE trip_id = ?
        GROUP BY departure_airport
        ORDER BY departure_airport
    ");
    $airportStmt->execute([$tripId]);
    $airports = $airportStmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($airports as $airport) {
        echo sprintf(
            "%s: %d vol(s), prix de %.2f EUR a %.2f EUR\n",
            $airport['departure_airport'],
            $airport['nb_vols'],
            $airport['prix_min'],
            $airport['prix_max']
        );
    }
}

?>

