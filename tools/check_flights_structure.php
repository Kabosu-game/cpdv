<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Vérifier la structure de la table flights
$columns = $db->query("SHOW COLUMNS FROM flights")->fetchAll(PDO::FETCH_ASSOC);

echo "=== Structure de la table flights ===\n";
foreach ($columns as $col) {
    echo $col['Field'] . " (" . $col['Type'] . ")\n";
}

// Vérifier les vols pour le voyage 76
echo "\n=== Vérification des vols pour le voyage 76 ===\n";
$stmt = $db->prepare("SELECT * FROM flights WHERE trip_id = 76 AND is_active = 1 LIMIT 3");
$stmt->execute();
$flights = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Nombre de vols trouvés: " . count($flights) . "\n";
if (count($flights) > 0) {
    echo "\nPremier vol:\n";
    foreach ($flights[0] as $key => $value) {
        echo "  $key: $value\n";
    }
}

