<?php

declare(strict_types=1);

use App\Core\Application;
use App\Core\Csrf;

function app(): Application
{
    return Application::instance();
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function current_route(): string
{
    return trim((string) ($_GET['route'] ?? ''), '/');
}

function route_url(string $route = '', array $params = []): string
{
    $params = array_merge(['route' => $route], $params);
    $base = strtok((string) ($_SERVER['REQUEST_URI'] ?? '/'), '?');
    return e($base . '?' . http_build_query($params));
}

function redirect_to(string $route = '', array $params = []): void
{
    $params = array_merge(['route' => $route], $params);
    $base = strtok((string) ($_SERVER['REQUEST_URI'] ?? '/'), '?');
    header('Location: ' . $base . '?' . http_build_query($params));
    exit;
}

function asset_url(string $path): string
{
    $base = defined('APP_ASSET_BASE') ? (string) APP_ASSET_BASE : rtrim(dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/\\');

    if ($base === '' || $base === '.' || $base === '/') {
        $base = '';
    }

    return e($base . '/assets/' . ltrim($path, '/'));
}

function csrf_input(): string
{
    return Csrf::input();
}

function sanitize_single_line_text(mixed $value, ?int $maxLength = null): string
{
    $text = html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = strip_tags($text);
    $text = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $text) ?? $text;
    $text = preg_replace('/\s+/u', ' ', trim($text)) ?? trim($text);

    if ($maxLength !== null) {
        $text = mb_substr($text, 0, $maxLength);
    }

    return $text;
}

function sanitize_multiline_text(mixed $value, ?int $maxLength = null): string
{
    $text = html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = strip_tags($text);
    $text = str_replace(["\r\n", "\r"], "\n", $text);
    $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/u', '', $text) ?? $text;
    $text = preg_replace("/\n{3,}/", "\n\n", trim($text)) ?? trim($text);

    if ($maxLength !== null) {
        $text = mb_substr($text, 0, $maxLength);
    }

    return $text;
}

function sanitize_email_input(mixed $value): string
{
    $email = mb_strtolower(trim((string) $value));
    $email = (string) filter_var($email, FILTER_SANITIZE_EMAIL);

    return mb_substr($email, 0, 150);
}

function sanitize_enum_value(mixed $value): string
{
    $value = trim((string) $value);
    return preg_replace('/[^a-z0-9_]/i', '', $value) ?? '';
}

function sanitize_date_input(mixed $value): ?string
{
    $date = trim((string) $value);

    if ($date === '') {
        return null;
    }

    $date = preg_replace('/[^0-9-]/', '', $date) ?? '';
    return $date !== '' ? mb_substr($date, 0, 10) : null;
}

function status_label(string $status): string
{
    return match ($status) {
        'pending' => 'Pendiente',
        'in_progress' => 'En progreso',
        'completed' => 'Completada',
        'overdue' => 'Retraso',
        default => 'Desconocido',
    };
}

function status_badge_class(string $status): string
{
    return match ($status) {
        'pending' => 'badge-pending',
        'in_progress' => 'badge-progress',
        'completed' => 'badge-done',
        'overdue' => 'badge-overdue',
        default => 'badge-muted',
    };
}

function is_task_overdue(array $task, ?string $today = null): bool
{
    $status = (string) ($task['status'] ?? '');
    $dueDate = (string) ($task['due_date'] ?? '');

    if ($status === 'completed' || $dueDate === '') {
        return false;
    }

    $today = $today ?: date('Y-m-d');

    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $dueDate) === 1 && $dueDate < $today;
}

function effective_task_status(array $task, ?string $today = null): string
{
    return is_task_overdue($task, $today) ? 'overdue' : (string) ($task['status'] ?? 'pending');
}

function format_date(?string $date): string
{
    if (!$date) {
        return 'Sin fecha';
    }

    $timestamp = strtotime($date);

    if ($timestamp === false) {
        return 'Sin fecha';
    }

    return date('d M Y', $timestamp);
}

function format_datetime(?string $date): string
{
    if (!$date) {
        return 'Sin fecha';
    }

    $timestamp = strtotime($date);

    if ($timestamp === false) {
        return 'Sin fecha';
    }

    return date('d M Y H:i', $timestamp);
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));
    $letters = '';

    foreach ($parts as $part) {
        if ($part !== '') {
            $letters .= substr($part, 0, 1);
        }

        if (strlen($letters) >= 2) {
            break;
        }
    }

    return strtoupper($letters ?: 'U');
}

function month_name_es(int $month): string
{
    return [
        1 => 'Enero',
        2 => 'Febrero',
        3 => 'Marzo',
        4 => 'Abril',
        5 => 'Mayo',
        6 => 'Junio',
        7 => 'Julio',
        8 => 'Agosto',
        9 => 'Septiembre',
        10 => 'Octubre',
        11 => 'Noviembre',
        12 => 'Diciembre',
    ][$month] ?? 'Mes';
}

function build_calendar_matrix(int $year, int $month): array
{
    $firstDay = new DateTimeImmutable(sprintf('%04d-%02d-01', $year, $month));
    $daysInMonth = (int) $firstDay->format('t');
    $firstWeekday = (int) $firstDay->format('N');

    $cells = [];

    for ($i = 1; $i < $firstWeekday; $i++) {
        $cells[] = null;
    }

    for ($day = 1; $day <= $daysInMonth; $day++) {
        $cells[] = $day;
    }

    while (count($cells) % 7 !== 0) {
        $cells[] = null;
    }

    return array_chunk($cells, 7);
}
