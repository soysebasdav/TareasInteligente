<section class="page-header">
    <div>
        <h1>Nuevo usuario</h1>
        <p class="text-muted">Crea un usuario y define su rol inicial.</p>
    </div>
    <a href="<?= route_url('users') ?>" class="btn btn-secondary">Volver</a>
</section>

<section class="panel panel-form">
    <?php if (!empty($formError)): ?>
        <div class="alert alert-danger"><?= e($formError) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= route_url('users/store') ?>" class="stack">
        <?= csrf_input() ?>

        <label class="field">
            <span>Nombre</span>
            <input type="text" name="name" value="<?= e($form['name']) ?>" maxlength="100" required>
        </label>

        <label class="field">
            <span>Correo</span>
            <input type="email" name="email" value="<?= e($form['email']) ?>" maxlength="150" required>
        </label>

        <label class="field">
            <span>Contraseña</span>
            <input type="password" name="password" minlength="8" required>
            <small class="field-help">Mínimo 8 caracteres. La contraseña se guarda con hash seguro en base de datos.</small>
        </label>

        <label class="field">
            <span>Rol</span>
            <select name="role">
                <option value="user" <?= $form['role'] === 'user' ? 'selected' : '' ?>>Usuario</option>
                <option value="admin" <?= $form['role'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
            </select>
        </label>

        <div class="actions-row">
            <button class="btn btn-primary" type="submit">Crear usuario</button>
            <a href="<?= route_url('users') ?>" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</section>
