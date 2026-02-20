<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

// Réinitialiser TOUTES les réservations en brouillon à step_completed = 0
// Cela garantit que tous les voyages commencent par l'étape 1 au chargement
$stmt = $db->prepare("
    UPDATE reservations 
    SET step_completed = 0
    WHERE status = 'draft'
");
$stmt->execute();
$affected = $stmt->rowCount();

echo "=== Réinitialisation de toutes les réservations en brouillon ===\n";
echo "Réservations réinitialisées à step_completed = 0: $affected\n";
echo "\n✅ Tous les voyages commenceront maintenant par l'étape 1 (ou 2 si pas de vols) au chargement de la page.\n";

