<?php
/**
 * Diagnostic : voyages qui auraient une page "vide" (sans départs futurs visibles, ou sans villes/vols).
 * À lancer en CLI : php tools/check_pages_vides.php
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();
$today = (new DateTime())->format('Y-m-d');

echo "=== Diagnostic pages voyages (départs futurs, villes, vols) ===\n";
echo "Date du jour (PHP): $today\n\n";

$stmt = $db->query("SELECT id, title, destination FROM trips WHERE is_active = 1 ORDER BY id");
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sansDepartFutur = [];
$avecDepartSansVilles = [];
$avecDepartSansVols = [];

foreach ($trips as $trip) {
    $tripId = (int) $trip['id'];
    $stmt = $db->prepare("SELECT id, departure_date FROM trip_departures WHERE trip_id = ? AND is_active = 1 AND departure_date >= ? ORDER BY departure_date ASC");
    $stmt->execute([$tripId, $today]);
    $futureDep = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($futureDep)) {
        $sansDepartFutur[] = ['id' => $tripId, 'title' => $trip['title']];
        continue;
    }

    foreach ($futureDep as $dep) {
        $depId = (int) $dep['id'];
        $stmt = $db->prepare("SELECT COUNT(*) FROM trip_departure_city_prices WHERE trip_id = ? AND trip_departure_id = ? AND is_active = 1");
        $stmt->execute([$tripId, $depId]);
        $nbVilles = (int) $stmt->fetchColumn();
        if ($nbVilles === 0) {
            $avecDepartSansVilles[] = ['trip_id' => $tripId, 'title' => $trip['title'], 'dep_id' => $depId, 'date' => $dep['departure_date']];
        }

        $depDate = $dep['departure_date'];
        $dMinus1 = (new DateTime($depDate))->modify('-1 day')->format('Y-m-d');
        $dMinus2 = (new DateTime($depDate))->modify('-2 days')->format('Y-m-d');
        $stmt = $db->prepare("SELECT COUNT(*) FROM flights WHERE trip_id = ? AND is_active = 1 AND (departure_date = ? OR departure_date = ? OR departure_date = ?)");
        $stmt->execute([$tripId, $depDate, $dMinus1, $dMinus2]);
        $nbVols = (int) $stmt->fetchColumn();
        if ($nbVols === 0) {
            $avecDepartSansVols[] = ['trip_id' => $tripId, 'title' => $trip['title'], 'dep_id' => $depId, 'date' => $depDate];
        }
    }
}

echo "Voyages SANS aucun départ futur (page sans dates/ville/vol) : " . count($sansDepartFutur) . "\n";
foreach (array_slice($sansDepartFutur, 0, 20) as $t) {
    echo "  - Trip {$t['id']}: {$t['title']}\n";
}
if (count($sansDepartFutur) > 20) echo "  ... et " . (count($sansDepartFutur) - 20) . " autres\n";

echo "\nDéparts futurs SANS villes de départ : " . count($avecDepartSansVilles) . "\n";
foreach (array_slice($avecDepartSansVilles, 0, 10) as $t) {
    echo "  - Trip {$t['trip_id']} / Départ {$t['dep_id']} ({$t['date']}): {$t['title']}\n";
}
if (count($avecDepartSansVilles) > 10) echo "  ... et " . (count($avecDepartSansVilles) - 10) . " autres\n";

echo "\nDéparts futurs SANS vols : " . count($avecDepartSansVols) . "\n";
foreach (array_slice($avecDepartSansVols, 0, 10) as $t) {
    echo "  - Trip {$t['trip_id']} / Départ {$t['dep_id']} ({$t['date']}): {$t['title']}\n";
}
if (count($avecDepartSansVols) > 10) echo "  ... et " . (count($avecDepartSansVols) - 10) . " autres\n";

echo "\n--- Pour remplir les vides, exécuter : php tools/fill_missing_departures_cities_flights.php\n";
