<?php

declare(strict_types=1);

namespace App\Core;

use App\Repositories\NotificationRepository;
use App\Repositories\SettingRepository;
use App\Repositories\TaskRepository;
use App\Repositories\UserRepository;
use App\Services\AuthService;
use App\Services\DashboardService;
use App\Services\NotificationService;
use App\Services\TaskService;

final class Application
{
    private static ?self $instance = null;

    public function __construct(private readonly Container $container)
    {
    }

    public static function setInstance(self $app): void
    {
        self::$instance = $app;
    }

    public static function instance(): self
    {
        if (!self::$instance) {
            throw new \RuntimeException('Application has not been bootstrapped.');
        }

        return self::$instance;
    }

    public function container(): Container
    {
        return $this->container;
    }

    public function router(): Router
    {
        return $this->container->get(Router::class);
    }

    public function auth(): AuthService
    {
        return $this->container->get(AuthService::class);
    }

    public function taskService(): TaskService
    {
        return $this->container->get(TaskService::class);
    }

    public function dashboardService(): DashboardService
    {
        return $this->container->get(DashboardService::class);
    }

    public function notificationService(): NotificationService
    {
        return $this->container->get(NotificationService::class);
    }

    public function taskRepository(): TaskRepository
    {
        return $this->container->get(TaskRepository::class);
    }

    public function userRepository(): UserRepository
    {
        return $this->container->get(UserRepository::class);
    }

    public function notificationRepository(): NotificationRepository
    {
        return $this->container->get(NotificationRepository::class);
    }

    public function settingRepository(): SettingRepository
    {
        return $this->container->get(SettingRepository::class);
    }

    public function config(): \App\Config\Config
    {
        return $this->container->get(\App\Config\Config::class);
    }
}
