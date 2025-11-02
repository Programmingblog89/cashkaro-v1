<?php
// index.php
session_start();

// Define base path
define('BASE_PATH', __DIR__);
define('BASE_URL', 'http://localhost/cashkaro');

// Autoloader
spl_autoload_register(function ($class) {
    $file = BASE_PATH . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Load configuration
require_once 'config/database.php';

// Load helpers
require_once 'helpers/functions.php';

// Initialize Router
$router = new Core\Router();

// Load routes
require_once 'routes/web.php';

// Dispatch the request
$router->dispatch();