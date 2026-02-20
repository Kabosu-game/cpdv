<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

echo "Structure de la table trip_departures :\n";
$stmt = $db->prepare('DESCRIBE trip_departures');
$stmt->execute();
foreach ($stmt->fetchAll() as $row) {
    echo sprintf("%-20s %-20s %s\n", $row['Field'], $row['Type'], $row['Null']);
}

echo "\nDéparts actuels pour Trip 149 :\n";
$stmt = $db->prepare('SELECT * FROM trip_departures WHERE trip_id = 149 ORDER BY departure_date');
$stmt->execute();
$results = $stmt->fetchAll();

if (empty($results)) {
    echo "Aucun départ trouvé pour Trip 149\n";
} else {
    foreach ($results as $row) {
        echo sprintf("ID: %d | %s → %s | Prix: %s\n", 
            $row['id'], 
            $row['departure_date'], 
            $row['return_date'], 
            isset($row['price']) ? $row['price'] : 'N/A'
        );
    }
}
