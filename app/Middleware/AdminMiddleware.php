<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Application;
use App\Core\Request;
use App\Core\Session;

final class AdminMiddleware
{
    public function handle(Request $request): void
    {
        if (!Application::instance()->auth()->isAdmin()) {
            Session::flash('error', 'No tienes permisos para acceder a este módulo.');
            redirect_to('dashboard');
        }
    }
}
