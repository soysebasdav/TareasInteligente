<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $template, array $data = [], string $layout = 'app'): void
    {
        $viewsPath = dirname(__DIR__) . '/Views/';
        $templateFile = $viewsPath . str_replace('.', '/', $template) . '.php';
        $layoutFile = $viewsPath . 'layouts/' . $layout . '.php';

        if (!is_file($templateFile)) {
            throw new \RuntimeException("View not found: {$template}");
        }

        if (!is_file($layoutFile)) {
            throw new \RuntimeException("Layout not found: {$layout}");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $templateFile;
        $content = ob_get_clean();

        require $layoutFile;
    }
}
