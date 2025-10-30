<?php
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

spl_autoload_register(function ($class) {
    $base = __DIR__ . '/../src/';
    $class = ltrim($class, '\\');
    $parts = explode('\\', $class);
    $candidates = [];
    $candidates[] = $base . str_replace('\\', '/', $class) . '.php';

    if (count($parts) > 0) {
        $p = $parts;
        $p[0] = lcfirst($p[0]);
        $candidates[] = $base . implode('/', $p) . '.php';
    }

    $candidates[] = $base . strtolower(str_replace('\\', '/', $class) . '.php');

    foreach ($candidates as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once __DIR__ . '/../config/config.php';

if (!class_exists(\Core\Database::class)) {
    require_once __DIR__ . '/../src/core/Database.php';
}

$pdo = \Core\Database::getInstance();

if (!class_exists(\Core\Router::class)) {
    require_once __DIR__ . '/../src/core/Router.php';
}

$router = new \Core\Router();


// Auth routes
$router->get('/', ['modules\\User\\UserController', 'showLogin']);
$router->get('/login', ['modules\\User\\UserController', 'showLogin']);
$router->post('/login', ['modules\\User\\UserController', 'login']);
$router->get('/register', ['modules\\User\\UserController', 'showRegister']);
$router->post('/register', ['modules\\User\\UserController', 'register']);
$router->get('/logout', ['modules\\User\\UserController', 'logout']);


// Profile routes (Buyer)
$router->get('/profile', ['modules\\User\\UserController', 'showProfile']);
$router->post('/profile/update', ['modules\\User\\UserController', 'updateProfile']);
$router->post('/profile/change-password', ['modules\\User\\UserController', 'changePassword']);


// Dashboard / product discover (example)
$router->get('/dashboard', ['modules\\User\\UserController', 'dashboard']);
$router->get('/products', ['modules\\Product\\ProductController', 'discover']);


$router->resolve();