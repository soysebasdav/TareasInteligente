<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;

final class DashboardController extends Controller
{
    public function home(Request $request): void
    {
        if ($this->app->auth()->check()) {
            redirect_to('dashboard');
        }

        redirect_to('login');
    }

    public function index(Request $request): void
    {
        $summary = $this->app->dashboardService()->summary($this->app->auth()->user());

        $this->render('dashboard.index', $summary);
    }
}
