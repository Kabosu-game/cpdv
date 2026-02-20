<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$stmt = $db->query("SELECT COUNT(*) as total FROM flights WHERE departure_airport LIKE '%mixed%' OR arrival_airport LIKE '%mixed%'");
$count = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Nombre de vols avec 'mixed': " . $count['total'] . "\n";

$stmt2 = $db->query("SELECT COUNT(*) as total FROM flights");
$count2 = $stmt2->fetch(PDO::FETCH_ASSOC);
echo "Nombre total de vols: " . $count2['total'] . "\n";
