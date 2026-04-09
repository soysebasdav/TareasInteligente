<section class="page-header">
    <div>
        <h1>Configuración</h1>
        <p class="text-muted">Ajusta el cierre automático por inactividad.</p>
    </div>
</section>

<section class="panel panel-form">
    <?php if (!empty($formError)): ?>
        <div class="alert alert-danger"><?= e($formError) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= route_url('settings/update') ?>" class="stack">
        <?= csrf_input() ?>

        <label class="field">
            <span>Minutos de inactividad</span>
            <input type="number" name="inactivity_timeout_minutes" min="1" max="240" value="<?= (int) $timeout ?>" required>
        </label>

        <div class="actions-row">
            <button class="btn btn-primary" type="submit">Guardar configuración</button>
        </div>
    </form>
</section>
