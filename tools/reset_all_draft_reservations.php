<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Réinitialiser TOUTES les réservations en brouillon avec step_completed > 0 mais sans départ
$stmt = $db->prepare("
    UPDATE reservations 
    SET step_completed = 0
    WHERE status = 'draft' 
    AND step_completed > 0
    AND departure_id IS NULL
");
$stmt->execute();
$affected = $stmt->rowCount();

echo "=== Réinitialisation des réservations en brouillon ===\n";
echo "Réservations réinitialisées: $affected\n";

// Afficher les réservations restantes avec step_completed > 0
$stmt2 = $db->prepare("
    SELECT id, user_id, trip_id, step_completed, departure_id, status
    FROM reservations 
    WHERE status = 'draft' 
    AND step_completed > 0
    ORDER BY id DESC
    LIMIT 10
");
$stmt2->execute();
$remaining = $stmt2->fetchAll(PDO::FETCH_ASSOC);

echo "\nRéservations restantes avec step_completed > 0:\n";
foreach ($remaining as $res) {
    echo "  ID {$res['id']} - Trip {$res['trip_id']} - step_completed: {$res['step_completed']} - departure_id: " . ($res['departure_id'] ?? 'NULL') . "\n";
}

