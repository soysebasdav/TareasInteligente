<?php

declare(strict_types=1);

namespace App\Core;

use App\Repositories\NotificationRepository;

abstract class Controller
{
    protected Application $app;

    public function __construct()
    {
        $this->app = Application::instance();
    }

    protected function render(string $template, array $data = [], string $layout = 'app'): void
    {
        $currentUser = $this->app->auth()->user();
        $unreadNotifications = 0;

        $inactivityTimeoutMinutes = 0;

        if ($currentUser) {
            $unreadNotifications = $this->app->notificationRepository()->countUnread((int) $currentUser['id']);
            $inactivityTimeoutMinutes = (int) $this->app->settingRepository()->get(
                'inactivity_timeout_minutes',
                (string) $this->app->config()->get('app.session.timeout_fallback_minutes', 10)
            );
            $inactivityTimeoutMinutes = max(1, min(240, $inactivityTimeoutMinutes));
        }

        View::render($template, array_merge([
            'appName' => $this->app->config()->get('app.name', 'TaskFlow Pro'),
            'currentUser' => $currentUser,
            'currentRoute' => current_route(),
            'unreadNotifications' => $unreadNotifications,
            'inactivityTimeoutMinutes' => $inactivityTimeoutMinutes,
            'flashSuccess' => \App\Core\Session::pullFlash('success'),
            'flashError' => \App\Core\Session::pullFlash('error'),
            'flashWarning' => \App\Core\Session::pullFlash('warning'),
        ], $data), $layout);
    }
}
