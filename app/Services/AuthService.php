<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Session;
use App\Repositories\UserRepository;

final class AuthService
{
    public function __construct(private readonly UserRepository $users)
    {
    }

    public function attempt(string $email, string $password): bool
    {
        $email = sanitize_email_input($email);
        $user = $this->users->findByEmail($email);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, (string) $user['password_hash'])) {
            return false;
        }

        Session::regenerate(true);
        $this->storeAuthenticatedUser($user);
        Session::put('_last_activity', time());

        return true;
    }

    public function check(): bool
    {
        return Session::has('auth_user');
    }

    public function user(): ?array
    {
        $user = Session::get('auth_user');
        return is_array($user) ? $user : null;
    }

    public function isAdmin(): bool
    {
        return $this->check() && (($this->user()['role'] ?? '') === 'admin');
    }

    public function refreshUser(int $id): void
    {
        $user = $this->users->findById($id);

        if (!$user) {
            $this->logout();
            return;
        }

        $this->storeAuthenticatedUser($user);
        Session::put('_last_activity', time());
    }

    public function logout(): void
    {
        Session::restart();
    }

    private function storeAuthenticatedUser(array $user): void
    {
        Session::put('auth_user', [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ]);
    }
}
