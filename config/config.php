<?php
$env = static fn (string $name, string $default = ''): string => ($v = getenv($name)) !== false && $v !== '' ? $v : $default;

//CONFIG APKI/BAZY
$config = [
    'app' => [
        'debug'    => $env('APP_DEBUG', '0') === '1',
        'url'      => $env('APP_URL'),
        'timezone' => 'Europe/Warsaw',
    ],
    'db' => [
        'host' => $env('DB_HOST', '127.0.0.1'),
        'port' => (int) $env('DB_PORT', '3306'),
        'name' => $env('DB_NAME', 'kampery_cms'),
        'user' => $env('DB_USER', 'root'),
        'pass' => $env('DB_PASS'),
    ],
    'security' => [
        'max_login_attempts' => 5,
        'lock_minutes'       => 15,
        'reset_token_minutes' => 60,
    ],
];

return $config;
