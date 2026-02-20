<?php
$logFile = __DIR__ . '/debug_insurances.log';

echo "<h2>Debug: Assurances</h2>";

if (file_exists($logFile)) {
    $content = file_get_contents($logFile);
    echo "<pre style='background: #f5f5f5; padding: 10px; border-radius: 4px; max-height: 800px; overflow-y: auto; font-family: monospace;'>";
    echo htmlspecialchars($content);
    echo "</pre>";
    echo "<p><strong>Dernier modification:</strong> " . date('Y-m-d H:i:s', filemtime($logFile)) . "</p>";
    echo "<p><a href='?clear=1'>Effacer le log</a></p>";
    
    if (isset($_GET['clear'])) {
        unlink($logFile);
        echo "<p style='color: green;'>✓ Log effacé</p>";
    }
} else {
    echo "<p style='color: orange;'>Aucun log trouvé. Modifiez un voyage pour générer les logs.</p>";
}
?>
