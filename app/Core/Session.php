<?php

declare(strict_types=1);

namespace App\Core;

final class Session
{
    private static string $sessionName = 'taskflow_session';
    private static string $sameSite = 'Lax';

    public static function start(string $sessionName = 'taskflow_session', string $sameSite = 'Lax'): void
    {
        self::$sessionName = $sessionName;
        self::$sameSite = $sameSite;

        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_name($sessionName);
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'domain' => '',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => $sameSite,
        ]);

        session_start();
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function has(string $key): bool
    {
        return array_key_exists($key, $_SESSION);
    }

    public static function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function regenerate(bool $deleteOldSession = true): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id($deleteOldSession);
        }
    }

    public static function invalidate(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'] ?: '/',
                'domain' => $params['domain'] ?: '',
                'secure' => (bool) $params['secure'],
                'httponly' => (bool) $params['httponly'],
                'samesite' => $params['samesite'] ?? self::$sameSite,
            ]);
        }

        session_destroy();
    }

    public static function restart(): void
    {
        self::invalidate();
        self::start(self::$sessionName, self::$sameSite);
        self::regenerate(true);
    }

    public static function flash(string $key, string $message): void
    {
        $_SESSION['_flash'][$key] = $message;
    }

    public static function pullFlash(string $key): ?string
    {
        $value = $_SESSION['_flash'][$key] ?? null;
        if ($value !== null) {
            unset($_SESSION['_flash'][$key]);
        }

        return $value;
    }
}
