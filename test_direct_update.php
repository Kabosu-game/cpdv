<?php
// Script de test pour l'édition des assurances du voyage 186
require_once 'app/Database.php';

$db = Database::getInstance()->getConnection();

echo "<h2>TEST: Modification des assurances du voyage 186</h2>";

// Afficher avant
echo "<h3>Avant:</h3>";
$stmt = $db->prepare('SELECT id, trip_id, name, price FROM trip_insurances WHERE trip_id = 186 ORDER BY id');
$stmt->execute();
$before = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<pre>";
echo json_encode($before, JSON_PRETTY_PRINT);
echo "</pre>";

if (empty($before)) {
    echo "<p style='color: red;'>Aucune assurance trouvée pour le voyage 186. Créons-en une pour le test...</p>";
    
    // Créer une assurance de test
    $stmt = $db->prepare("
        INSERT INTO trip_insurances (trip_id, name, description, price, is_active, sort_order)
        VALUES (?, ?, ?, ?, 1, 0)
    ");
    $stmt->execute([186, "Assurance Test", "Description test", 250]);
    $testId = $db->lastInsertId();
    echo "<p>✓ Assurance créée avec ID: " . $testId . "</p>";
    
    // Récupérer après création
    $stmt = $db->prepare('SELECT id, trip_id, name, price FROM trip_insurances WHERE trip_id = 186 ORDER BY id');
    $stmt->execute();
    $before = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if (!empty($before)) {
    echo "<h3>Maintenant, modification du prix de l'assurance...</h3>";
    
    $insuranceId = $before[0]['id'];
    $newPrice = 150;
    
    echo "<p>Modification: ID=$insuranceId, Nouveau prix=$newPrice</p>";
    
    $stmt = $db->prepare("
        UPDATE trip_insurances SET price = ? WHERE id = ? AND trip_id = ?
    ");
    $result = $stmt->execute([$newPrice, $insuranceId, 186]);
    
    if ($result) {
        echo "<p style='color: green;'>✓ UPDATE réussi</p>";
    } else {
        echo "<p style='color: red;'>✗ UPDATE échoué</p>";
    }
    
    echo "<h3>Après:</h3>";
    $stmt = $db->prepare('SELECT id, trip_id, name, price FROM trip_insurances WHERE trip_id = 186 ORDER BY id');
    $stmt->execute();
    $after = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    echo json_encode($after, JSON_PRETTY_PRINT);
    echo "</pre>";
}
?>
