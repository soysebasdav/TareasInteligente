<?php

declare(strict_types=1);

namespace App\Core;

use App\Config\Config;
use PDO;
use PDOException;

final class Database
{
    private ?PDO $connection = null;

    public function __construct(private readonly Config $config)
    {
    }

    public function connection(): PDO
    {
        if ($this->connection instanceof PDO) {
            return $this->connection;
        }

        $host = (string) $this->config->get('database.host', '127.0.0.1');
        $port = (string) $this->config->get('database.port', '3306');
        $name = (string) $this->config->get('database.name', 'task_manager_test');
        $charset = (string) $this->config->get('database.charset', 'utf8mb4');
        $user = (string) $this->config->get('database.username', 'root');
        $password = (string) $this->config->get('database.password', '');

        $dsn = "mysql:host={$host};port={$port};dbname={$name};charset={$charset}";

        try {
            $this->connection = new PDO($dsn, $user, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $exception) {
            throw new PDOException('No fue posible conectar con la base de datos: ' . $exception->getMessage(), (int) $exception->getCode(), $exception);
        }

        return $this->connection;
    }
}
