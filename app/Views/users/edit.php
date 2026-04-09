<section class="page-header">
    <div>
        <h1><?= $isProfile ? 'Mi perfil' : 'Editar usuario' ?></h1>
        <p class="text-muted">
            <?= $isProfile
                ? 'Actualiza tu información personal. Si eres administrador, también puedes ajustar tu rol.'
                : 'Como administrador puedes editar la información, contraseña y rol del usuario seleccionado.' ?>
        </p>
    </div>
    <a href="<?= $isProfile ? route_url('dashboard') : route_url('users') ?>" class="btn btn-secondary">Volver</a>
</section>

<section class="panel panel-form">
    <?php if (!empty($formError)): ?>
        <div class="alert alert-danger"><?= e($formError) ?></div>
    <?php endif; ?>

    <div class="hint-box">
        <strong><?= $isProfile ? 'Edición de perfil' : 'Edición administrativa' ?></strong>
        <p class="text-muted">
            <?= $isProfile
                ? 'Puedes cambiar nombre, correo y dejar la contraseña vacía si no quieres modificarla.'
                : 'El cambio de contraseña es opcional. Déjala vacía para conservar la actual.' ?>
        </p>
    </div>

    <form method="POST" action="<?= $isProfile ? route_url('profile/update') : route_url('users/update') ?>" class="stack">
        <?= csrf_input() ?>
        <?php if (!$isProfile): ?>
            <input type="hidden" name="user_id" value="<?= (int) $targetUser['id'] ?>">
        <?php endif; ?>

        <label class="field">
            <span>Nombre</span>
            <input type="text" name="name" value="<?= e($form['name']) ?>" maxlength="100" required>
        </label>

        <label class="field">
            <span>Correo</span>
            <input type="email" name="email" value="<?= e($form['email']) ?>" maxlength="150" required>
        </label>

        <label class="field">
            <span>Nueva contraseña</span>
            <input type="password" name="password" minlength="8" placeholder="Déjala vacía para conservar la actual">
            <small class="field-help">Si diligencias este campo, se reemplaza la contraseña anterior.</small>
        </label>

        <?php if ($canManageRole): ?>
            <label class="field">
                <span>Rol</span>
                <select name="role">
                    <option value="user" <?= $form['role'] === 'user' ? 'selected' : '' ?>>Usuario</option>
                    <option value="admin" <?= $form['role'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
                </select>
            </label>
        <?php endif; ?>

        <div class="actions-row">
            <button class="btn btn-primary" type="submit"><?= $isProfile ? 'Guardar perfil' : 'Guardar cambios' ?></button>
            <a href="<?= $isProfile ? route_url('dashboard') : route_url('users') ?>" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</section>
