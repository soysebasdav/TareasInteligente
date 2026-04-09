<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Policies\TaskPolicy;
use RuntimeException;

final class TaskController extends Controller
{
    public function index(Request $request): void
    {
        $user = $this->app->auth()->user();

        $this->render('tasks.index', [
            'tasks' => $this->app->taskRepository()->allVisibleForUser($user),
        ]);
    }

    public function create(Request $request): void
    {
        $user = $this->app->auth()->user();

        $this->render('tasks.form', [
            'mode' => 'create',
            'formError' => null,
            'task' => [
                'id' => null,
                'title' => '',
                'description' => '',
                'status' => 'pending',
                'due_date' => '',
                'user_id' => $user['id'],
            ],
            'assignableUsers' => $this->app->auth()->isAdmin() ? $this->app->userRepository()->allAssignable() : [],
        ]);
    }

    public function store(Request $request): void
    {
        if (!Csrf::validate((string) $request->input('_token'))) {
            \App\Core\Session::flash('error', 'La sesión del formulario expiró. Intenta de nuevo.');
            redirect_to('tasks/create');
        }

        $user = $this->app->auth()->user();
        $data = $this->app->taskService()->normalize($request->all(), $user, $this->app->auth()->isAdmin());
        $errors = $this->app->taskService()->validate($data);

        if ($errors !== []) {
            $this->render('tasks.form', [
                'mode' => 'create',
                'formError' => $errors[0],
                'task' => array_merge(['id' => null], $data),
                'assignableUsers' => $this->app->auth()->isAdmin() ? $this->app->userRepository()->allAssignable() : [],
            ]);
            return;
        }

        try {
            $this->app->taskService()->create($data, $user);
            \App\Core\Session::flash('success', 'Tarea creada correctamente.');
            redirect_to('tasks');
        } catch (RuntimeException $exception) {
            $this->render('tasks.form', [
                'mode' => 'create',
                'formError' => $exception->getMessage(),
                'task' => array_merge(['id' => null], $data),
                'assignableUsers' => $this->app->auth()->isAdmin() ? $this->app->userRepository()->allAssignable() : [],
            ]);
        }
    }

    public function show(Request $request): void
    {
        $taskId = $request->intQuery('id');
        $task = $this->app->taskRepository()->findByIdWithOwner($taskId);
        $user = $this->app->auth()->user();

        if (!$task || !TaskPolicy::canView($task, $user)) {
            \App\Core\Session::flash('error', 'La tarea solicitada no existe o no tienes permiso para verla.');
            redirect_to('tasks');
        }

        $this->render('tasks.show', [
            'task' => $task,
        ]);
    }

    public function edit(Request $request): void
    {
        $taskId = $request->intQuery('id');
        $task = $this->app->taskRepository()->findByIdWithOwner($taskId);
        $user = $this->app->auth()->user();

        if (!$task || !TaskPolicy::canManage($task, $user)) {
            \App\Core\Session::flash('error', 'La tarea solicitada no existe o no tienes permiso para editarla.');
            redirect_to('tasks');
        }

        $this->render('tasks.form', [
            'mode' => 'edit',
            'formError' => null,
            'task' => [
                'id' => (int) $task['id'],
                'title' => $task['title'],
                'description' => $task['description'] ?? '',
                'status' => $task['status'],
                'due_date' => $task['due_date'] ?? '',
                'user_id' => (int) $task['user_id'],
            ],
            'assignableUsers' => $this->app->auth()->isAdmin() ? $this->app->userRepository()->allAssignable() : [],
        ]);
    }

    public function update(Request $request): void
    {
        if (!Csrf::validate((string) $request->input('_token'))) {
            \App\Core\Session::flash('error', 'La sesión del formulario expiró. Intenta de nuevo.');
            redirect_to('tasks');
        }

        $taskId = (int) $request->input('task_id', 0);
        $user = $this->app->auth()->user();
        $data = $this->app->taskService()->normalize($request->all(), $user, $this->app->auth()->isAdmin());
        $errors = $this->app->taskService()->validate($data);

        if ($errors !== []) {
            $this->render('tasks.form', [
                'mode' => 'edit',
                'formError' => $errors[0],
                'task' => array_merge(['id' => $taskId], $data),
                'assignableUsers' => $this->app->auth()->isAdmin() ? $this->app->userRepository()->allAssignable() : [],
            ]);
            return;
        }

        try {
            $this->app->taskService()->update($taskId, $data, $user);
            \App\Core\Session::flash('success', 'Tarea actualizada correctamente.');
        } catch (RuntimeException $exception) {
            \App\Core\Session::flash('error', $exception->getMessage());
        }

        redirect_to('tasks');
    }

    public function destroy(Request $request): void
    {
        if (!Csrf::validate((string) $request->input('_token'))) {
            \App\Core\Session::flash('error', 'La sesión del formulario expiró. Intenta de nuevo.');
            redirect_to('tasks');
        }

        $taskId = (int) $request->input('task_id', 0);

        try {
            $this->app->taskService()->delete($taskId, $this->app->auth()->user());
            \App\Core\Session::flash('success', 'Tarea eliminada correctamente.');
        } catch (RuntimeException $exception) {
            \App\Core\Session::flash('error', $exception->getMessage());
        }

        redirect_to('tasks');
    }
}
