<?php

declare(strict_types=1);

namespace App\Services;

use App\Policies\TaskPolicy;
use App\Repositories\TaskRepository;
use App\Repositories\UserRepository;
use DateTime;
use PDO;
use RuntimeException;

final class TaskService
{
    public function __construct(
        private readonly TaskRepository $tasks,
        private readonly UserRepository $users,
        private readonly NotificationService $notifications,
        private readonly PDO $pdo
    ) {
    }

    public function normalize(array $source, array $currentUser, bool $isAdmin): array
    {
        $title = sanitize_single_line_text($source['title'] ?? '', 150);
        $description = sanitize_multiline_text($source['description'] ?? '', 65535);
        $status = sanitize_enum_value($source['status'] ?? 'pending');
        $dueDate = sanitize_date_input($source['due_date'] ?? '');
        $userId = $isAdmin ? (int) ($source['user_id'] ?? 0) : (int) $currentUser['id'];

        return [
            'title' => $title,
            'description' => $description,
            'status' => $status,
            'due_date' => $dueDate,
            'user_id' => $userId,
        ];
    }

    public function validate(array $data): array
    {
        $errors = [];

        if ($data['title'] === '') {
            $errors[] = 'El título es obligatorio.';
        } elseif (mb_strlen($data['title']) > 150) {
            $errors[] = 'El título no puede superar los 150 caracteres.';
        }

        if (mb_strlen((string) ($data['description'] ?? '')) > 65535) {
            $errors[] = 'La descripción es demasiado extensa.';
        }

        if (!in_array($data['status'], ['pending', 'in_progress', 'completed'], true)) {
            $errors[] = 'El estado seleccionado no es válido.';
        }

        if (!$this->isValidDateValue($data['due_date'])) {
            $errors[] = 'La fecha límite no tiene un formato válido.';
        }

        if ((int) $data['user_id'] <= 0 || !$this->users->existsById((int) $data['user_id'])) {
            $errors[] = 'El usuario responsable no es válido.';
        }

        return $errors;
    }

    public function create(array $data, array $actor): int
    {
        try {
            $this->pdo->beginTransaction();
            $taskId = $this->tasks->create($data);
            $this->notifications->createTaskCreated($data, $actor, $taskId);
            $this->pdo->commit();

            return $taskId;
        } catch (\Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw new RuntimeException('No fue posible crear la tarea.', 0, $exception);
        }
    }

    public function update(int $taskId, array $data, array $actor): void
    {
        $existing = $this->tasks->findByIdWithOwner($taskId);

        if (!$existing) {
            throw new RuntimeException('La tarea que intentas editar no existe.');
        }

        if (!TaskPolicy::canManage($existing, $actor)) {
            throw new RuntimeException('No tienes permiso para editar esta tarea.');
        }

        try {
            $this->pdo->beginTransaction();
            $this->tasks->update($taskId, $data);
            $this->notifications->createTaskUpdated($existing, $data, $actor, $taskId);
            $this->pdo->commit();
        } catch (\Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw new RuntimeException('No fue posible actualizar la tarea.', 0, $exception);
        }
    }

    public function delete(int $taskId, array $actor): void
    {
        $existing = $this->tasks->findByIdWithOwner($taskId);

        if (!$existing) {
            throw new RuntimeException('La tarea que intentas eliminar no existe.');
        }

        if (!TaskPolicy::canManage($existing, $actor)) {
            throw new RuntimeException('No tienes permiso para eliminar esta tarea.');
        }

        try {
            $this->pdo->beginTransaction();
            $this->notifications->createTaskDeleted($existing, $actor);
            $this->tasks->delete($taskId);
            $this->pdo->commit();
        } catch (\Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            throw new RuntimeException('No fue posible eliminar la tarea.', 0, $exception);
        }
    }

    private function isValidDateValue(?string $date): bool
    {
        if ($date === null || $date === '') {
            return true;
        }

        $parsed = DateTime::createFromFormat('Y-m-d', $date);

        return $parsed instanceof DateTime && $parsed->format('Y-m-d') === $date;
    }
}
