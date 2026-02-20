<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Trouver toutes les réservations en brouillon avec step_completed >= 3 mais sans données complètes
$stmt = $db->prepare("
    SELECT id, user_id, trip_id, step_completed, departure_id, insurance_price, status
    FROM reservations 
    WHERE status = 'draft' 
    AND step_completed >= 3
    AND (departure_id IS NULL OR insurance_price IS NULL)
    ORDER BY id DESC
");
$stmt->execute();
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "=== Réservations en brouillon avec step_completed incorrect ===\n";
echo "Nombre trouvé: " . count($reservations) . "\n\n";

$fixed = 0;
foreach ($reservations as $res) {
    echo "Réservation ID {$res['id']} - Trip {$res['trip_id']} - User {$res['user_id']}\n";
    echo "  step_completed: {$res['step_completed']}\n";
    echo "  departure_id: " . ($res['departure_id'] ?? 'NULL') . "\n";
    echo "  insurance_price: " . ($res['insurance_price'] ?? 'NULL') . "\n";
    
    // Réinitialiser à 0
    $updateStmt = $db->prepare("UPDATE reservations SET step_completed = 0 WHERE id = ?");
    $updateStmt->execute([$res['id']]);
    $fixed++;
    echo "  ✅ Réinitialisé à step_completed = 0\n\n";
}

echo "=== RÉSUMÉ ===\n";
echo "Réservations corrigées: $fixed\n";

