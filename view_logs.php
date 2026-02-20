<?php
// Afficher les dernières lignes du fichier error.log de PHP
$logFile = ini_get('error_log');

if (!$logFile || $logFile === 'syslog') {
    // Si pas de fichier log configuré, essayer les emplacements par défaut
    $logFile = __DIR__ . '/error.log';
    if (!file_exists($logFile)) {
        $logFile = sys_get_temp_dir() . '/php_errors.log';
    }
}

echo "<h2>Fichier log: " . htmlspecialchars($logFile) . "</h2>";

if (file_exists($logFile)) {
    $lines = file($logFile);
    $lastLines = array_slice($lines, max(0, count($lines) - 100), 100);
    
    echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 4px; max-height: 600px; overflow-y: auto;'>";
    foreach ($lastLines as $line) {
        echo htmlspecialchars($line);
    }
    echo "</pre>";
} else {
    echo "<p>Fichier log non trouvé: " . htmlspecialchars($logFile) . "</p>";
    echo "<p>Les logs PHP doivent être configurés en error_log.</p>";
}

// Afficher aussi la config PHP
echo "<h2>Configuration PHP</h2>";
echo "<pre>";
echo "error_log: " . ini_get('error_log') . "\n";
echo "error_reporting: " . ini_get('error_reporting') . "\n";
echo "display_errors: " . ini_get('display_errors') . "\n";
echo "</pre>";
?>
