<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 149;

// SEULEMENT les 10 départs que tu m'as fournis
$departures = [
    // Départ 1: 13/02/2026 → 16/02/2026
    [
        'departure_date' => '2026-02-13',
        'return_date' => '2026-02-16',
        'price' => 715.00,
        'original_price' => null, // Pas de promo
    ],
    // Départ 2: 13/03/2026 → 16/03/2026
    [
        'departure_date' => '2026-03-13',
        'return_date' => '2026-03-16',
        'price' => 700.00,
        'original_price' => 670.00, // Offre de lancement
    ],
    // Départ 3: 10/04/2026 → 13/04/2026
    [
        'departure_date' => '2026-04-10',
        'return_date' => '2026-04-13',
        'price' => 725.00,
        'original_price' => 695.00, // Offre de lancement
    ],
    // Départ 4: 01/05/2026 → 04/05/2026
    [
        'departure_date' => '2026-05-01',
        'return_date' => '2026-05-04',
        'price' => 705.00,
        'original_price' => 675.00, // Offre de lancement
    ],
    // Départ 5: 05/06/2026 → 08/06/2026
    [
        'departure_date' => '2026-06-05',
        'return_date' => '2026-06-08',
        'price' => 735.00,
        'original_price' => 705.00, // Offre de lancement
    ],
    // Départ 6: 03/07/2026 → 06/07/2026
    [
        'departure_date' => '2026-07-03',
        'return_date' => '2026-07-06',
        'price' => 785.00,
        'original_price' => 755.00, // Offre de lancement
    ],
    // Départ 7: 07/08/2026 → 10/08/2026
    [
        'departure_date' => '2026-08-07',
        'return_date' => '2026-08-10',
        'price' => 735.00,
        'original_price' => 705.00, // Offre de lancement
    ],
    // Départ 8: 04/09/2026 → 07/09/2026
    [
        'departure_date' => '2026-09-04',
        'return_date' => '2026-09-07',
        'price' => 670.00,
        'original_price' => 640.00, // Offre de lancement
    ],
    // Départ 9: 16/10/2026 → 19/10/2026
    [
        'departure_date' => '2026-10-16',
        'return_date' => '2026-10-19',
        'price' => 710.00,
        'original_price' => 680.00, // Offre de lancement
    ],
    // Départ 10: 06/11/2026 → 09/11/2026
    [
        'departure_date' => '2026-11-06',
        'return_date' => '2026-11-09',
        'price' => 655.00,
        'original_price' => 625.00, // Offre de lancement
    ],
];

$db->beginTransaction();
try {
    foreach ($departures as $index => $departure) {
        $stmt = $db->prepare(
            'UPDATE trip_departures SET price = ?, original_price = ? 
             WHERE trip_id = ? AND departure_date = ? AND return_date = ?'
        );
        
        $result = $stmt->execute([
            $departure['price'],
            $departure['original_price'],
            $tripId,
            $departure['departure_date'],
            $departure['return_date']
        ]);
        
        if ($result) {
            echo sprintf(
                "Départ %d (%s → %s) mis à jour : %.0f€ (%.0f€ promo)\n",
                $index + 1,
                $departure['departure_date'],
                $departure['return_date'],
                $departure['price'],
                $departure['original_price'] ?? 0
            );
        } else {
            echo sprintf(
                "ERREUR: Départ %d (%s → %s) non trouvé\n",
                $index + 1,
                $departure['departure_date'],
                $departure['return_date']
            );
        }
    }
    
    $db->commit();
    echo "\nMise à jour terminée !\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, 'Update failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}

// Vérification - SEULEMENT les 10 départs
echo "\nVérification des 10 départs mis à jour :\n";
$stmt = $db->prepare('SELECT departure_date, return_date, price, original_price FROM trip_departures WHERE trip_id = ? AND departure_date IN (?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ORDER BY departure_date');
$stmt->execute([$tripId, '2026-02-13', '2026-03-13', '2026-04-10', '2026-05-01', '2026-06-05', '2026-07-03', '2026-08-07', '2026-09-04', '2026-10-16', '2026-11-06']);
foreach ($stmt->fetchAll() as $row) {
    echo sprintf(
        "%s → %s : %.0f€ (%.0f€ promo)\n",
        $row['departure_date'],
        $row['return_date'],
        $row['price'],
        $row['original_price'] ?? 0
    );
}
