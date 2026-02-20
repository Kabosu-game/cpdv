<?php
// Script simple pour vérifier les assurances du voyage 186
$servername = "localhost";
$username = "root";
$password = "";
$database = "copinenevoyage";  // CORRIGÉ: c'est copinenevoyage, pas copineenvoyage_vf

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Assurances du voyage 186</h2>";
    
    $stmt = $conn->prepare("SELECT id, trip_id, name, price, is_active, sort_order FROM trip_insurances WHERE trip_id = 186 ORDER BY sort_order, id");
    $stmt->execute();
    $insurances = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($insurances)) {
        echo "<p style='color: red;'><strong>❌ AUCUNE ASSURANCE TROUVÉE POUR LE VOYAGE 186!</strong></p>";
        echo "<p>Cela explique pourquoi la section ne s'affiche pas dans l'admin.</p>";
    } else {
        echo "<p style='color: green;'><strong>✓ " . count($insurances) . " assurance(s) trouvée(s)</strong></p>";
        
        echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr style='background: #f0f0f0;'>";
        echo "<th>ID</th><th>Nom</th><th>Prix</th><th>Actif</th><th>Ordre</th>";
        echo "</tr>";
        
        foreach ($insurances as $ins) {
            echo "<tr>";
            echo "<td>" . $ins['id'] . "</td>";
            echo "<td>" . htmlspecialchars($ins['name']) . "</td>";
            echo "<td>" . $ins['price'] . "€</td>";
            echo "<td>" . ($ins['is_active'] ? 'Oui' : 'Non') . "</td>";
            echo "<td>" . $ins['sort_order'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
} catch(Exception $e) {
    echo "<p style='color: red;'>Erreur: " . $e->getMessage() . "</p>";
}
?>
