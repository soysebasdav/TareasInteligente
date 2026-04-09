<section class="page-header">
    <div>
        <h1><?= $mode === 'create' ? 'Nueva tarea' : 'Editar tarea' ?></h1>
        <p class="text-muted">
            <?= $mode === 'create' ? 'Registra una nueva tarea en el sistema.' : 'Actualiza la información de la tarea.' ?>
        </p>
    </div>
    <a href="<?= route_url('tasks') ?>" class="btn btn-secondary">Volver</a>
</section>

<section class="panel panel-form">
    <?php if (!empty($formError)): ?>
        <div class="alert alert-danger"><?= e($formError) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= $mode === 'create' ? route_url('tasks/store') : route_url('tasks/update') ?>" class="stack">
        <?= csrf_input() ?>
        <?php if ($mode === 'edit'): ?>
            <input type="hidden" name="task_id" value="<?= (int) $task['id'] ?>">
        <?php endif; ?>

        <label class="field">
            <span>Título</span>
            <input type="text" name="title" value="<?= e($task['title']) ?>" maxlength="150" required>
        </label>

        <label class="field">
            <span>Descripción</span>
            <textarea name="description" rows="5" placeholder="Describe la tarea..."><?= e($task['description']) ?></textarea>
        </label>

        <div class="form-grid">
            <label class="field">
                <span>Estado</span>
                <select name="status">
                    <option value="pending" <?= $task['status'] === 'pending' ? 'selected' : '' ?>>Pendiente</option>
                    <option value="in_progress" <?= $task['status'] === 'in_progress' ? 'selected' : '' ?>>En progreso</option>
                    <option value="completed" <?= $task['status'] === 'completed' ? 'selected' : '' ?>>Completada</option>
                </select>
            </label>

            <label class="field">
                <span>Fecha límite</span>
                <input type="date" name="due_date" value="<?= e((string) $task['due_date']) ?>">
            </label>

            <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                <label class="field">
                    <span>Responsable</span>
                    <select name="user_id" required>
                        <?php foreach ($assignableUsers as $assignableUser): ?>
                            <option value="<?= (int) $assignableUser['id'] ?>" <?= (int) $task['user_id'] === (int) $assignableUser['id'] ? 'selected' : '' ?>>
                                <?= e($assignableUser['name']) ?> (<?= e($assignableUser['email']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            <?php endif; ?>
        </div>

        <div class="actions-row">
            <button class="btn btn-primary" type="submit"><?= $mode === 'create' ? 'Guardar tarea' : 'Actualizar tarea' ?></button>
            <a href="<?= route_url('tasks') ?>" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</section>
