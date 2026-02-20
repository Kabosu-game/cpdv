<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$stmt = $db->query("SELECT DISTINCT destination FROM trips ORDER BY destination");
$rows = $stmt->fetchAll(PDO::FETCH_COLUMN);

if (empty($rows)) {
    echo "Aucune destination trouvée dans la table trips.\n";
    exit(0);
}

echo "Destinations trouvées:\n";
foreach ($rows as $r) {
    echo " - " . ($r === null ? 'NULL' : $r) . "\n";
}

?>
