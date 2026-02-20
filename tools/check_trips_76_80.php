<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$trips = [76, 80];

foreach ($trips as $tripId) {
    echo "=== Voyage ID $tripId ===\n";
    
    $stmt = $db->prepare("SELECT id, title FROM trips WHERE id = ?");
    $stmt->execute([$tripId]);
    $trip = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($trip) {
        echo "Titre: " . $trip['title'] . "\n";
        
        // Vérifier tous les départs (actifs et inactifs)
        $stmt2 = $db->prepare("SELECT id, departure_date, return_date, is_active FROM trip_departures WHERE trip_id = ? ORDER BY departure_date ASC");
        $stmt2->execute([$tripId]);
        $departures = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        
        echo "Départs totaux: " . count($departures) . "\n";
        
        if (count($departures) > 0) {
            echo "Liste des départs:\n";
            foreach ($departures as $dep) {
                $status = $dep['is_active'] ? 'ACTIF' : 'INACTIF';
                echo "  - ID " . $dep['id'] . ": " . $dep['departure_date'] . " → " . ($dep['return_date'] ?? 'N/A') . " ($status)\n";
            }
        } else {
            echo "⚠️  Aucun départ trouvé (ni actif ni inactif)\n";
        }
        
        // Vérifier les vols
        $stmt3 = $db->prepare("SELECT COUNT(*) as cnt FROM flights WHERE trip_id = ? AND is_active = 1");
        $stmt3->execute([$tripId]);
        $flights = $stmt3->fetch(PDO::FETCH_ASSOC);
        echo "Vols existants: " . $flights['cnt'] . "\n";
        
        echo "\n";
    } else {
        echo "Voyage non trouvé\n\n";
    }
}

