<?php
declare(strict_types=1);

namespace App\Core;

final class App
{
    private static array $config = [];
    private static ?Database $db = null;

    public static function boot(array $config): void
    {
        self::$config = $config;
        date_default_timezone_set($config['app']['timezone'] ?? 'Europe/Warsaw');
        mb_internal_encoding('UTF-8');

        $debug = (bool) ($config['app']['debug'] ?? false);
        error_reporting(E_ALL);
        ini_set('display_errors', $debug ? '1' : '0');
        ini_set('log_errors', '1');
        ini_set('error_log', BASE_PATH . '/storage/logs/php-error.log');

        set_exception_handler(static function (\Throwable $e) use ($debug): void {
            error_log((string) $e);
            if (!headers_sent()) {
                http_response_code(500);
                header('Content-Type: text/html; charset=utf-8');
            }
            echo View::render('errors/500', ['error' => $debug ? $e : null]);
        });

        Session::start();
    }

    public static function config(string $key, mixed $default = null): mixed
    {
        $value = self::$config;
        foreach (explode('.', $key) as $part) {
            if (!is_array($value) || !array_key_exists($part, $value)) {
                return $default;
            }
            $value = $value[$part];
        }
        return $value;
    }

    public static function db(): Database
    {
        return self::$db ??= new Database(self::$config['db']);
    }
}