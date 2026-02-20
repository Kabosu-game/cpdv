<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$stmt = $db->query("SELECT COUNT(*) as total FROM flights WHERE airline = 'Mixed'");
$count = $stmt->fetch(PDO::FETCH_ASSOC);
echo "Nombre de vols avec compagnie 'Mixed': " . $count['total'] . "\n";

$stmt2 = $db->query("SELECT COUNT(*) as total FROM flights WHERE airline = 'Mixed' AND is_active = 1");
$count2 = $stmt2->fetch(PDO::FETCH_ASSOC);
echo "Nombre de vols actifs avec 'Mixed': " . $count2['total'] . "\n";
