<?php
declare(strict_types=1);

use App\Core\App;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\I18n;
use App\Core\Session;

//KONFIGURACJA

function config(string $key, mixed $default = null): mixed
{
    return App::config($key, $default);
}
function db(): Database
{
    return App::db();
}
function base_url(): string
{
    static $base = null;
    if ($base !== null) {
        return $base;
    }
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if (str_ends_with($dir, '/public') && !str_starts_with($uri, $dir . '/') && $uri !== $dir) {
        $dir = substr($dir, 0, -7);
    }
    return $base = $dir;
}
function request_path(): string
{
    $path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $base = base_url();
    if ($base !== '' && str_starts_with($path, $base)) {
        $path = substr($path, strlen($base));
    }
    $path = '/' . ltrim($path, '/');
    return strlen($path) > 1 ? rtrim($path, '/') : $path;
}
function url(string $path = '/', array $query = []): string
{
    $url = base_url() . '/' . ltrim($path, '/');
    return $query ? $url . '?' . http_build_query($query) : $url;
}
function asset(string $path): string
{
    $file = BASE_PATH . '/public/' . ltrim($path, '/');
    $version = is_file($file) ? '?v=' . filemtime($file) : '';
    return url($path) . $version;
}
function is_ajax(): bool
{
    return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest'
        || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
}
function input(string $key, mixed $default = ''): mixed
{
    $value = $_POST[$key] ?? $_GET[$key] ?? $default;
    return is_string($value) ? trim($value) : $value;
}
function redirect(string $to): never
{
    header('Location: ' . $to, true, 302);
    exit;
}
function json_response(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function abort(int $code, string $message = 'Nie znaleziono strony.'): never
{
    throw new HttpException($message, $code);
}

//BEZPIECZEŃSTWO I KOMUNIKATY

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function csrf_token(): string
{
    return Session::csrfToken();
}
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}
function flash(string $type, string $message): void
{
    Session::flash($type, $message);
}

//USTAWIENIA

function setting(string $key): string
{
    return I18n::setting($key);
}