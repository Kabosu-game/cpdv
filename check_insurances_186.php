<?php
require_once 'app/Database.php';

$db = Database::getInstance()->getConnection();

echo "<h2>État actuel des assurances du voyage 186</h2>";
echo "<pre>";

$stmt = $db->prepare('SELECT id, trip_id, name, price, is_active, sort_order FROM trip_insurances WHERE trip_id = 186 ORDER BY sort_order');
$stmt->execute();
$insurances = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($insurances, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

echo "</pre>";

if (empty($insurances)) {
    echo "<p style='color: red;'><strong>Aucune assurance trouvée pour le voyage 186!</strong></p>";
} else {
    echo "<p><strong>Nombre d'assurances:</strong> " . count($insurances) . "</p>";
}
?>
