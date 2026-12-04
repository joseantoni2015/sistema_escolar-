<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function view(string $name, array $data = []): void
    {
        View::render($name, $data);
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . rtrim((string) env('APP_URL', ''), '/') . $path);
        exit;
    }
}
