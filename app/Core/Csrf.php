<?php

declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public static function ensureToken(): void
    {
        if (!Session::has('_csrf_token')) {
            Session::put('_csrf_token', bin2hex(random_bytes(32)));
        }
    }

    public static function token(): string
    {
        self::ensureToken();
        return (string) Session::get('_csrf_token');
    }

    public static function input(): string
    {
        return '<input type="hidden" name="_token" value="' . e(self::token()) . '">';
    }

    public static function validate(?string $token): bool
    {
        $sessionToken = Session::get('_csrf_token');
        return is_string($sessionToken) && is_string($token) && hash_equals($sessionToken, $token);
    }
}
