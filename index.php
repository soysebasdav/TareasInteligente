<?php

declare(strict_types=1);

if (!defined('APP_ASSET_BASE')) {
    $basePath = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'))), '/');

    if ($basePath === '.' || $basePath === '/') {
        $basePath = '';
    }

    define('APP_ASSET_BASE', $basePath . '/public');
}

require __DIR__ . '/public/index.php';
