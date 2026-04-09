<?php
$effectiveStatus = effective_task_status($task);
$isOverdue = $effectiveStatus === 'overdue';
?>

<section class="page-header">
    <div>
        <h1><?= e($task['title']) ?></h1>
        <p class="text-muted">Detalle completo de la tarea seleccionada.</p>
    </div>
    <div class="actions-row">
        <a href="<?= route_url('tasks/edit', ['id' => (int) $task['id']]) ?>" class="btn btn-primary">Editar</a>
        <a href="<?= route_url('tasks') ?>" class="btn btn-secondary">Volver</a>
    </div>
</section>

<section class="detail-grid">
    <article class="panel <?= $isOverdue ? 'panel-overdue' : '' ?>">
        <h2>Información general</h2>
        <dl class="detail-list">
            <div><dt>Responsable</dt><dd><?= e($task['owner_name']) ?> — <?= e($task['owner_email']) ?></dd></div>
            <div><dt>Estado</dt><dd><span class="badge <?= e(status_badge_class($effectiveStatus)) ?>"><?= e(status_label($effectiveStatus)) ?></span></dd></div>
            <div><dt>Fecha límite</dt><dd class="<?= $isOverdue ? 'due-date-overdue' : '' ?>"><?= e(format_date($task['due_date'])) ?></dd></div>
            <div><dt>Creada</dt><dd><?= e(format_datetime($task['created_at'])) ?></dd></div>
            <div><dt>Actualizada</dt><dd><?= e(format_datetime($task['updated_at'])) ?></dd></div>
        </dl>
    </article>

    <article class="panel">
        <h2>Descripción</h2>
        <p class="detail-description"><?= nl2br(e($task['description'] ?: 'Sin descripción registrada.')) ?></p>
    </article>
</section>
