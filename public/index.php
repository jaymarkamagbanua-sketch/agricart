<?php
define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/config/config.php';
require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/app/helpers.php';
require_once BASE_PATH . '/app/Router.php';
require_once BASE_PATH . '/app/Controller.php';
require_once BASE_PATH . '/app/Model.php';

// Auto-load controllers and models
spl_autoload_register(function ($class) {
    $paths = [
        BASE_PATH . '/app/controllers/' . $class . '.php',
        BASE_PATH . '/app/models/'      . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Start session
session_name(SESSION_NAME);
session_start();

// Route the request
$router = new Router();
require_once BASE_PATH . '/app/routes.php';
$router->dispatch();
