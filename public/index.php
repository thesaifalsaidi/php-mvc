<?php

declare(strict_types=1);

$env = $_ENV['APP_ENV'] ?? $_SERVER['APP_ENV'] ?? 'production';
$isDebug = $env !== 'production';

error_reporting(E_ALL);
ini_set('display_errors', $isDebug ? '1' : '0');

session_start();

// Autoload (Composer)
$autoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoload)) {
    require $autoload;
}

use Dotenv\Dotenv;

// Load environment variables from .env if present
$envFile = dirname(__DIR__) . '/.env';
if (file_exists($envFile)) {
    $dotenv = Dotenv::createImmutable(dirname(__DIR__));
    $dotenv->safeLoad();
}

use Core\Router;
use App\Services\ErrorLogger;

// Register global error/exception handlers
ErrorLogger::register($isDebug);

$router = new Router();

// Load application routes
require __DIR__ . '/../routes/web.php';

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$router->dispatch($uri);
