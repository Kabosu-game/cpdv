<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

echo "=== Aéroports avec 'mixed' ===\n";
$stmt = $db->query("SELECT DISTINCT departure_airport FROM flights WHERE departure_airport LIKE '%mixed%' LIMIT 10");
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo $r['departure_airport'] . "\n";
}

$stmt2 = $db->query("SELECT DISTINCT arrival_airport FROM flights WHERE arrival_airport LIKE '%mixed%' LIMIT 10");
foreach ($stmt2->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo $r['arrival_airport'] . "\n";
}

echo "\n=== Exemples de vrais aéroports ===\n";
$stmt3 = $db->query("SELECT DISTINCT departure_airport FROM flights WHERE departure_airport NOT LIKE '%mixed%' LIMIT 10");
foreach ($stmt3->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo $r['departure_airport'] . "\n";
}
