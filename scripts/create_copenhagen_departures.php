<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;

$departures = [
    // 13 févr 2026 → 16 févr 2026 : 715€
    ['departure_date' => '2026-02-13', 'return_date' => '2026-02-16', 'price' => 715.00],
    // 13 mars 2026 → 16 mars 2026 : 700€
    ['departure_date' => '2026-03-13', 'return_date' => '2026-03-16', 'price' => 700.00],
    // 10 avr 2026 → 13 avr 2026 : 725€
    ['departure_date' => '2026-04-10', 'return_date' => '2026-04-13', 'price' => 725.00],
    // 1 mai 2026 → 4 mai 2026 : 715€
    ['departure_date' => '2026-05-01', 'return_date' => '2026-05-04', 'price' => 715.00],
    // 5 juin 2026 → 8 juin 2026 : 745€
    ['departure_date' => '2026-06-05', 'return_date' => '2026-06-08', 'price' => 745.00],
    // 3 juil 2026 → 6 juil 2026 : 785€
    ['departure_date' => '2026-07-03', 'return_date' => '2026-07-06', 'price' => 785.00],
    // 7 août 2026 → 10 août 2026 : 735€
    ['departure_date' => '2026-08-07', 'return_date' => '2026-08-10', 'price' => 735.00],
    // 4 sept 2026 → 7 sept 2026 : 670€
    ['departure_date' => '2026-09-04', 'return_date' => '2026-09-07', 'price' => 670.00],
    // 16 oct 2026 → 19 oct 2026 : 710€
    ['departure_date' => '2026-10-16', 'return_date' => '2026-10-19', 'price' => 710.00],
    // 6 nov 2026 → 9 nov 2026 : 655€
    ['departure_date' => '2026-11-06', 'return_date' => '2026-11-09', 'price' => 655.00],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare('INSERT INTO trip_departures (trip_id, departure_date, return_date, price, is_active) VALUES (?, ?, ?, ?, 1)');
    
    foreach ($departures as $dep) {
        $stmt->execute([$tripId, $dep['departure_date'], $dep['return_date'], $dep['price']]);
        echo sprintf("Départ créé: %s → %s (%.0f€)\n", $dep['departure_date'], $dep['return_date'], $dep['price']);
    }
    
    $db->commit();
    echo "\nOK " . count($departures) . " départs créés pour Trip 149\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Insert failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
