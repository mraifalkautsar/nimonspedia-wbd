<?php
session_start();
require_once __DIR__ . '/../config/config.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$uri = rtrim($uri, '/');
if ($uri === '') {
    $uri = '/';
}

$routes = [
    '/' => ['Controllers\\AuthController', ($method === 'POST' ? 'login' : 'showLogin')],
    '/login' => ['Controllers\\AuthController', ($method === 'POST' ? 'login' : 'showLogin')],
];

if (isset($routes[$uri])) {
    [$class, $action] = $routes[$uri];
    $parts = explode('\\', $class);
    $controllerFile = __DIR__ . '/../src/Controllers/' . end($parts) . '.php';

    if (!file_exists($controllerFile)) {
        http_response_code(500);
        echo "Controller file missing: " . htmlspecialchars($controllerFile);
        exit;
    }

    require_once $controllerFile;

    if (!class_exists($class)) {
        http_response_code(500);
        echo "Controller class not found: " . htmlspecialchars($class);
        exit;
    }

    $ctrl = new $class();
    if (!method_exists($ctrl, $action)) {
        http_response_code(500);
        echo "Action not found: " . htmlspecialchars($action);
        exit;
    }

    $ctrl->{$action}();
    exit;
}

http_response_code(404);
echo "Not found";