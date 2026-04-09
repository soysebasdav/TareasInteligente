<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($appName ?? 'TaskFlow Pro') ?></title>
    <link rel="stylesheet" href="<?= asset_url('css/app.css') ?>">
</head>
<body
    data-session-timeout-minutes="<?= (int) ($inactivityTimeoutMinutes ?? 0) ?>"
    data-session-logout-url="<?= route_url('logout') ?>"
    data-session-ping-url="<?= route_url('session/ping') ?>"
    data-csrf-token="<?= e(\App\Core\Csrf::token()) ?>"
>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-badge">TF</div>
            <div>
                <div class="brand-title"><?= e($appName ?? 'TaskFlow Pro') ?></div>
                <div class="brand-subtitle">Gestión de tareas</div>
            </div>
        </div>

        <div class="user-card">
            <div class="user-avatar"><?= e(initials((string) ($currentUser['name'] ?? 'Usuario'))) ?></div>
            <div>
                <strong><?= e($currentUser['name'] ?? '') ?></strong>
                <div class="text-muted"><?= e($currentUser['email'] ?? '') ?></div>
                <span class="role-chip"><?= (($currentUser['role'] ?? '') === 'admin') ? 'Administrador' : 'Usuario' ?></span>
            </div>
        </div>

        <nav class="nav">
            <a class="nav-item <?= in_array($currentRoute, ['', 'dashboard'], true) ? 'active' : '' ?>" href="<?= route_url('dashboard') ?>">Dashboard</a>
            <a class="nav-item <?= str_starts_with($currentRoute, 'tasks') ? 'active' : '' ?>" href="<?= route_url('tasks') ?>">Tareas</a>
            <a class="nav-item <?= $currentRoute === 'agenda' ? 'active' : '' ?>" href="<?= route_url('agenda') ?>">Agenda</a>
            <a class="nav-item <?= $currentRoute === 'notifications' ? 'active' : '' ?>" href="<?= route_url('notifications') ?>">
                Notificaciones
                <?php if (($unreadNotifications ?? 0) > 0): ?>
                    <span class="nav-counter"><?= (int) $unreadNotifications ?></span>
                <?php endif; ?>
            </a>
            <a class="nav-item <?= $currentRoute === 'profile' ? 'active' : '' ?>" href="<?= route_url('profile') ?>">Mi perfil</a>
            <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                <a class="nav-item <?= str_starts_with($currentRoute, 'users') ? 'active' : '' ?>" href="<?= route_url('users') ?>">Usuarios</a>
                <a class="nav-item <?= $currentRoute === 'settings' ? 'active' : '' ?>" href="<?= route_url('settings') ?>">Configuración</a>
            <?php endif; ?>
        </nav>

        <form method="POST" action="<?= route_url('logout') ?>" class="logout-form">
            <?= csrf_input() ?>
            <button class="logout-link" type="submit">Cerrar sesión</button>
        </form>
    </aside>

    <main class="main-content">
        <?php require dirname(__DIR__) . '/partials/alerts.php'; ?>
        <?= $content ?>
    </main>
</div>
<script src="<?= asset_url('js/app.js') ?>"></script>
</body>
</html>
