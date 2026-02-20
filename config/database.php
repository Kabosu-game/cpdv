<?php
// Configuration de la base de données
if (!defined('DB_HOST')) {
    define('DB_HOST', 'localhost');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', 'copinenevoyage');
}
if (!defined('DB_USER')) {
    define('DB_USER', 'root');
}
if (!defined('DB_PASS')) {
    define('DB_PASS', '');
}
if (!defined('DB_CHARSET')) {
    define('DB_CHARSET', 'utf8mb4');
}

// Configuration de l'application
if (!defined('APP_NAME')) {
    define('APP_NAME', 'Copines de Voyage');
}
if (!defined('APP_URL')) {
    // Détection automatique de l'URL (fonctionne en local et en production)
    if (isset($_SERVER['HTTP_HOST'])) {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || 
                     (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $basePath = dirname($_SERVER['SCRIPT_NAME']);
        if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
            $basePath = '';
        } else {
            $basePath = rtrim($basePath, '/');
        }
        define('APP_URL', $protocol . '://' . $host . $basePath);
    } else {
        // Fallback pour le développement local
        define('APP_URL', 'https://copineenvoyage.com');
    }
}
if (!defined('SESSION_LIFETIME')) {
    define('SESSION_LIFETIME', 3600 * 24 * 7); // 7 jours
}

// Configuration de sécurité
if (!defined('PASSWORD_MIN_LENGTH')) {
    define('PASSWORD_MIN_LENGTH', 8);
}
if (!defined('SESSION_NAME')) {
    define('SESSION_NAME', 'copines_session');
}

