<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;

final class StudentsController extends Controller
{
    public function index(): void
    {
        $this->view('students/estudiante', [
            'title' => 'Estudiantes',
            'appName' => env('APP_NAME', 'MiSistema'),
            'nombreUsuario' => $_SESSION['user']['name'] ?? 'José García',
            'standalone' => true,
        ]);
    }
}
