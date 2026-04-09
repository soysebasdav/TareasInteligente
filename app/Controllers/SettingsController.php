<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;

final class SettingsController extends Controller
{
    public function index(Request $request): void
    {
        $timeout = (int) $this->app->settingRepository()->get(
            'inactivity_timeout_minutes',
            (string) $this->app->config()->get('app.session.timeout_fallback_minutes', 10)
        );
        $timeout = max(1, min(240, $timeout));

        $this->render('settings.index', [
            'formError' => null,
            'timeout' => $timeout,
        ]);
    }

    public function update(Request $request): void
    {
        if (!Csrf::validate((string) $request->input('_token'))) {
            \App\Core\Session::flash('error', 'La sesión del formulario expiró. Intenta de nuevo.');
            redirect_to('settings');
        }

        $timeout = (int) $request->input('inactivity_timeout_minutes', 10);

        if ($timeout < 1 || $timeout > 240) {
            $this->render('settings.index', [
                'formError' => 'El tiempo de inactividad debe estar entre 1 y 240 minutos.',
                'timeout' => $timeout,
            ]);
            return;
        }

        try {
            $this->app->settingRepository()->set('inactivity_timeout_minutes', (string) $timeout);
            \App\Core\Session::put('_last_activity', time());
            \App\Core\Session::flash('success', "Configuración guardada. El cierre por inactividad ahora es de {$timeout} minutos.");
            redirect_to('settings');
        } catch (\Throwable) {
            $this->render('settings.index', [
                'formError' => 'No fue posible guardar la configuración. Intenta nuevamente.',
                'timeout' => $timeout,
            ]);
        }
    }
}
