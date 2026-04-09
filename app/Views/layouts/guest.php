<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($appName ?? 'TaskFlow Pro') ?></title>
    <link rel="stylesheet" href="<?= asset_url('css/app.css') ?>">
</head>
<body class="guest-body">
    <?= $content ?>
    <script src="<?= asset_url('js/app.js') ?>"></script>
</body>
</html>
