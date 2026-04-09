<?php

declare(strict_types=1);

use App\Config\Config;
use App\Core\Application;
use App\Core\Autoloader;
use App\Core\Container;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\ErrorHandler;
use App\Core\Session;
use App\Repositories\NotificationRepository;
use App\Repositories\SettingRepository;
use App\Repositories\TaskRepository;
use App\Repositories\UserRepository;
use App\Services\AuthService;
use App\Services\DashboardService;
use App\Services\NotificationService;
use App\Services\TaskService;

require_once __DIR__ . '/Core/Autoloader.php';

Autoloader::register(dirname(__DIR__) . '/app');

require_once dirname(__DIR__) . '/app/Support/helpers.php';

$config = new Config(dirname(__DIR__));
date_default_timezone_set((string) $config->get('app.timezone', 'America/Bogota'));

ErrorHandler::register((bool) $config->get('app.debug', true));

Session::start(
    (string) $config->get('app.session.name', 'taskflow_session'),
    (string) $config->get('app.session.same_site', 'Lax')
);

$container = new Container();

$container->singleton(Config::class, fn () => $config);
$container->singleton(Database::class, fn (Container $c) => new Database($c->get(Config::class)));
$container->singleton(PDO::class, fn (Container $c) => $c->get(Database::class)->connection());

$container->singleton(UserRepository::class, fn (Container $c) => new UserRepository($c->get(PDO::class)));
$container->singleton(TaskRepository::class, fn (Container $c) => new TaskRepository($c->get(PDO::class)));
$container->singleton(NotificationRepository::class, fn (Container $c) => new NotificationRepository($c->get(PDO::class)));
$container->singleton(SettingRepository::class, fn (Container $c) => new SettingRepository($c->get(PDO::class)));

$container->singleton(AuthService::class, fn (Container $c) => new AuthService($c->get(UserRepository::class)));
$container->singleton(NotificationService::class, fn (Container $c) => new NotificationService(
    $c->get(NotificationRepository::class),
    $c->get(UserRepository::class)
));
$container->singleton(TaskService::class, fn (Container $c) => new TaskService(
    $c->get(TaskRepository::class),
    $c->get(UserRepository::class),
    $c->get(NotificationService::class),
    $c->get(PDO::class)
));
$container->singleton(DashboardService::class, fn (Container $c) => new DashboardService($c->get(TaskRepository::class)));

$container->singleton(App\Core\Router::class, fn (Container $c) => new App\Core\Router($c));

$container->singleton(App\Middleware\AuthMiddleware::class, fn () => new App\Middleware\AuthMiddleware());
$container->singleton(App\Middleware\AdminMiddleware::class, fn () => new App\Middleware\AdminMiddleware());
$container->singleton(App\Middleware\GuestMiddleware::class, fn () => new App\Middleware\GuestMiddleware());

$container->singleton(App\Controllers\AuthController::class, fn () => new App\Controllers\AuthController());
$container->singleton(App\Controllers\DashboardController::class, fn () => new App\Controllers\DashboardController());
$container->singleton(App\Controllers\TaskController::class, fn () => new App\Controllers\TaskController());
$container->singleton(App\Controllers\AgendaController::class, fn () => new App\Controllers\AgendaController());
$container->singleton(App\Controllers\NotificationController::class, fn () => new App\Controllers\NotificationController());
$container->singleton(App\Controllers\UserController::class, fn () => new App\Controllers\UserController());
$container->singleton(App\Controllers\SettingsController::class, fn () => new App\Controllers\SettingsController());

$app = new Application($container);
Application::setInstance($app);

Csrf::ensureToken();

if ($app->auth()->check()) {
    $timeout = (int) $app->settingRepository()->get(
        'inactivity_timeout_minutes',
        (string) $config->get('app.session.timeout_fallback_minutes', 10)
    );
    $timeout = max(1, min(240, $timeout));

    $lastActivity = (int) Session::get('_last_activity', time());
    if ((time() - $lastActivity) > ($timeout * 60)) {
        $app->auth()->logout();
        Session::flash('warning', 'Tu sesión se cerró por inactividad.');
        redirect_to('login');
    }

    Session::put('_last_activity', time());
}
