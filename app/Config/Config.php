<?php

declare(strict_types=1);

namespace App\Config;

final class Config
{
    private array $config = [];
    private array $env = [];

    public function __construct(private readonly string $basePath)
    {
        $this->env = $this->loadEnv($this->basePath . '/.env');
        $this->config = [
            'app' => require $this->basePath . '/config/app.php',
            'database' => require $this->basePath . '/config/database.php',
        ];
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $value = $this->config;

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }

            $value = $value[$segment];
        }

        return $value;
    }

    public function env(string $key, mixed $default = null): mixed
    {
        return $this->env[$key] ?? $default;
    }

    private function loadEnv(string $file): array
    {
        if (!is_file($file)) {
            return [];
        }

        $values = [];
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);

            if ((str_starts_with($value, '"') && str_ends_with($value, '"')) || (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
                $value = substr($value, 1, -1);
            }

            $values[$key] = $value;
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }

        return $values;
    }
}
