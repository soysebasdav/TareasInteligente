<section class="page-header">
    <div>
        <h1>Tareas</h1>
        <p class="text-muted">Administra y consulta las tareas visibles según tu rol.</p>
    </div>
    <a href="<?= route_url('tasks/create') ?>" class="btn btn-primary">Nueva tarea</a>
</section>

<section class="panel">
    <?php if ($tasks === []): ?>
        <p class="empty-state">No hay tareas para mostrar.</p>
    <?php else: ?>
        <div class="table-wrapper">
            <table class="table">
                <thead>
                <tr>
                    <th>Título</th>
                    <th>Responsable</th>
                    <th>Estado</th>
                    <th>Fecha límite</th>
                    <th>Creada</th>
                    <th class="actions-col">Acciones</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($tasks as $task): ?>
                    <?php
                    $effectiveStatus = effective_task_status($task);
                    $isOverdue = $effectiveStatus === 'overdue';
                    ?>
                    <tr class="<?= $isOverdue ? 'task-row-overdue' : '' ?>">
                        <td>
                            <strong><?= e($task['title']) ?></strong>
                            <?php if (!empty($task['description'])): ?>
                                <div class="text-muted"><?= e($task['description']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= e($task['owner_name']) ?></td>
                        <td><span class="badge <?= e(status_badge_class($effectiveStatus)) ?>"><?= e(status_label($effectiveStatus)) ?></span></td>
                        <td class="<?= $isOverdue ? 'due-date-overdue' : '' ?>"><?= e(format_date($task['due_date'])) ?></td>
                        <td><?= e(format_datetime($task['created_at'])) ?></td>
                        <td class="actions">
                            <a class="btn btn-secondary btn-sm" href="<?= route_url('tasks/show', ['id' => (int) $task['id']]) ?>">Ver</a>
                            <a class="btn btn-secondary btn-sm" href="<?= route_url('tasks/edit', ['id' => (int) $task['id']]) ?>">Editar</a>
                            <form method="POST" action="<?= route_url('tasks/delete') ?>" onsubmit="return confirm('¿Seguro que deseas eliminar esta tarea?');">
                                <?= csrf_input() ?>
                                <input type="hidden" name="task_id" value="<?= (int) $task['id'] ?>">
                                <button class="btn btn-danger btn-sm" type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
