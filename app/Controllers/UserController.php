<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Session;
use RuntimeException;

final class UserController extends Controller
{
    public function index(Request $request): void
    {
        $this->render('users.index', [
            'users' => $this->app->userRepository()->all(),
        ]);
    }

    public function create(Request $request): void
    {
        $this->renderCreateForm();
    }

    public function store(Request $request): void
    {
        if (!Csrf::validate((string) $request->input('_token'))) {
            Session::flash('error', 'La sesión del formulario expiró. Intenta de nuevo.');
            redirect_to('users/create');
        }

        $form = $this->sanitizeUserForm($request, true, 'user');
        $password = (string) $request->input('password', '');

        $error = $this->validateUserForm($form, $password, null, true);

        if ($error !== null) {
            $this->renderCreateForm($error, $form);
            return;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        if ($passwordHash === false) {
            $this->renderCreateForm('No fue posible proteger la contraseña del usuario. Intenta nuevamente.', $form);
            return;
        }

        try {
            $this->app->userRepository()->create([
                'name' => $form['name'],
                'email' => $form['email'],
                'password_hash' => $passwordHash,
                'role' => $form['role'],
            ]);
        } catch (\Throwable) {
            $this->renderCreateForm('No fue posible crear el usuario. Verifica la información e intenta de nuevo.', $form);
            return;
        }

        Session::flash('success', 'Usuario creado correctamente.');
        redirect_to('users');
    }

    public function edit(Request $request): void
    {
        $targetUserId = $request->intQuery('id');
        $targetUser = $this->app->userRepository()->findById($targetUserId);

        if (!$targetUser) {
            Session::flash('error', 'El usuario que intentas modificar no existe.');
            redirect_to('users');
        }

        $this->renderEditForm(
            $targetUser,
            [
                'name' => (string) $targetUser['name'],
                'email' => (string) $targetUser['email'],
                'role' => (string) $targetUser['role'],
            ],
            true,
            false
        );
    }

    public function update(Request $request): void
    {
        if (!Csrf::validate((string) $request->input('_token'))) {
            Session::flash('error', 'La sesión del formulario expiró. Intenta de nuevo.');
            redirect_to('users');
        }

        $targetUserId = (int) $request->input('user_id', 0);
        $targetUser = $this->app->userRepository()->findById($targetUserId);

        if (!$targetUser) {
            Session::flash('error', 'El usuario que intentas modificar no existe.');
            redirect_to('users');
        }

        $form = $this->sanitizeUserForm($request, true, (string) $targetUser['role']);
        $password = (string) $request->input('password', '');

        $error = $this->validateUserForm($form, $password, $targetUser, true);

        if ($error !== null) {
            $this->renderEditForm($targetUser, $form, true, false, $error);
            return;
        }

        try {
            $this->persistUserUpdate($targetUser, $form, $password);
            Session::flash('success', 'Usuario actualizado correctamente.');
        } catch (RuntimeException $exception) {
            Session::flash('error', $exception->getMessage());
        } catch (\Throwable) {
            Session::flash('error', 'No fue posible actualizar el usuario.');
        }

        redirect_to('users');
    }

    public function profile(Request $request): void
    {
        $currentUser = $this->app->auth()->user();
        $targetUser = $this->app->userRepository()->findById((int) $currentUser['id']) ?? $currentUser;

        $this->renderEditForm(
            $targetUser,
            [
                'name' => (string) $targetUser['name'],
                'email' => (string) $targetUser['email'],
                'role' => (string) $targetUser['role'],
            ],
            $this->app->auth()->isAdmin(),
            true
        );
    }

    public function updateProfile(Request $request): void
    {
        if (!Csrf::validate((string) $request->input('_token'))) {
            Session::flash('error', 'La sesión del formulario expiró. Intenta de nuevo.');
            redirect_to('profile');
        }

        $currentUser = $this->app->auth()->user();
        $targetUser = $this->app->userRepository()->findById((int) $currentUser['id']);

        if (!$targetUser) {
            $this->app->auth()->logout();
            Session::flash('error', 'No fue posible cargar tu perfil. Inicia sesión nuevamente.');
            redirect_to('login');
        }

        $canManageRole = $this->app->auth()->isAdmin();
        $form = $this->sanitizeUserForm($request, $canManageRole, (string) $targetUser['role']);
        $password = (string) $request->input('password', '');

        $error = $this->validateUserForm($form, $password, $targetUser, $canManageRole);

        if ($error !== null) {
            $this->renderEditForm($targetUser, $form, $canManageRole, true, $error);
            return;
        }

        try {
            $this->persistUserUpdate($targetUser, $form, $password);
            Session::flash('success', 'Perfil actualizado correctamente.');
        } catch (RuntimeException $exception) {
            $this->renderEditForm($targetUser, $form, $canManageRole, true, $exception->getMessage());
            return;
        } catch (\Throwable) {
            $this->renderEditForm($targetUser, $form, $canManageRole, true, 'No fue posible actualizar tu perfil.');
            return;
        }

        redirect_to('profile');
    }

    public function updateRole(Request $request): void
    {
        if (!Csrf::validate((string) $request->input('_token'))) {
            Session::flash('error', 'La sesión del formulario expiró. Intenta de nuevo.');
            redirect_to('users');
        }

        $targetUserId = (int) $request->input('user_id', 0);
        $newRole = sanitize_enum_value($request->input('role', ''));
        $targetUser = $this->app->userRepository()->findById($targetUserId);
        $currentUser = $this->app->auth()->user();

        if (!$targetUser) {
            Session::flash('error', 'El usuario que intentas modificar no existe.');
            redirect_to('users');
        }

        if ((int) $targetUser['id'] === (int) $currentUser['id']) {
            Session::flash('error', 'Para modificar tu propia cuenta usa la sección "Mi perfil".');
            redirect_to('profile');
        }

        if (!in_array($newRole, ['admin', 'user'], true)) {
            Session::flash('error', 'El rol seleccionado no es válido.');
            redirect_to('users');
        }

        try {
            if (($targetUser['role'] ?? '') === 'admin' && $newRole !== 'admin' && $this->app->userRepository()->countAdmins() <= 1) {
                throw new RuntimeException('Debe existir al menos un usuario con rol de administrador.');
            }

            $this->app->userRepository()->updateRole($targetUserId, $newRole);
            Session::flash('success', 'Rol actualizado correctamente.');
        } catch (RuntimeException $exception) {
            Session::flash('error', $exception->getMessage());
        } catch (\Throwable) {
            Session::flash('error', 'No fue posible actualizar el rol del usuario.');
        }

        redirect_to('users');
    }

    private function renderCreateForm(?string $formError = null, array $form = []): void
    {
        $this->render('users.create', [
            'formError' => $formError,
            'form' => array_merge([
                'name' => '',
                'email' => '',
                'role' => 'user',
            ], $form),
        ]);
    }

    private function renderEditForm(array $targetUser, array $form, bool $canManageRole, bool $isProfile, ?string $formError = null): void
    {
        $this->render('users.edit', [
            'formError' => $formError,
            'form' => array_merge([
                'name' => (string) $targetUser['name'],
                'email' => (string) $targetUser['email'],
                'role' => (string) $targetUser['role'],
            ], $form),
            'targetUser' => $targetUser,
            'canManageRole' => $canManageRole,
            'isProfile' => $isProfile,
        ]);
    }

    private function sanitizeUserForm(Request $request, bool $canManageRole, string $fallbackRole): array
    {
        return [
            'name' => sanitize_single_line_text($request->input('name', ''), 100),
            'email' => sanitize_email_input($request->input('email', '')),
            'role' => $canManageRole
                ? sanitize_enum_value($request->input('role', $fallbackRole))
                : $fallbackRole,
        ];
    }

    private function validateUserForm(array $form, string $password, ?array $targetUser, bool $canManageRole): ?string
    {
        if ($form['name'] === '') {
            return 'El nombre es obligatorio.';
        }

        if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            return 'Debes ingresar un correo válido.';
        }

        if ($targetUser === null) {
            if ($this->app->userRepository()->existsByEmail($form['email'])) {
                return 'Ya existe un usuario con ese correo.';
            }
        } elseif ($this->app->userRepository()->existsByEmailExcept($form['email'], (int) $targetUser['id'])) {
            return 'Ya existe un usuario con ese correo.';
        }

        if ($password !== '' && strlen($password) < 8) {
            return 'La contraseña debe tener al menos 8 caracteres.';
        }

        if ($targetUser === null && $password === '') {
            return 'La contraseña es obligatoria al crear un usuario.';
        }

        if ($canManageRole && !in_array($form['role'], ['admin', 'user'], true)) {
            return 'El rol seleccionado no es válido.';
        }

        if ($targetUser !== null
            && ($targetUser['role'] ?? '') === 'admin'
            && $form['role'] !== 'admin'
            && $this->app->userRepository()->countAdmins() <= 1
        ) {
            return 'Debe existir al menos un usuario con rol de administrador.';
        }

        return null;
    }

    private function persistUserUpdate(array $targetUser, array $form, string $password): void
    {
        $payload = [
            'name' => $form['name'],
            'email' => $form['email'],
            'role' => $form['role'],
        ];

        if ($password !== '') {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            if ($passwordHash === false) {
                throw new RuntimeException('No fue posible proteger la nueva contraseña.');
            }

            $payload['password_hash'] = $passwordHash;
        }

        $this->app->userRepository()->update((int) $targetUser['id'], $payload);

        $currentUser = $this->app->auth()->user();
        if ((int) ($currentUser['id'] ?? 0) === (int) $targetUser['id']) {
            $this->app->auth()->refreshUser((int) $targetUser['id']);
        }
    }
}
