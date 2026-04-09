<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;
use Throwable;

final class SettingRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function get(string $key, string $default = ''): string
    {
        try {
            $stmt = $this->pdo->prepare('SELECT setting_value FROM app_settings WHERE setting_key = :setting_key LIMIT 1');
            $stmt->execute(['setting_key' => $key]);
            $value = $stmt->fetchColumn();

            return $value !== false ? (string) $value : $default;
        } catch (Throwable) {
            return $default;
        }
    }

    public function set(string $key, string $value): void
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO app_settings (setting_key, setting_value)
            VALUES (:setting_key, :setting_value)
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ');
        $stmt->execute([
            'setting_key' => $key,
            'setting_value' => $value,
        ]);
    }
}
