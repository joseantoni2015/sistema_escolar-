<?php

use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\StudentsController;

$router->get('/', [HomeController::class, 'index']);
$router->get('/estudiantes', [StudentsController::class, 'index']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);
