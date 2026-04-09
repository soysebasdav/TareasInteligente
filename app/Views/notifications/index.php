<section class="page-header">
    <div>
        <h1>Notificaciones</h1>
        <p class="text-muted">Aquí ves los últimos cambios relevantes en tus tareas.</p>
    </div>
</section>

<section class="panel">
    <?php if ($notifications === []): ?>
        <p class="empty-state">No tienes notificaciones todavía.</p>
    <?php else: ?>
        <div class="notification-list">
            <?php foreach ($notifications as $notification): ?>
                <article class="notification-card <?= (int) $notification['is_read'] === 0 ? 'unread' : '' ?>">
                    <div class="notification-title-row">
                        <h3><?= e($notification['title']) ?></h3>
                        <span class="text-muted"><?= e(format_datetime($notification['created_at'])) ?></span>
                    </div>
                    <p><?= e($notification['message']) ?></p>
                    <?php if (!empty($notification['actor_name'])): ?>
                        <div class="text-muted">Actor: <?= e($notification['actor_name']) ?></div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
