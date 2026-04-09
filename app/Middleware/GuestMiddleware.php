<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Core\Application;
use App\Core\Request;

final class GuestMiddleware
{
    public function handle(Request $request): void
    {
        if (Application::instance()->auth()->check()) {
            redirect_to('dashboard');
        }
    }
}
