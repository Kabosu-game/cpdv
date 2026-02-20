<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;

$departures = [
    // Départ 3 : 10/04/2026 → 13/04/2026
    [
        'departure_date' => '2026-04-10',
        'return_date' => '2026-04-13',
        'base_price' => 695.00,
    ],
    // Départ 4 : 01/05/2026 → 04/05/2026
    [
        'departure_date' => '2026-05-01',
        'return_date' => '2026-05-04',
        'base_price' => 675.00,
    ],
    // Départ 5 : 05/06/2026 → 08/06/2026
    [
        'departure_date' => '2026-06-05',
        'return_date' => '2026-06-08',
        'base_price' => 705.00,
    ],
    // Départ 6 : 03/07/2026 → 06/07/2026
    [
        'departure_date' => '2026-07-03',
        'return_date' => '2026-07-06',
        'base_price' => 755.00,
    ],
    // Départ 7 : 07/08/2026 → 10/08/2026
    [
        'departure_date' => '2026-08-07',
        'return_date' => '2026-08-10',
        'base_price' => 705.00,
    ],
    // Départ 8 : 04/09/2026 → 07/09/2026
    [
        'departure_date' => '2026-09-04',
        'return_date' => '2026-09-07',
        'base_price' => 640.00,
    ],
    // Départ 9 : 16/10/2026 → 19/10/2026
    [
        'departure_date' => '2026-10-16',
        'return_date' => '2026-10-19',
        'base_price' => 680.00,
    ],
    // Départ 10 : 06/11/2026 → 09/11/2026
    [
        'departure_date' => '2026-11-06',
        'return_date' => '2026-11-09',
        'base_price' => 625.00,
    ],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare(
        'INSERT INTO trip_departures (trip_id, departure_date, return_date, base_price, available_seats, is_active) '
        . 'VALUES (?, ?, ?, ?, 20, 1)'
    );
    
    foreach ($departures as $dep) {
        // Vérifier si le départ existe déjà
        $check = $db->prepare('SELECT id FROM trip_departures WHERE trip_id = ? AND departure_date = ?');
        $check->execute([$tripId, $dep['departure_date']]);
        
        if ($check->rowCount() === 0) {
            $stmt->execute([$tripId, $dep['departure_date'], $dep['return_date'], $dep['base_price']]);
            echo "Créé : " . $dep['departure_date'] . " → " . $dep['return_date'] . " (" . $dep['base_price'] . "€)\n";
        } else {
            echo "Existe déjà : " . $dep['departure_date'] . " → " . $dep['return_date'] . "\n";
        }
    }
    
    $db->commit();
    echo "\nDéparts créés avec succès !\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Erreur : ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

// Vérification
$stmt = $db->prepare('SELECT departure_date, return_date, base_price FROM trip_departures WHERE trip_id = ? ORDER BY departure_date');
$stmt->execute([$tripId]);
echo "\nTous les départs pour Trip 149 :\n";
foreach ($stmt->fetchAll() as $row) {
    echo "- " . $row['departure_date'] . " → " . $row['return_date'] . " : " . $row['base_price'] . "€\n";
}
