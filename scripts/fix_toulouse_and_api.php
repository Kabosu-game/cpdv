<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Corriger Toulouse : supplément = 290 €
$stmt = $db->prepare("UPDATE flights SET price = 290.00 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'TLS'");
$stmt->execute();
echo "Toulouse corrigé: supplément = 290 €\n";

// Vérification
$stmt = $db->prepare("SELECT departure_airport, price FROM flights WHERE trip_id = 104 AND departure_date = '2026-07-04' ORDER BY price");
$stmt->execute();
echo "\nVols départ 1 (04/07/2026):\n";
foreach ($stmt->fetchAll() as $r) {
    $total = 1645 + floatval($r['price']);
    echo sprintf("- %s : supplément %.2f € → total %.2f €\n", $r['departure_airport'], $r['price'], $total);
}
