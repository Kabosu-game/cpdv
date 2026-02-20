<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "copinenevoyage";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$database", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Analyse des assurances par voyage</h2>";
    
    // Compter le total de voyages
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM trips");
    $stmt->execute();
    $totalTrips = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    echo "<p><strong>Total de voyages:</strong> " . $totalTrips . "</p>";
    
    // Compter les voyages avec au moins une assurance
    $stmt = $conn->prepare("
        SELECT COUNT(DISTINCT trip_id) as trips_with_insurance 
        FROM trip_insurances
    ");
    $stmt->execute();
    $tripsWithInsurance = $stmt->fetch(PDO::FETCH_ASSOC)['trips_with_insurance'];
    echo "<p><strong>Voyages avec assurance:</strong> " . $tripsWithInsurance . "</p>";
    
    // Compter le total d'assurances
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM trip_insurances");
    $stmt->execute();
    $totalInsurances = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    echo "<p><strong>Total d'assurances:</strong> " . $totalInsurances . "</p>";
    
    echo "<hr>";
    
    // Lister les voyages SANS assurance
    echo "<h3>Voyages SANS assurance (" . ($totalTrips - $tripsWithInsurance) . ")</h3>";
    
    $stmt = $conn->prepare("
        SELECT t.id, t.title, COUNT(ti.id) as insurance_count
        FROM trips t
        LEFT JOIN trip_insurances ti ON t.id = ti.trip_id
        GROUP BY t.id
        HAVING insurance_count = 0
        ORDER BY t.id
    ");
    $stmt->execute();
    $tripsWithoutInsurance = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($tripsWithoutInsurance)) {
        echo "<p style='color: green;'>✓ Tous les voyages ont au moins une assurance!</p>";
    } else {
        echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; margin: 10px 0; width: 100%;'>";
        echo "<tr style='background: #f0f0f0;'>";
        echo "<th>ID</th><th>Titre</th><th>Assurances</th>";
        echo "</tr>";
        
        foreach ($tripsWithoutInsurance as $trip) {
            echo "<tr>";
            echo "<td>" . $trip['id'] . "</td>";
            echo "<td>" . htmlspecialchars($trip['title']) . "</td>";
            echo "<td style='color: red;'>0</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    
    echo "<hr>";
    
    // Lister les voyages AVEC assurance
    echo "<h3>Voyages AVEC assurance (" . $tripsWithInsurance . ")</h3>";
    
    $stmt = $conn->prepare("
        SELECT t.id, t.title, COUNT(ti.id) as insurance_count
        FROM trips t
        LEFT JOIN trip_insurances ti ON t.id = ti.trip_id
        GROUP BY t.id
        HAVING insurance_count > 0
        ORDER BY t.id
    ");
    $stmt->execute();
    $tripsWithInsuranceList = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; margin: 10px 0; width: 100%;'>";
    echo "<tr style='background: #f0f0f0;'>";
    echo "<th>ID</th><th>Titre</th><th>Nombre d'assurances</th>";
    echo "</tr>";
    
    foreach ($tripsWithInsuranceList as $trip) {
        echo "<tr>";
        echo "<td>" . $trip['id'] . "</td>";
        echo "<td>" . htmlspecialchars($trip['title']) . "</td>";
        echo "<td style='color: green;'>" . $trip['insurance_count'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
} catch(Exception $e) {
    echo "<p style='color: red;'>Erreur: " . $e->getMessage() . "</p>";
}
?>
