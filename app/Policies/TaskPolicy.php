<?php

declare(strict_types=1);

namespace App\Policies;

final class TaskPolicy
{
    public static function canManage(array $task, array $user): bool
    {
        return ($user['role'] ?? '') === 'admin' || (int) ($task['user_id'] ?? 0) === (int) ($user['id'] ?? 0);
    }

    public static function canView(array $task, array $user): bool
    {
        return self::canManage($task, $user);
    }
}
