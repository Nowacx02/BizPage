<?php
$env = static fn (string $name, string $default = ''): string => ($v = getenv($name)) !== false && $v !== '' ? $v : $default;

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
    'mail' => [
        'host'       => $env('SMTP_HOST', '127.0.0.1'),
        'port'       => (int) $env('SMTP_PORT', '1025'),
        'user'       => $env('SMTP_USER'),
        'pass'       => $env('SMTP_PASS'),
        'encryption' => $env('SMTP_ENCRYPTION'),
        'from'       => $env('MAIL_FROM', 'strona@kamperstudio.example'),
    ],
    'uploads' => [
        'max_mb'      => 15,
        'max_width'   => 1920,
        'thumb_width' => 640,
        'quality'     => 82,
    ],
    'security' => [
        'max_login_attempts' => 5,
        'lock_minutes'       => 15,
        'reset_token_minutes' => 60,
    ],
];

return $config;