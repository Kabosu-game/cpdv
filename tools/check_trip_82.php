<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 82;

echo "=== Voyage ID $tripId ===\n";

// Récupérer le voyage
$stmt = $db->prepare("SELECT id, title FROM trips WHERE id = ?");
$stmt->execute([$tripId]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if ($trip) {
    echo "Titre: " . $trip['title'] . "\n\n";
    
    // Vérifier les départs
    $stmt2 = $db->prepare("SELECT id, departure_date, return_date, price, is_active FROM trip_departures WHERE trip_id = ? ORDER BY departure_date ASC");
    $stmt2->execute([$tripId]);
    $departures = $stmt2->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Départs: " . count($departures) . "\n";
    
    if (count($departures) > 0) {
        echo "\nListe des départs:\n";
        foreach ($departures as $dep) {
            $status = $dep['is_active'] ? 'ACTIF' : 'INACTIF';
            echo "  - ID " . $dep['id'] . ": " . $dep['departure_date'] . " → " . ($dep['return_date'] ?? 'N/A') . " - Prix: " . ($dep['price'] ?? 'N/A') . " € ($status)\n";
        }
        
        // Vérifier les vols pour le premier départ actif
        $activeDepartures = array_filter($departures, function($d) { return $d['is_active']; });
        if (count($activeDepartures) > 0) {
            $firstDep = reset($activeDepartures);
            echo "\n=== Vérification vols pour le premier départ actif (ID " . $firstDep['id'] . ") ===\n";
            
            $departureDate = $firstDep['departure_date'];
            $dateObj = new DateTime($departureDate);
            $dateObj->modify('-1 day');
            $departureDateMinus1 = $dateObj->format('Y-m-d');
            $dateObj->modify('-1 day');
            $departureDateMinus2 = $dateObj->format('Y-m-d');
            
            $stmt3 = $db->prepare("
                SELECT COUNT(*) as cnt
                FROM flights 
                WHERE trip_id = ? 
                AND (departure_date = ? OR departure_date = ? OR departure_date = ?)
                AND is_active = 1
            ");
            $stmt3->execute([$tripId, $departureDate, $departureDateMinus1, $departureDateMinus2]);
            $flightsCount = $stmt3->fetch(PDO::FETCH_ASSOC);
            
            echo "Vols trouvés: " . $flightsCount['cnt'] . "\n";
            
            // Vérifier les excursions
            $stmt4 = $db->prepare("
                SELECT COUNT(*) as cnt
                FROM trip_departure_extras
                WHERE trip_id = ? AND trip_departure_id = ? AND is_active = 1
            ");
            $stmt4->execute([$tripId, $firstDep['id']]);
            $extrasCount = $stmt4->fetch(PDO::FETCH_ASSOC);
            
            echo "Excursions trouvées: " . $extrasCount['cnt'] . "\n";
        }
    } else {
        echo "⚠️  Aucun départ trouvé !\n";
    }
    
    // Vérifier le total de vols pour ce voyage
    $stmt5 = $db->prepare("SELECT COUNT(*) as cnt FROM flights WHERE trip_id = ? AND is_active = 1");
    $stmt5->execute([$tripId]);
    $totalFlights = $stmt5->fetch(PDO::FETCH_ASSOC);
    echo "\nTotal de vols pour ce voyage: " . $totalFlights['cnt'] . "\n";
} else {
    echo "Voyage non trouvé\n";
}

