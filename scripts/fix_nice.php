<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Corriger Nice avec les prix exacts
$db->exec("UPDATE flights SET price = 0 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'NCE' AND departure_time = '13:20:00'");
$db->exec("UPDATE flights SET price = 5 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'NCE' AND departure_time = '06:40:00'");

echo "Nice corrigé: +0€ et +5€\n";

// Vérification
$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'NCE' ORDER BY price");
$stmt->execute();
foreach ($stmt->fetchAll() as $r) {
    echo "- " . $r['departure_time'] . " : +" . $r['price'] . "€\n";
}
