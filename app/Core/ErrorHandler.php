<?php

declare(strict_types=1);

namespace App\Core;

use ErrorException;
use Throwable;

final class ErrorHandler
{
    private static bool $debug = false;

    public static function register(bool $debug): void
    {
        self::$debug = $debug;

        set_exception_handler([self::class, 'handleException']);
        set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
            if (!(error_reporting() & $severity)) {
                return false;
            }

            throw new ErrorException($message, 0, $severity, $file, $line);
        });
    }

    public static function handleException(Throwable $exception): void
    {
        self::logException($exception, 500, 'Unhandled exception');

        self::render(
            500,
            'Ocurrió un error inesperado',
            'La aplicación no pudo completar la operación solicitada. Puedes volver al sistema e intentarlo de nuevo.',
            $exception
        );
    }

    public static function renderHttpError(int $statusCode, string $title, string $message): void
    {
        self::render($statusCode, $title, $message, null);
    }

    private static function render(int $statusCode, string $title, string $message, ?Throwable $exception): void
    {
        if (!headers_sent()) {
            http_response_code($statusCode);
            header('Content-Type: text/html; charset=UTF-8');
        }

        $homeUrl = self::homeUrl();
        $isAuthenticated = self::isAuthenticated();
        $backLabel = $isAuthenticated ? 'Volver al dashboard' : 'Ir al inicio de sesión';
        $detail = self::$debug && $exception !== null ? $exception->getMessage() : null;
        $location = self::$debug && $exception !== null
            ? basename($exception->getFile()) . ':' . $exception->getLine()
            : null;

        echo '<!DOCTYPE html>';
        echo '<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
        echo '<title>' . \e($title) . '</title>';
        echo '<style>';
        echo 'body{margin:0;font-family:Roboto,Arial,sans-serif;background:#f4f7fb;color:#192843;display:flex;align-items:center;justify-content:center;min-height:100vh;padding:24px;}';
        echo '.card{width:100%;max-width:760px;background:#fff;border-radius:24px;padding:32px;box-shadow:0 20px 50px rgba(25,40,67,.12);}';
        echo '.eyebrow{display:inline-flex;align-items:center;gap:8px;padding:6px 12px;border-radius:999px;background:#e8f7f3;color:#03AB90;font-weight:700;font-size:12px;letter-spacing:.04em;text-transform:uppercase;}';
        echo 'h1{margin:18px 0 12px;font-size:32px;line-height:1.15;}';
        echo 'p{margin:0 0 14px;color:#44546a;font-size:16px;line-height:1.65;}';
        echo '.actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:22px;}';
        echo '.btn{display:inline-block;text-decoration:none;border:none;border-radius:14px;padding:12px 18px;font-weight:700;}';
        echo '.btn-primary{background:#192843;color:#fff;}';
        echo '.btn-secondary{background:#eef2f7;color:#192843;}';
        echo '.debug{margin-top:22px;padding:16px;border-radius:16px;background:#fff4ef;border:1px solid #ffd8c2;}';
        echo '.debug strong{display:block;margin-bottom:6px;color:#E75912;}';
        echo 'code{display:block;white-space:pre-wrap;word-break:break-word;background:#fff;border-radius:12px;padding:12px;color:#192843;}';
        echo '</style></head><body>';
        echo '<div class="card">';
        echo '<span class="eyebrow">TaskFlow Pro</span>';
        echo '<h1>' . \e($title) . '</h1>';
        echo '<p>' . \e($message) . '</p>';
        echo '<div class="actions">';
        echo '<a class="btn btn-primary" href="' . \e($homeUrl) . '">' . \e($backLabel) . '</a>';
        echo '<a class="btn btn-secondary" href="javascript:history.back()">Volver atrás</a>';
        echo '</div>';

        if ($detail !== null) {
            echo '<div class="debug">';
            echo '<strong>Detalle técnico</strong>';
            echo '<code>' . \e($detail) . ($location ? "\n" . \e($location) : '') . '</code>';
            echo '</div>';
        }

        echo '</div></body></html>';
        exit;
    }

    private static function logException(Throwable $exception, int $statusCode, string $context): void
    {
        error_log(sprintf(
            '[TaskFlow Pro] %s | HTTP %d | %s in %s:%d',
            $context,
            $statusCode,
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine()
        ));
    }

    private static function homeUrl(): string
    {
        $base = strtok((string) ($_SERVER['REQUEST_URI'] ?? '/'), '?');
        $route = self::isAuthenticated() ? 'dashboard' : 'login';

        return $base . '?route=' . $route;
    }

    private static function isAuthenticated(): bool
    {
        try {
            return Application::instance()->auth()->check();
        } catch (\Throwable) {
            return false;
        }
    }
}
