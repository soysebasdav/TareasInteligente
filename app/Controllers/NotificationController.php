<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;

final class NotificationController extends Controller
{
    public function index(Request $request): void
    {
        $user = $this->app->auth()->user();
        $notifications = $this->app->notificationRepository()->forUser((int) $user['id']);
        $this->app->notificationRepository()->markAllAsRead((int) $user['id']);

        $this->render('notifications.index', [
            'notifications' => $notifications,
            'unreadNotifications' => 0,
        ]);
    }
}
