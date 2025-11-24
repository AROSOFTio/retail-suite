<?php
declare(strict_types=1);

session_start();

define('BASE_PATH', dirname(__DIR__));

if (!function_exists('env')) {
    function env(string $key, $default = null)
    {
        $value = $_ENV[$key] ?? getenv($key);
        if ($value === false || $value === null) {
            return $default;
        }

        return $value;
    }
}

$envFile = BASE_PATH . '/.env';
if (file_exists($envFile)) {
    $envData = parse_ini_file($envFile, false, INI_SCANNER_RAW);
    if (is_array($envData)) {
        foreach ($envData as $envKey => $envValue) {
            $_ENV[$envKey] = $envValue;
            putenv("{$envKey}={$envValue}");
        }
    }
}

spl_autoload_register(function ($class) {
    $paths = [
        BASE_PATH . '/app/core',
        BASE_PATH . '/app/controllers',
        BASE_PATH . '/app/models',
        BASE_PATH . '/app/middleware',
    ];

    foreach ($paths as $path) {
        $file = "{$path}/{$class}.php";
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

foreach (glob(BASE_PATH . '/app/helpers/*.php') as $helper) {
    require $helper;
}

$appConfig = require BASE_PATH . '/app/config/app.php';
date_default_timezone_set($appConfig['timezone'] ?? 'UTC');

require BASE_PATH . '/app/config/database.php';
require BASE_PATH . '/app/config/mail.php';
require BASE_PATH . '/app/config/pesapal.php';

Router::add('GET', '/', fn() => redirect('/login'));
Router::add('GET', '/login', [AuthController::class, 'showLogin'], ['CsrfMiddleware']);
Router::add('POST', '/login', [AuthController::class, 'login'], ['CsrfMiddleware']);
Router::add('GET', '/logout', [AuthController::class, 'logout'], ['AuthMiddleware']);

Router::dispatch($_SERVER['REQUEST_URI'] ?? '/', $_SERVER['REQUEST_METHOD'] ?? 'GET');
