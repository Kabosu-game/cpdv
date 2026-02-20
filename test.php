<?php
// Fichier de test pour diagnostiquer le problème 404

echo "<h1>Test de diagnostic</h1>";
echo "<h2>Variables serveur :</h2>";
echo "<pre>";
echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'NON DÉFINI') . "\n";
echo "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'NON DÉFINI') . "\n";
echo "DOCUMENT_ROOT: " . ($_SERVER['DOCUMENT_ROOT'] ?? 'NON DÉFINI') . "\n";
echo "HTTP_HOST: " . ($_SERVER['HTTP_HOST'] ?? 'NON DÉFINI') . "\n";
echo "GET['url']: " . ($_GET['url'] ?? 'NON DÉFINI') . "\n";
echo "</pre>";

echo "<h2>Calculs :</h2>";
$path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
echo "Path parsé: " . $path . "\n";

$scriptName = dirname($_SERVER['SCRIPT_NAME'] ?? '');
echo "Script name (dirname): " . $scriptName . "\n";

$basePath = str_replace($_SERVER['DOCUMENT_ROOT'] ?? '', __DIR__);
echo "Base path: " . $basePath . "\n";

echo "<h2>Test .htaccess :</h2>";
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo "✓ mod_rewrite est activé\n";
    } else {
        echo "✗ mod_rewrite n'est PAS activé\n";
    }
} else {
    echo "Impossible de vérifier mod_rewrite (fonction non disponible)\n";
}

echo "<h2>Test index.php :</h2>";
if (file_exists(__DIR__ . '/index.php')) {
    echo "✓ index.php existe\n";
} else {
    echo "✗ index.php n'existe pas\n";
}

echo "<h2>Test routes :</h2>";
if (file_exists(__DIR__ . '/config/routes.php')) {
    $routes = require __DIR__ . '/config/routes.php';
    echo "Nombre de routes: " . count($routes) . "\n";
    echo "Route vide (''): " . ($routes[''] ?? 'NON DÉFINIE') . "\n";
} else {
    echo "✗ config/routes.php n'existe pas\n";
}















