<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class View
{
    public static function render(string $name, array $data = []): void
    {
        $viewFile = dirname(__DIR__) . '/Views/' . $name . '.php';
        $layoutFile = dirname(__DIR__) . '/Views/layouts/main.php';

        if (!is_file($viewFile) || !is_file($layoutFile)) {
            throw new RuntimeException('No se encontró la vista solicitada.');
        }

        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = (string) ob_get_clean();

        if (!empty($standalone)) {
            echo $content;
            return;
        }

        require $layoutFile;
    }
}
