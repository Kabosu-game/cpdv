<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Voyages en Afrique pour lesquels j'ai généré des vols
$tripsGenerated = [
    74 => "Farniente & safari au Kenya",
    75 => "Kenya, en piste !",
    79 => "Circuit marocain : Marrakech, Essaouira et Agafay",
    83 => "Les baroudeuses en Namibie",
    85 => "Escapade Sénégalaise",
    87 => "Zanzibar, welcome to paradise !",
    150 => "Louxor j'adore",
    151 => "Des pyramides aux rives du Nil"
];

echo "=== Voyages pour lesquels j'ai généré des vols ===\n\n";

$totalFlights = 0;
foreach ($tripsGenerated as $tripId => $title) {
    $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM flights WHERE trip_id = ? AND is_active = 1");
    $stmt->execute([$tripId]);
    $flights = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $stmt2 = $db->prepare("SELECT COUNT(*) as cnt FROM trip_departures WHERE trip_id = ? AND is_active = 1");
    $stmt2->execute([$tripId]);
    $departures = $stmt2->fetch(PDO::FETCH_ASSOC);
    
    echo "ID $tripId - $title\n";
    echo "  Départs actifs: " . $departures['cnt'] . "\n";
    echo "  Vols générés: " . $flights['cnt'] . "\n";
    echo "  Vols par départ: " . ($departures['cnt'] > 0 ? round($flights['cnt'] / $departures['cnt'], 1) : 0) . "\n\n";
    
    $totalFlights += $flights['cnt'];
}

echo "=== RÉSUMÉ ===\n";
echo "Nombre de voyages: " . count($tripsGenerated) . "\n";
echo "Total de vols générés: $totalFlights\n";

