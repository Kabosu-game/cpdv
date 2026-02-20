<?php
/**
 * Point d'entrée physique pour /contact et /contact/
 * Permet d'afficher la page contact même si mod_rewrite ne s'applique pas (ex: WAMP local).
 * On définit APP_URL sur la racine du projet pour que CSS/JS/images se chargent correctement.
 */
if (!defined('APP_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $basePath = dirname(dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    if ($basePath === '/' || $basePath === '\\' || $basePath === '.') {
        $basePath = '';
    } else {
        $basePath = rtrim(str_replace('\\', '/', $basePath), '/');
    }
    define('APP_URL', $protocol . '://' . $host . $basePath);
}
$_GET['url'] = isset($_GET['url']) ? $_GET['url'] : 'contact';
require_once __DIR__ . '/../index.php';
