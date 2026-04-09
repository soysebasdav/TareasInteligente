<?php

declare(strict_types=1);

namespace App\Repositories;

use DateTimeImmutable;
use PDO;

final class TaskRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findByIdWithOwner(int $id): ?array
    {
        $stmt = $this->pdo->prepare('
            SELECT
                tasks.*,
                users.name AS owner_name,
                users.email AS owner_email
            FROM tasks
            INNER JOIN users ON users.id = tasks.user_id
            WHERE tasks.id = :id
            LIMIT 1
        ');
        $stmt->execute(['id' => $id]);

        $task = $stmt->fetch();
        return $task ?: null;
    }

    public function allVisibleForUser(array $user): array
    {
        if (($user['role'] ?? '') === 'admin') {
            $stmt = $this->pdo->query('
                SELECT
                    tasks.id,
                    tasks.user_id,
                    tasks.title,
                    tasks.description,
                    tasks.status,
                    tasks.due_date,
                    tasks.created_at,
                    tasks.updated_at,
                    users.name AS owner_name
                FROM tasks
                INNER JOIN users ON users.id = tasks.user_id
                ORDER BY tasks.created_at DESC, tasks.id DESC
            ');
            return $stmt->fetchAll();
        }

        $stmt = $this->pdo->prepare('
            SELECT
                tasks.id,
                tasks.user_id,
                tasks.title,
                tasks.description,
                tasks.status,
                tasks.due_date,
                tasks.created_at,
                tasks.updated_at,
                users.name AS owner_name
            FROM tasks
            INNER JOIN users ON users.id = tasks.user_id
            WHERE tasks.user_id = :user_id
            ORDER BY tasks.created_at DESC, tasks.id DESC
        ');
        $stmt->execute(['user_id' => $user['id']]);
        return $stmt->fetchAll();
    }

    public function recentVisibleForUser(array $user, int $limit = 6): array
    {
        if (($user['role'] ?? '') === 'admin') {
            $stmt = $this->pdo->prepare('
                SELECT
                    tasks.id,
                    tasks.title,
                    tasks.status,
                    tasks.due_date,
                    tasks.created_at,
                    users.name AS owner_name
                FROM tasks
                INNER JOIN users ON users.id = tasks.user_id
                ORDER BY tasks.created_at DESC, tasks.id DESC
                LIMIT :limit
            ');
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        }

        $stmt = $this->pdo->prepare('
            SELECT
                tasks.id,
                tasks.title,
                tasks.status,
                tasks.due_date,
                tasks.created_at,
                users.name AS owner_name
            FROM tasks
            INNER JOIN users ON users.id = tasks.user_id
            WHERE tasks.user_id = :user_id
            ORDER BY tasks.created_at DESC, tasks.id DESC
            LIMIT :limit
        ');
        $stmt->bindValue(':user_id', (int) $user['id'], PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countVisibleForUser(array $user, ?string $status = null): int
    {
        if (($user['role'] ?? '') === 'admin') {
            $sql = 'SELECT COUNT(*) FROM tasks';
            $params = [];

            if ($status !== null) {
                $sql .= ' WHERE status = :status';
                $params['status'] = $status;
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);

            return (int) $stmt->fetchColumn();
        }

        $sql = 'SELECT COUNT(*) FROM tasks WHERE user_id = :user_id';
        $params = ['user_id' => $user['id']];

        if ($status !== null) {
            $sql .= ' AND status = :status';
            $params['status'] = $status;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO tasks (user_id, title, description, status, due_date)
            VALUES (:user_id, :title, :description, :status, :due_date)
        ');
        $stmt->execute([
            'user_id' => $data['user_id'],
            'title' => $data['title'],
            'description' => $data['description'] !== '' ? $data['description'] : null,
            'status' => $data['status'],
            'due_date' => $data['due_date'],
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $stmt = $this->pdo->prepare('
            UPDATE tasks
            SET
                user_id = :user_id,
                title = :title,
                description = :description,
                status = :status,
                due_date = :due_date
            WHERE id = :id
        ');
        $stmt->execute([
            'id' => $id,
            'user_id' => $data['user_id'],
            'title' => $data['title'],
            'description' => $data['description'] !== '' ? $data['description'] : null,
            'status' => $data['status'],
            'due_date' => $data['due_date'],
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM tasks WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function calendarTasks(array $user, int $year, int $month): array
    {
        $start = sprintf('%04d-%02d-01', $year, $month);
        $end = (new DateTimeImmutable($start))->modify('last day of this month')->format('Y-m-d');

        if (($user['role'] ?? '') === 'admin') {
            $stmt = $this->pdo->prepare('
                SELECT
                    tasks.id,
                    tasks.title,
                    tasks.status,
                    tasks.due_date,
                    tasks.user_id,
                    users.name AS owner_name
                FROM tasks
                INNER JOIN users ON users.id = tasks.user_id
                WHERE tasks.due_date BETWEEN :start_date AND :end_date
                ORDER BY tasks.due_date ASC, tasks.created_at ASC, tasks.id ASC
            ');
            $stmt->execute([
                'start_date' => $start,
                'end_date' => $end,
            ]);
        } else {
            $stmt = $this->pdo->prepare('
                SELECT
                    tasks.id,
                    tasks.title,
                    tasks.status,
                    tasks.due_date,
                    tasks.user_id,
                    users.name AS owner_name
                FROM tasks
                INNER JOIN users ON users.id = tasks.user_id
                WHERE tasks.user_id = :user_id
                  AND tasks.due_date BETWEEN :start_date AND :end_date
                ORDER BY tasks.due_date ASC, tasks.created_at ASC, tasks.id ASC
            ');
            $stmt->execute([
                'user_id' => $user['id'],
                'start_date' => $start,
                'end_date' => $end,
            ]);
        }

        $grouped = [];
        foreach ($stmt->fetchAll() as $task) {
            $grouped[$task['due_date']][] = $task;
        }

        return $grouped;
    }
}
