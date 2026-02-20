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
    
    // Vérifier si les colonnes existent déjà
    $stmt = $db->prepare("SHOW COLUMNS FROM trips LIKE 'insurance_price'");
    $stmt->execute();
    $insurance_price_exists = $stmt->rowCount() > 0;
    
    $stmt = $db->prepare("SHOW COLUMNS FROM trips LIKE 'insurance_enabled'");
    $stmt->execute();
    $insurance_enabled_exists = $stmt->rowCount() > 0;
    
    if (!$insurance_price_exists) {
        $db->exec("ALTER TABLE trips ADD COLUMN insurance_price DECIMAL(10, 2) DEFAULT NULL COMMENT 'Prix de l assurance pour ce voyage spécifique'");
        echo "Colonne insurance_price ajoutée avec succès.\n";
    } else {
        echo "Colonne insurance_price existe déjà.\n";
    }
    
    if (!$insurance_enabled_exists) {
        $db->exec("ALTER TABLE trips ADD COLUMN insurance_enabled TINYINT(1) DEFAULT 1 COMMENT 'L assurance est-elle disponible pour ce voyage?'");
        echo "Colonne insurance_enabled ajoutée avec succès.\n";
    } else {
        echo "Colonne insurance_enabled existe déjà.\n";
    }
    
    // Vérifier si le setting WhatsApp existe
    $stmt = $db->prepare("SELECT * FROM settings WHERE setting_key = 'whatsapp_number'");
    $stmt->execute();
    if ($stmt->rowCount() == 0) {
        $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value, setting_type, setting_label, setting_description) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(['whatsapp_number', '33780938395', 'text', 'Numéro WhatsApp', 'Numéro de téléphone WhatsApp pour le bouton Discuter']);
        echo "Setting whatsapp_number ajouté avec succès.\n";
    } else {
        echo "Setting whatsapp_number existe déjà.\n";
    }
    
    echo "Migration terminée avec succès!\n";
} catch (Exception $e) {
    echo "Erreur lors de la migration: " . $e->getMessage() . "\n";
}
