<?php
// Point d'entrée principal de l'application

// Charger la configuration
require_once __DIR__ . '/config/database.php';

// Charger les classes
require_once __DIR__ . '/app/Database.php';
require_once __DIR__ . '/app/Session.php';
require_once __DIR__ . '/app/Auth.php';
require_once __DIR__ . '/app/Router.php';

// Démarrer la session
Session::start();

// Récupérer l'URL depuis GET (géré par .htaccess)
$url = $_GET['url'] ?? '';

// Normaliser : enlever le préfixe du projet si présent (ex: copineenvoyage_vf/contact → contact)
$url = trim($url, '/');
if (strpos($url, 'copineenvoyage_vf/') === 0) {
    $url = substr($url, strlen('copineenvoyage_vf/'));
} elseif (strpos($url, 'copineenvoyage/') === 0) {
    $url = substr($url, strlen('copineenvoyage/'));
}
$url = trim($url, '/');

// Si pas de paramètre url (ou vide après normalisation), essayer REQUEST_URI
if (empty($url) && isset($_SERVER['REQUEST_URI'])) {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $url = trim($path, '/');
    
    // Calculer le chemin de base du projet
    $scriptName = dirname($_SERVER['SCRIPT_NAME']);
    $scriptName = trim(str_replace('\\', '/', $scriptName), '/');
    
    // Si le script est dans un sous-dossier, enlever ce préfixe de l'URL
    if ($scriptName && $scriptName !== '/' && $scriptName !== '.') {
        if (strpos($url, $scriptName) === 0) {
            $url = substr($url, strlen($scriptName));
            $url = trim($url, '/');
        }
    }
    
    // Enlever aussi le nom du dossier du chemin physique si présent
    $basePath = str_replace($_SERVER['DOCUMENT_ROOT'], '', __DIR__);
    $basePath = trim(str_replace('\\', '/', $basePath), '/');
    if ($basePath && strpos($url, $basePath) === 0) {
        $url = substr($url, strlen($basePath));
        $url = trim($url, '/');
    }
    
    // Enlever les préfixes connus (copineenvoyage_vf, copineenvoyage)
    if (strpos($url, 'copineenvoyage_vf/') === 0) {
        $url = substr($url, strlen('copineenvoyage_vf/'));
    } elseif ($url === 'copineenvoyage_vf') {
        $url = '';
    }
    if (strpos($url, 'copineenvoyage/') === 0) {
        $url = substr($url, strlen('copineenvoyage/'));
    } elseif ($url === 'copineenvoyage') {
        $url = '';
    }
}

// DEBUG TEMPORAIRE - À SUPPRIMER APRÈS DIAGNOSTIC
if (isset($_GET['debug'])) {
    echo "<pre>";
    echo "URL extraite: '" . $url . "'\n";
    echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "\n";
    echo "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'N/A') . "\n";
    echo "GET['url']: " . ($_GET['url'] ?? 'N/A') . "\n";
    echo "</pre>";
}

// Créer le routeur et dispatcher
$router = new Router();

// Vérifier si la route nécessite une authentification
if ($router->isProtectedRoute($url)) {
    $auth = new Auth();
    if (!$auth->check()) {
        Session::flash('error', 'Vous devez être connecté pour accéder à cette page');
        header('Location: ' . APP_URL . '/connexion');
        exit;
    }
}

// Vérifier si la route est une route admin (sauf login)
if (strpos($url, 'admin/') === 0 && $url !== 'admin/login') {
    $auth = new Auth();
    $user = $auth->user();
    if (!$user || $user['role'] !== 'admin') {
        Session::flash('error', 'Accès refusé. Vous devez être administrateur.');
        header('Location: ' . APP_URL . '/admin/login');
        exit;
    }
}

// Dispatcher la route
$router->dispatch($url);

