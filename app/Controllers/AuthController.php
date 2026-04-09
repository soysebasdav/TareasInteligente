<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Session;

final class AuthController extends Controller
{
    public function showLogin(Request $request): void
    {
        $this->render('auth.login', [
            'notice' => null,
        ], 'guest');
    }

    public function login(Request $request): void
    {
        if (!Csrf::validate((string) $request->input('_token'))) {
            Session::flash('error', 'La sesión del formulario expiró. Intenta de nuevo.');
            redirect_to('login');
        }

        $email = sanitize_email_input($request->input('email', ''));
        $password = (string) $request->input('password', '');

        if ($email === '' || $password === '') {
            $this->render('auth.login', [
                'error' => 'Correo y contraseña son obligatorios.',
                'email' => $email,
            ], 'guest');
            return;
        }

        if ($this->app->auth()->attempt($email, $password)) {
            Session::flash('success', 'Bienvenido de nuevo.');
            redirect_to('dashboard');
        }

        $this->render('auth.login', [
            'error' => 'Credenciales inválidas. Verifica tus datos.',
            'email' => $email,
        ], 'guest');
    }

    public function logout(Request $request): void
    {
        if (!Csrf::validate((string) $request->input('_token'))) {
            Session::flash('error', 'No fue posible cerrar la sesión. Intenta de nuevo.');
            redirect_to('dashboard');
        }

        $reason = trim((string) $request->input('reason', ''));

        $this->app->auth()->logout();

        if ($reason === 'inactive') {
            Session::flash('warning', 'Tu sesión se cerró automáticamente por inactividad.');
        } else {
            Session::flash('success', 'Sesión cerrada correctamente.');
        }

        redirect_to('login');
    }

    public function ping(Request $request): void
    {
        if (!Csrf::validate((string) $request->input('_token'))) {
            http_response_code(419);
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['ok' => false, 'message' => 'CSRF inválido.']);
            return;
        }

        Session::put('_last_activity', time());

        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['ok' => true, 'timestamp' => time()]);
    }
}
