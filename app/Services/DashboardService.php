<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\TaskRepository;

final class DashboardService
{
    public function __construct(private readonly TaskRepository $tasks)
    {
    }

    public function summary(array $user): array
    {
        return [
            'scopeLabel' => ($user['role'] ?? '') === 'admin' ? 'Todas las tareas' : 'Tus tareas',
            'totalTasks' => $this->tasks->countVisibleForUser($user),
            'pendingTasks' => $this->tasks->countVisibleForUser($user, 'pending'),
            'inProgressTasks' => $this->tasks->countVisibleForUser($user, 'in_progress'),
            'completedTasks' => $this->tasks->countVisibleForUser($user, 'completed'),
            'recentTasks' => $this->tasks->recentVisibleForUser($user, 6),
        ];
    }
}
