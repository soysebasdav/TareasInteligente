<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

final class NotificationRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function create(array $data): void
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO notifications (
                recipient_user_id,
                actor_user_id,
                task_id,
                type,
                title,
                message
            ) VALUES (
                :recipient_user_id,
                :actor_user_id,
                :task_id,
                :type,
                :title,
                :message
            )
        ');

        $stmt->execute([
            'recipient_user_id' => $data['recipient_user_id'],
            'actor_user_id' => $data['actor_user_id'],
            'task_id' => $data['task_id'],
            'type' => $data['type'],
            'title' => $data['title'],
            'message' => $data['message'],
        ]);
    }

    public function countUnread(int $userId): int
    {
        $stmt = $this->pdo->prepare('
            SELECT COUNT(*)
            FROM notifications
            WHERE recipient_user_id = :user_id
              AND is_read = 0
        ');
        $stmt->execute(['user_id' => $userId]);

        return (int) $stmt->fetchColumn();
    }

    public function markAllAsRead(int $userId): void
    {
        $stmt = $this->pdo->prepare('
            UPDATE notifications
            SET is_read = 1
            WHERE recipient_user_id = :user_id
              AND is_read = 0
        ');
        $stmt->execute(['user_id' => $userId]);
    }

    public function forUser(int $userId, int $limit = 50): array
    {
        $stmt = $this->pdo->prepare('
            SELECT
                notifications.*,
                actor.name AS actor_name
            FROM notifications
            LEFT JOIN users AS actor ON actor.id = notifications.actor_user_id
            WHERE notifications.recipient_user_id = :user_id
            ORDER BY notifications.created_at DESC, notifications.id DESC
            LIMIT :limit
        ');
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
