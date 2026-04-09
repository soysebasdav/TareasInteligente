<?php

declare(strict_types=1);

if (!defined('APP_ASSET_BASE')) {
    $publicBase = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'))), '/');

    if ($publicBase === '.' || $publicBase === '/') {
        $publicBase = '';
    }

    define('APP_ASSET_BASE', $publicBase);
}

use App\Controllers\AgendaController;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\NotificationController;
use App\Controllers\SettingsController;
use App\Controllers\TaskController;
use App\Controllers\UserController;
use App\Core\Application;
use App\Core\Request;
use App\Middleware\AdminMiddleware;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestMiddleware;

require_once dirname(__DIR__) . '/app/bootstrap.php';

/** @var Application $app */
$app = app();
$router = $app->router();

$router->get('', [DashboardController::class, 'home']);
$router->get('login', [AuthController::class, 'showLogin'], [GuestMiddleware::class]);
$router->post('login', [AuthController::class, 'login'], [GuestMiddleware::class]);
$router->post('logout', [AuthController::class, 'logout'], [AuthMiddleware::class]);
$router->post('session/ping', [AuthController::class, 'ping'], [AuthMiddleware::class]);

$router->get('dashboard', [DashboardController::class, 'index'], [AuthMiddleware::class]);

$router->get('tasks', [TaskController::class, 'index'], [AuthMiddleware::class]);
$router->get('tasks/create', [TaskController::class, 'create'], [AuthMiddleware::class]);
$router->post('tasks/store', [TaskController::class, 'store'], [AuthMiddleware::class]);
$router->get('tasks/show', [TaskController::class, 'show'], [AuthMiddleware::class]);
$router->get('tasks/edit', [TaskController::class, 'edit'], [AuthMiddleware::class]);
$router->post('tasks/update', [TaskController::class, 'update'], [AuthMiddleware::class]);
$router->post('tasks/delete', [TaskController::class, 'destroy'], [AuthMiddleware::class]);

$router->get('agenda', [AgendaController::class, 'index'], [AuthMiddleware::class]);

$router->get('notifications', [NotificationController::class, 'index'], [AuthMiddleware::class]);

$router->get('profile', [UserController::class, 'profile'], [AuthMiddleware::class]);
$router->post('profile/update', [UserController::class, 'updateProfile'], [AuthMiddleware::class]);

$router->get('users', [UserController::class, 'index'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->get('users/create', [UserController::class, 'create'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->post('users/store', [UserController::class, 'store'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->get('users/edit', [UserController::class, 'edit'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->post('users/update', [UserController::class, 'update'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->post('users/role', [UserController::class, 'updateRole'], [AuthMiddleware::class, AdminMiddleware::class]);

$router->get('settings', [SettingsController::class, 'index'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->post('settings/update', [SettingsController::class, 'update'], [AuthMiddleware::class, AdminMiddleware::class]);

$router->dispatch(Request::capture());
