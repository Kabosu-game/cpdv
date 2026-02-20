<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

echo "=== Compagnies avec 'mixed' ===\n";
$stmt = $db->query("SELECT DISTINCT airline FROM flights WHERE airline LIKE '%mixed%' LIMIT 10");
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo $r['airline'] . "\n";
}

echo "\n=== Exemples de vraies compagnies ===\n";
$stmt2 = $db->query("SELECT DISTINCT airline FROM flights WHERE airline NOT LIKE '%mixed%' LIMIT 10");
foreach ($stmt2->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo $r['airline'] . "\n";
}
