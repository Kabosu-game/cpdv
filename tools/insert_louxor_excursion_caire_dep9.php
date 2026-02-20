<?php

/**
 * Script pour insérer l'excursion optionnelle au Caire pour "Louxor j'adore"
 * Pour le départ: 2026-05-23 → 2026-05-30
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripTitle = "Louxor j'adore";
$stmt = $db->prepare("SELECT id, title FROM trips WHERE title = ? LIMIT 1");
$stmt->execute([$tripTitle]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    echo "ERREUR: Voyage '{$tripTitle}' non trouve!\n";
    exit(1);
}

$tripId = $trip['id'];
$departureDate = '2026-05-23';
$returnDate = '2026-05-30';

echo "Voyage trouve: ID {$tripId} - {$trip['title']}\n";
echo "Depart: {$departureDate} → {$returnDate}\n\n";

// Récupérer l'ID du départ
$depStmt = $db->prepare("SELECT id FROM trip_departures WHERE trip_id = ? AND departure_date = ? LIMIT 1");
$depStmt->execute([$tripId, $departureDate]);
$departure = $depStmt->fetch(PDO::FETCH_ASSOC);

if (!$departure) {
    echo "ERREUR: Depart non trouve pour cette date!\n";
    exit(1);
}

$departureId = $departure['id'];
echo "Depart trouve: ID {$departureId}\n\n";

// Créer la table trip_departure_extras si elle n'existe pas
$db->exec("CREATE TABLE IF NOT EXISTS trip_departure_extras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_departure_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL DEFAULT 0,
    max_participants INT DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_departure_id) REFERENCES trip_departures(id) ON DELETE CASCADE,
    INDEX idx_trip_departure_id (trip_departure_id),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

// Données de l'excursion
$excursion = [
    'name' => 'Excursion journée au Caire',
    'description' => 'Envol très matinal (7h) pour une découverte des lieux les plus célèbres de la capitale égyptienne : A votre arrivée au Caire, transfert pour la visite du site des Pyramides de Gizeh et du Sphinx. Après le déjeuner, direction le Grand Musée Egyptien et son fameux trésor de Toutankhamon. Retour par avion à Louxor en fin de journée. (Possibilité d\'inversion du programme). Excursion non privative.',
    'price' => 390.00,
    'max_participants' => 12,
    'sort_order' => 1
];

// Vérifier si l'excursion existe déjà
$checkStmt = $db->prepare("SELECT id FROM trip_departure_extras WHERE trip_departure_id = ? AND name = ?");
$checkStmt->execute([$departureId, $excursion['name']]);
$existing = $checkStmt->fetch(PDO::FETCH_ASSOC);

if ($existing) {
    // Mettre à jour
    $updateStmt = $db->prepare("
        UPDATE trip_departure_extras 
        SET description = ?, price = ?, max_participants = ?, sort_order = ?
        WHERE id = ?
    ");
    $updateStmt->execute([
        $excursion['description'],
        $excursion['price'],
        $excursion['max_participants'],
        $excursion['sort_order'],
        $existing['id']
    ]);
    echo "Excursion mise a jour: ID {$existing['id']}\n";
    echo "Nom: {$excursion['name']}\n";
    echo "Prix: {$excursion['price']} EUR\n";
    echo "Max participants: {$excursion['max_participants']}\n";
} else {
    // Insérer
    $insertStmt = $db->prepare("
        INSERT INTO trip_departure_extras (trip_departure_id, name, description, price, max_participants, sort_order, is_active)
        VALUES (?, ?, ?, ?, ?, ?, 1)
    ");
    $insertStmt->execute([
        $departureId,
        $excursion['name'],
        $excursion['description'],
        $excursion['price'],
        $excursion['max_participants'],
        $excursion['sort_order']
    ]);
    $newId = $db->lastInsertId();
    echo "Excursion inseree avec succes!\n";
    echo "ID: {$newId}\n";
    echo "Nom: {$excursion['name']}\n";
    echo "Prix: {$excursion['price']} EUR\n";
    echo "Max participants: {$excursion['max_participants']}\n";
}

echo "\n=== RESULTAT ===\n";
echo "Excursion au Caire enregistree pour le depart {$departureDate} → {$returnDate}\n";

?>

