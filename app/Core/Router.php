<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $path, array $handler): void
    {
        $this->routes[] = ['GET', $path, $handler];
    }

    public function post(string $path, array $handler): void
    {
        $this->routes[] = ['POST', $path, $handler];
    }

    public function dispatch(string $method, string $path): void
    {
        $method = strtoupper($method) === 'HEAD' ? 'GET' : strtoupper($method);
        try {
            foreach ($this->routes as [$routeMethod, $routePath, $handler]) {
                if ($routeMethod !== $method || $routePath !== $path) {
                    continue;
                }
                if ($method === 'POST' && !Session::verifyCsrf($_POST['_csrf'] ?? null)) {
                    throw new HttpException('Sesja wygasła. Odśwież stronę i spróbuj ponownie.', 403);
                }
                [$class, $action] = $handler;
                (new $class())->$action();
                return;
            }
            throw new HttpException('Nie znaleziono strony.', 404);
        } catch (HttpException $e) {
            $code = $e->getCode() ?: 500;
            http_response_code($code);
            echo View::render('errors/admin', ['code' => $code, 'message' => $e->getMessage()]);
        }
    }
}