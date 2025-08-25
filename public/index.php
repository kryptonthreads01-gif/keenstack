<?php
declare(strict_types=1);

// Bootstrap application
define('BASE_PATH', dirname(__DIR__));

// Start session for cart, auth, etc.
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

// Simple autoloader (PSR-4 style)
require_once BASE_PATH . '/core/Autoloader.php';
\Core\Autoloader::register([
	'App\\' => BASE_PATH . '/app/',
	'Core\\' => BASE_PATH . '/core/',
	'Config\\' => BASE_PATH . '/config/',
]);

// Load config
$config = require BASE_PATH . '/config/config.php';

// Initialize Router and load routes
$router = new \Core\Router($config);
require BASE_PATH . '/routes/web.php';

// Dispatch current request
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

