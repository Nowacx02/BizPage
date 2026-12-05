<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

spl_autoload_register(static function (string $class): void {
    $map = [
        'App\\'                  => BASE_PATH . '/app/',
        'PHPMailer\\PHPMailer\\' => BASE_PATH . '/lib/PHPMailer/',
    ];
    foreach ($map as $prefix => $dir) {
        if (str_starts_with($class, $prefix)) {
            $file = $dir . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($file)) {
                require $file;
            }
            return;
        }
    }
});

require BASE_PATH . '/app/helpers.php';

App\Core\App::boot(require BASE_PATH . '/config/config.php');