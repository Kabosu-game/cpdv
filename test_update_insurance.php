<?php
// Script pour simuler la soumission du formulaire
$servername = "localhost";
$username = "root";
$password = "";
$database = "copinenevoyage";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Test de modification de l'assurance 137</h2>";
    
    // Afficher avant
    echo "<h3>État avant:</h3>";
    $stmt = $conn->prepare("SELECT id, name, price FROM trip_insurances WHERE id = 137");
    $stmt->execute();
    $before = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<pre>";
    echo json_encode($before, JSON_PRETTY_PRINT);
    echo "</pre>";
    
    // Simuler la soumission du formulaire
    echo "<h3>Simulation: Changement du prix de 250 à 150€</h3>";
    
    // Cela simule ce qui devrait se passer dans updateTripInsurances
    $insuranceId = 137;
    $newPrice = 150;
    $tripId = 186;
    
    $stmt = $conn->prepare("
        UPDATE trip_insurances SET
            price = ?
        WHERE id = ? AND trip_id = ?
    ");
    $result = $stmt->execute([$newPrice, $insuranceId, $tripId]);
    
    if ($result) {
        echo "<p style='color: green;'>✓ UPDATE exécuté avec succès</p>";
    } else {
        echo "<p style='color: red;'>✗ UPDATE échoué</p>";
    }
    
    // Afficher après
    echo "<h3>État après:</h3>";
    $stmt = $conn->prepare("SELECT id, name, price FROM trip_insurances WHERE id = 137");
    $stmt->execute();
    $after = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "<pre>";
    echo json_encode($after, JSON_PRETTY_PRINT);
    echo "</pre>";
    
    // Restaurer à 250
    echo "<h3>Restauration à 250€</h3>";
    $stmt = $conn->prepare("UPDATE trip_insurances SET price = 250 WHERE id = 137");
    $stmt->execute();
    echo "<p>✓ Restauré</p>";
    
} catch(Exception $e) {
    echo "<p style='color: red;'>Erreur: " . $e->getMessage() . "</p>";
}
?>
