<?php
// Configuration directe de la base de données
$host = 'localhost';
$dbname = 'copinenevoyage';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

try {
    // Connexion directe avec PDO
    $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $db = new PDO($dsn, $username, $password, $options);
    echo "Connexion à la base de données établie.\n";

    // Lire et exécuter le script SQL
    $sqlFile = __DIR__ . '\migrations\create_trip_insurances_table.sql';
    if (file_exists($sqlFile)) {
        $sql = file_get_contents($sqlFile);
        
        // Séparer les requêtes SQL
        $statements = array_filter(array_map('trim', explode(';', $sql)));
        
        foreach ($statements as $statement) {
            if (!empty($statement)) {
                $db->exec($statement);
                echo "Requête exécutée avec succès.\n";
            }
        }
        
        echo "Migration des assurances terminée avec succès!\n";
        
        // Vérifier la création de la table
        $stmt = $db->query("SHOW TABLES LIKE 'trip_insurances'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Table trip_insurances créée avec succès.\n";
            
            // Afficher les assurances insérées
            $stmt = $db->query("SELECT * FROM trip_insurances WHERE trip_id = 73 ORDER BY sort_order");
            $insurances = $stmt->fetchAll();
            
            if (!empty($insurances)) {
                echo "\n📋 Assurances créées pour l'Escapade mauricienne:\n";
                foreach ($insurances as $insurance) {
                    echo "- " . $insurance['name'] . " (" . ($insurance['price'] > 0 ? number_format($insurance['price'], 2) . '€' : 'Gratuit') . ")\n";
                }
            }
        } else {
            echo "❌ Erreur lors de la création de la table.\n";
        }
    } else {
        echo "❌ Fichier SQL non trouvé: " . $sqlFile . "\n";
    }
    
} catch (Exception $e) {
    echo "Erreur lors de la migration: " . $e->getMessage() . "\n";
}
?>
