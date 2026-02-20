<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$stmt = $db->query("SELECT DISTINCT flight_name FROM flights WHERE flight_name LIKE '%mixed%' LIMIT 10");
echo "Exemples de vols 'mixed':\n";
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo $r['flight_name'] . "\n";
}

echo "\nExemples de vrais noms de vols:\n";
$stmt2 = $db->query("SELECT DISTINCT flight_name FROM flights WHERE flight_name NOT LIKE '%mixed%' LIMIT 10");
foreach ($stmt2->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo $r['flight_name'] . "\n";
}
