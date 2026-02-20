<?php

class Router {
    private $routes = [];
    private $params = [];
    
    public function __construct() {
        $this->routes = require_once __DIR__ . '/../config/routes.php';
    }
    
    public function dispatch($url) {
        // Nettoyer l'URL et gérer les paramètres GET
        $url = trim($url, '/');
        $urlParts = explode('?', $url);
        $url = $urlParts[0];
        
        // Enlever le préfixe copineenvoyage_vf si présent
        if (strpos($url, 'copineenvoyage_vf/') === 0) {
            $url = substr($url, strlen('copineenvoyage_vf/'));
        } elseif ($url === 'copineenvoyage_vf') {
            $url = '';
        }
        // Enlever aussi copineenvoyage (sans _vf) si présent
        if (strpos($url, 'copineenvoyage/') === 0) {
            $url = substr($url, strlen('copineenvoyage/'));
        } elseif ($url === 'copineenvoyage') {
            $url = '';
        }
        
        // Normaliser l'URL vide
        $url = trim($url, '/');
        
        // Vérifier si la route existe exactement (y compris la route vide)
        if (isset($this->routes[$url])) {
            $route = $this->routes[$url];
            $this->executeRoute($route);
            return;
        }
        
        // Essayer de trouver une correspondance partielle (pour les routes avec slashes)
        $found = false;
        foreach ($this->routes as $routePattern => $route) {
            // Convertir le pattern en regex (échapper les slashes)
            $pattern = '#^' . preg_quote($routePattern, '#') . '$#';
            if (preg_match($pattern, $url)) {
                $this->executeRoute($route);
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            // Route non trouvée
            http_response_code(404);
            if (file_exists(__DIR__ . '/../views/errors/404.php')) {
                require_once __DIR__ . '/../views/errors/404.php';
            } else {
                die("Page non trouvée : $url");
            }
        }
    }
    
    private function executeRoute($route) {
        list($controller, $method) = explode('@', $route);
        
        $controllerFile = __DIR__ . '/Controllers/' . $controller . '.php';
        
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            
            if (class_exists($controller)) {
                $controllerInstance = new $controller();
                
                if (method_exists($controllerInstance, $method)) {
                    $controllerInstance->$method();
                } else {
                    die("Méthode $method non trouvée dans $controller");
                }
            } else {
                die("Classe $controller non trouvée");
            }
        } else {
            die("Contrôleur $controller non trouvé");
        }
    }
    
    public function isProtectedRoute($url) {
        $protectedRoutes = [
            'dashboard',
            'mon-profil',
            'mes-voyages',
            'mes-favoris',
            'mes-discussions',
            'mes-reservations',
            'parametres'
        ];
        
        return in_array($url, $protectedRoutes);
    }
}

