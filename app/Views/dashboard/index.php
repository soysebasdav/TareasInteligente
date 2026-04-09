<section class="page-header">
    <div>
        <h1>Dashboard</h1>
        <p class="text-muted"><?= e($scopeLabel) ?> con resumen ejecutivo y accesos rápidos.</p>
    </div>
    <a href="<?= route_url('tasks/create') ?>" class="btn btn-primary">Nueva tarea</a>
</section>

<section class="stats-grid">
    <article class="stat-card">
        <span>Total</span>
        <strong><?= (int) $totalTasks ?></strong>
    </article>
    <article class="stat-card">
        <span>Pendientes</span>
        <strong><?= (int) $pendingTasks ?></strong>
    </article>
    <article class="stat-card">
        <span>En progreso</span>
        <strong><?= (int) $inProgressTasks ?></strong>
    </article>
    <article class="stat-card">
        <span>Completadas</span>
        <strong><?= (int) $completedTasks ?></strong>
    </article>
</section>

<section class="panel">
    <div class="panel-header">
        <h2>Actividad reciente</h2>
        <a href="<?= route_url('tasks') ?>" class="text-link">Ver todo</a>
    </div>

    <?php if ($recentTasks === []): ?>
        <p class="empty-state">Aún no hay tareas registradas.</p>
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
                </tr>
                </thead>
                <tbody>
                <?php foreach ($recentTasks as $task): ?>
                    <?php $effectiveStatus = effective_task_status($task); ?>
                    <tr class="<?= $effectiveStatus === 'overdue' ? 'task-row-overdue' : '' ?>">
                        <td><a class="text-link" href="<?= route_url('tasks/show', ['id' => (int) $task['id']]) ?>"><?= e($task['title']) ?></a></td>
                        <td><?= e($task['owner_name']) ?></td>
                        <td><span class="badge <?= e(status_badge_class($effectiveStatus)) ?>"><?= e(status_label($effectiveStatus)) ?></span></td>
                        <td class="<?= $effectiveStatus === 'overdue' ? 'due-date-overdue' : '' ?>"><?= e(format_date($task['due_date'])) ?></td>
                        <td><?= e(format_datetime($task['created_at'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
