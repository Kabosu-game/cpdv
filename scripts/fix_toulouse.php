<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$db->exec("UPDATE flights SET price = 0 WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'TLS'");

echo "Toulouse corrigé: +0€\n";

$stmt = $db->prepare("SELECT departure_time, price FROM flights WHERE trip_id = 104 AND departure_date = '2026-07-04' AND departure_airport = 'TLS'");
$stmt->execute();
foreach ($stmt->fetchAll() as $r) {
    echo "- " . $r['departure_time'] . " : +" . $r['price'] . "€\n";
}
