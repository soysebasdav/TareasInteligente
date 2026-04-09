<div class="login-wrapper">
    <div class="login-card">
        <div class="login-brand">TaskFlow Pro</div>
        <h1>Iniciar sesión</h1>
        <p class="text-muted">Accede al sistema de gestión de tareas.</p>

        <?php if (!empty($flashSuccess)): ?>
            <div class="alert alert-success"><?= e($flashSuccess) ?></div>
        <?php endif; ?>
        <?php if (!empty($flashWarning)): ?>
            <div class="alert alert-warning"><?= e($flashWarning) ?></div>
        <?php endif; ?>
        <?php if (!empty($flashError)): ?>
            <div class="alert alert-danger"><?= e($flashError) ?></div>
        <?php endif; ?>
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= route_url('login') ?>" class="stack">
            <?= csrf_input() ?>
            <label class="field">
                <span>Correo electrónico</span>
                <input type="email" name="email" value="<?= e($email ?? '') ?>" placeholder="admin@test.com" maxlength="150" required>
            </label>

            <label class="field">
                <span>Contraseña</span>
                <input type="password" name="password" placeholder="********" required>
            </label>

            <button class="btn btn-primary" type="submit">Entrar</button>
        </form>

        <div class="demo-box">
            <strong>Credenciales demo</strong>
            <div>Admin: admin@test.com / Admin123*</div>
            <div>Usuario: user@test.com / User123*</div>
            <div class="demo-note">El login consulta la tabla <code>users</code> en MySQL y valida el <code>password_hash</code> con <code>password_verify()</code>.</div>
        </div>
    </div>
</div>
