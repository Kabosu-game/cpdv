<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

try {
    $db->exec("
        ALTER TABLE flights 
        ADD COLUMN IF NOT EXISTS outbound_duration VARCHAR(50) DEFAULT NULL,
        ADD COLUMN IF NOT EXISTS outbound_stops INT DEFAULT 0,
        ADD COLUMN IF NOT EXISTS return_duration VARCHAR(50) DEFAULT NULL,
        ADD COLUMN IF NOT EXISTS return_stops INT DEFAULT 0
    ");
    echo "OK colonnes escales ajoutées\n";
} catch (PDOException $e) {
    // Si "IF NOT EXISTS" n'est pas supporté, essayer colonne par colonne
    $columns = [
        'outbound_duration' => 'VARCHAR(50) DEFAULT NULL',
        'outbound_stops' => 'INT DEFAULT 0',
        'return_duration' => 'VARCHAR(50) DEFAULT NULL',
        'return_stops' => 'INT DEFAULT 0'
    ];
    
    foreach ($columns as $col => $type) {
        try {
            $db->exec("ALTER TABLE flights ADD COLUMN $col $type");
            echo "Colonne $col ajoutée\n";
        } catch (PDOException $e2) {
            if (strpos($e2->getMessage(), 'Duplicate column') !== false) {
                echo "Colonne $col existe déjà\n";
            } else {
                echo "Erreur colonne $col: " . $e2->getMessage() . "\n";
            }
        }
    }
}
