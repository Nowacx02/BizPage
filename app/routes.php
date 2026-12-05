<?php
/**
 * Mapa adresów aplikacji.
 * @var App\Core\Router $router
 */
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;

$router->get('/admin/logowanie', [AuthController::class, 'loginForm']);
$router->post('/admin/logowanie', [AuthController::class, 'login']);
$router->post('/admin/wyloguj', [AuthController::class, 'logout']);

$router->get('/admin', [DashboardController::class, 'index']);
