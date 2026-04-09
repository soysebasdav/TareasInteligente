<section class="page-header">
    <div>
        <h1>Usuarios</h1>
        <p class="text-muted">Administra usuarios, actualiza roles y edita información o contraseñas cuando corresponda.</p>
    </div>
    <div class="actions-row">
        <a href="<?= route_url('profile') ?>" class="btn btn-secondary">Mi perfil</a>
        <a href="<?= route_url('users/create') ?>" class="btn btn-primary">Nuevo usuario</a>
    </div>
</section>

<section class="panel">
    <?php if ($users === []): ?>
        <p class="empty-state">No hay usuarios registrados.</p>
    <?php else: ?>
        <div class="table-wrapper">
            <table class="table">
                <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Creado</th>
                    <th class="actions-col">Acciones</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $userItem): ?>
                    <tr>
                        <td><?= e($userItem['name']) ?></td>
                        <td><?= e($userItem['email']) ?></td>
                        <td><span class="role-chip"><?= $userItem['role'] === 'admin' ? 'Administrador' : 'Usuario' ?></span></td>
                        <td><?= e(format_datetime($userItem['created_at'])) ?></td>
                        <td class="actions">
                            <a class="btn btn-secondary btn-sm" href="<?= route_url('users/edit', ['id' => (int) $userItem['id']]) ?>">
                                <?= (int) $userItem['id'] === (int) $currentUser['id'] ? 'Editar mi cuenta' : 'Editar' ?>
                            </a>

                            <?php if ((int) $userItem['id'] === (int) $currentUser['id']): ?>
                                <span class="text-muted">Tu rol también se puede gestionar desde la edición de perfil.</span>
                            <?php else: ?>
                                <form method="POST" action="<?= route_url('users/role') ?>" class="inline-form">
                                    <?= csrf_input() ?>
                                    <input type="hidden" name="user_id" value="<?= (int) $userItem['id'] ?>">
                                    <select name="role">
                                        <option value="user" <?= $userItem['role'] === 'user' ? 'selected' : '' ?>>Usuario</option>
                                        <option value="admin" <?= $userItem['role'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
                                    </select>
                                    <button class="btn btn-secondary btn-sm" type="submit">Guardar rol</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
