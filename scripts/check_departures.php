<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$stmt = $db->query('SELECT id, departure_date, return_date FROM trip_departures WHERE trip_id = 104 ORDER BY departure_date');
foreach ($stmt->fetchAll() as $r) {
    echo sprintf('Départ %d: %s → %s\n', $r['id'], $r['departure_date'], $r['return_date']);
}
