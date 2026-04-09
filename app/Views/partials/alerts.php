<?php if (!empty($flashSuccess)): ?>
    <div class="alert alert-success" data-auto-hide="5000"><?= e($flashSuccess) ?></div>
<?php endif; ?>
<?php if (!empty($flashError)): ?>
    <div class="alert alert-danger"><?= e($flashError) ?></div>
<?php endif; ?>
<?php if (!empty($flashWarning)): ?>
    <div class="alert alert-warning"><?= e($flashWarning) ?></div>
<?php endif; ?>
