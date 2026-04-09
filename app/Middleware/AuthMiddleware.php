<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Application;
use App\Core\Request;
use App\Core\Session;

final class AuthMiddleware
{
    public function __construct()
    {
    }

    public function handle(Request $request): void
    {
        if (!Application::instance()->auth()->check()) {
            Session::flash('warning', 'Debes iniciar sesión para continuar.');
            redirect_to('login');
        }
    }
}
