<?php
/**
 * Insère l'assurance "Assurance TOUS RISQUES" (100 €) pour tous les voyages.
 * À exécuter une fois :
 *   - En ligne de commande : php scripts/insert_assurance_tous_risques_all_trips.php
 *   - Ou dans le navigateur : http://localhost/copineenvoyage_vf/scripts/insert_assurance_tous_risques_all_trips.php
 */

$isCli = (php_sapi_name() === 'cli');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Créer la table si elle n'existe pas
$db->exec("CREATE TABLE IF NOT EXISTS trip_insurances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) DEFAULT 0,
    logo_url VARCHAR(255),
    features TEXT,
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_trip_id (trip_id),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$name = 'Assurance TOUS RISQUES';
$description = 'Assurance complète pour votre voyage';
$price = 100.00;
$features = implode("\n", [
    'Annulation pour toute cause personnelle justifiée',
    'Couverture frais médicaux importants',
    'Assurance départs manqués, bagages abîmés',
    'Assistance téléphonique 24/24 et 7j/7'
]);

// Récupérer tous les voyages
$stmt = $db->query("SELECT id FROM trips ORDER BY id");
$trips = $stmt->fetchAll(PDO::FETCH_COLUMN);

if (empty($trips)) {
    if ($isCli) {
        echo "Aucun voyage trouvé.\n";
    } else {
        header('Content-Type: text/html; charset=utf-8');
        echo "<!DOCTYPE html><html><head><meta charset=\"utf-8\"><title>Assurance TOUS RISQUES</title></head><body><p>Aucun voyage trouvé.</p></body></html>";
    }
    exit(0);
}

$inserted = 0;
$skipped = 0;

$checkStmt = $db->prepare("SELECT 1 FROM trip_insurances WHERE trip_id = ? AND name = ? LIMIT 1");
$insertStmt = $db->prepare("
    INSERT INTO trip_insurances (trip_id, name, description, price, features, is_active, sort_order)
    VALUES (?, ?, ?, ?, ?, 1, 0)
");

foreach ($trips as $tripId) {
    $checkStmt->execute([$tripId, $name]);
    if ($checkStmt->fetchColumn()) {
        $skipped++;
        continue;
    }
    $insertStmt->execute([$tripId, $name, $description, $price, $features]);
    $inserted++;
}

if ($isCli) {
    echo "Terminé. Voyages : " . count($trips) . ", assurances insérées : $inserted, déjà présentes : $skipped.\n";
} else {
    header('Content-Type: text/html; charset=utf-8');
    echo "<!DOCTYPE html><html><head><meta charset=\"utf-8\"><title>Assurance TOUS RISQUES</title></head><body>";
    echo "<h1>Assurance TOUS RISQUES</h1>";
    echo "<p><strong>Terminé.</strong> Voyages : " . count($trips) . ", assurances insérées : <strong>" . $inserted . "</strong>, déjà présentes : " . $skipped . ".</p>";
    echo "<p><a href=\"../admin/trips\">Retour aux voyages</a></p></body></html>";
}
