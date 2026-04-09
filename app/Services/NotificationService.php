<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\NotificationRepository;
use App\Repositories\UserRepository;

final class NotificationService
{
    public function __construct(
        private readonly NotificationRepository $notifications,
        private readonly UserRepository $users
    ) {
    }

    public function createTaskCreated(array $taskData, array $actor, int $taskId): void
    {
        $taskTitle = $taskData['title'];

        if (($actor['role'] ?? '') === 'admin') {
            $assignedUserId = (int) $taskData['user_id'];

            if ($assignedUserId > 0 && $assignedUserId !== (int) $actor['id']) {
                $this->notifications->create([
                    'recipient_user_id' => $assignedUserId,
                    'actor_user_id' => (int) $actor['id'],
                    'task_id' => $taskId,
                    'type' => 'task_assigned',
                    'title' => 'Nueva tarea asignada',
                    'message' => 'El administrador te asignó la tarea "' . $taskTitle . '".',
                ]);
            }

            return;
        }

        foreach ($this->users->adminIds() as $adminId) {
            if ($adminId === (int) $actor['id']) {
                continue;
            }

            $this->notifications->create([
                'recipient_user_id' => $adminId,
                'actor_user_id' => (int) $actor['id'],
                'task_id' => $taskId,
                'type' => 'task_created_by_user',
                'title' => 'Nueva tarea creada por usuario',
                'message' => $actor['name'] . ' creó la tarea "' . $taskTitle . '".',
            ]);
        }
    }

    public function createTaskUpdated(array $oldTask, array $newData, array $actor, int $taskId): void
    {
        $changes = $this->describeTaskChanges($oldTask, $newData);

        if ($changes === []) {
            return;
        }

        $taskTitle = $newData['title'] !== '' ? $newData['title'] : $oldTask['title'];
        $changeText = ' Cambios: ' . implode(', ', $changes) . '.';

        if (($actor['role'] ?? '') === 'admin') {
            $actorId = (int) $actor['id'];
            $oldUserId = (int) $oldTask['user_id'];
            $newUserId = (int) $newData['user_id'];

            if ($oldUserId !== $newUserId) {
                if ($oldUserId > 0 && $oldUserId !== $actorId) {
                    $this->notifications->create([
                        'recipient_user_id' => $oldUserId,
                        'actor_user_id' => $actorId,
                        'task_id' => $taskId,
                        'type' => 'task_unassigned',
                        'title' => 'Responsabilidad retirada',
                        'message' => 'La tarea "' . $taskTitle . '" dejó de ser tu responsabilidad.',
                    ]);
                }

                if ($newUserId > 0 && $newUserId !== $actorId) {
                    $this->notifications->create([
                        'recipient_user_id' => $newUserId,
                        'actor_user_id' => $actorId,
                        'task_id' => $taskId,
                        'type' => 'task_assigned',
                        'title' => 'Nueva responsabilidad',
                        'message' => 'El administrador te asignó la tarea "' . $taskTitle . '".',
                    ]);
                }
            } else {
                if ($newUserId > 0 && $newUserId !== $actorId) {
                    $this->notifications->create([
                        'recipient_user_id' => $newUserId,
                        'actor_user_id' => $actorId,
                        'task_id' => $taskId,
                        'type' => 'task_updated_by_admin',
                        'title' => 'Tarea actualizada por administrador',
                        'message' => 'El administrador modificó tu tarea "' . $taskTitle . '".' . $changeText,
                    ]);
                }
            }

            return;
        }

        foreach ($this->users->adminIds() as $adminId) {
            if ($adminId === (int) $actor['id']) {
                continue;
            }

            $this->notifications->create([
                'recipient_user_id' => $adminId,
                'actor_user_id' => (int) $actor['id'],
                'task_id' => $taskId,
                'type' => 'task_updated_by_user',
                'title' => 'Cambio realizado por usuario',
                'message' => $actor['name'] . ' modificó la tarea "' . $taskTitle . '".' . $changeText,
            ]);
        }
    }

    public function createTaskDeleted(array $task, array $actor): void
    {
        $taskTitle = $task['title'];

        if (($actor['role'] ?? '') === 'admin') {
            $oldUserId = (int) $task['user_id'];

            if ($oldUserId > 0 && $oldUserId !== (int) $actor['id']) {
                $this->notifications->create([
                    'recipient_user_id' => $oldUserId,
                    'actor_user_id' => (int) $actor['id'],
                    'task_id' => null,
                    'type' => 'task_deleted_by_admin',
                    'title' => 'Tarea retirada',
                    'message' => 'La tarea "' . $taskTitle . '" dejó de estar bajo tu responsabilidad.',
                ]);
            }

            return;
        }

        foreach ($this->users->adminIds() as $adminId) {
            if ($adminId === (int) $actor['id']) {
                continue;
            }

            $this->notifications->create([
                'recipient_user_id' => $adminId,
                'actor_user_id' => (int) $actor['id'],
                'task_id' => null,
                'type' => 'task_deleted_by_user',
                'title' => 'Tarea eliminada por usuario',
                'message' => $actor['name'] . ' eliminó la tarea "' . $taskTitle . '".',
            ]);
        }
    }

    private function describeTaskChanges(array $oldTask, array $newData): array
    {
        $changes = [];

        if (($oldTask['title'] ?? '') !== ($newData['title'] ?? '')) {
            $changes[] = 'título';
        }

        if ((string) ($oldTask['description'] ?? '') !== (string) ($newData['description'] ?? '')) {
            $changes[] = 'descripción';
        }

        if (($oldTask['status'] ?? '') !== ($newData['status'] ?? '')) {
            $changes[] = 'estado';
        }

        if ((string) ($oldTask['due_date'] ?? '') !== (string) ($newData['due_date'] ?? '')) {
            $changes[] = 'fecha límite';
        }

        if ((int) ($oldTask['user_id'] ?? 0) !== (int) ($newData['user_id'] ?? 0)) {
            $changes[] = 'responsable';
        }

        return $changes;
    }
}
