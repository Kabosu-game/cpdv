<?php

class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            $errorCode = $e->getCode();
            $errorMessage = $e->getMessage();
            
            // Si la base de données n'existe pas
            if ($errorCode == 1049 || strpos($errorMessage, "Unknown database") !== false) {
                die("
                <!DOCTYPE html>
                <html lang='fr'>
                <head>
                    <meta charset='UTF-8'>
                    <title>Erreur - Base de données</title>
                    <style>
                        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
                        .error { color: red; padding: 20px; background: #f8d7da; border: 2px solid #f5c6cb; border-radius: 5px; }
                        .info { color: #004085; padding: 20px; background: #d1ecf1; border: 2px solid #bee5eb; border-radius: 5px; margin-top: 20px; }
                        h1 { color: #7D61D1; }
                        code { background: #f4f4f4; padding: 2px 5px; border-radius: 3px; }
                        a { color: #7D61D1; font-weight: bold; }
                    </style>
                </head>
                <body>
                    <h1>❌ Erreur de connexion à la base de données</h1>
                    <div class='error'>
                        <strong>La base de données '" . DB_NAME . "' n'existe pas.</strong>
                    </div>
                    <div class='info'>
                        <h3>🔧 Solution :</h3>
                        <p>Pour créer automatiquement la base de données et les tables :</p>
                        <ol>
                            <li>Allez sur : <a href='/install.php'><code>http://localhost/copineenvoyage/install.php</code></a></li>
                            <li>Le script créera automatiquement la base de données et toutes les tables nécessaires</li>
                            <li>Une fois l'installation terminée, supprimez le fichier <code>install.php</code> pour des raisons de sécurité</li>
                        </ol>
                        <p><strong>Ou manuellement :</strong></p>
                        <ol>
                            <li>Ouvrez phpMyAdmin</li>
                            <li>Créez une base de données nommée <code>" . DB_NAME . "</code></li>
                            <li>Importez le fichier <code>database/schema.sql</code></li>
                        </ol>
                    </div>
                </body>
                </html>
                ");
            } else {
                die("Erreur de connexion à la base de données : " . $errorMessage);
            }
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    public function getConnection() {
        return $this->connection;
    }
    
    // Empêcher le clonage
    private function __clone() {}
    
    // Empêcher la désérialisation
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

