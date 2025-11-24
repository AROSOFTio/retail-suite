<?php
$databaseConfig = [
    'driver' => env('DB_CONNECTION', 'mysql'),
    'host' => env('DB_HOST', 'localhost'),
    'port' => env('DB_PORT', '3306'),
    'database' => env('DB_DATABASE', 'aroDATA'),
    'username' => env('DB_USERNAME', 'BenjaminARO'),
    'password' => env('DB_PASSWORD', 'BenTech$$@@5428'),
    'charset' => env('DB_CHARSET', 'utf8mb4'),
    'collation' => env('DB_COLLATION', 'utf8mb4_unicode_ci'),
];

return $databaseConfig;
