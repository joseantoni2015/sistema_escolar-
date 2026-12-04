<?php
// Simulación de datos de estudiantes (puedes conectarlo a tu PDO más adelante)
$estudiantes = [
    ["id" => 1, "matricula" => "EST-2026-001", "nombre" => "Ana Sofía Martínez", "grado" => "1° Ciclo", "edad" => 12, "estado" => "Activo"],
    ["id" => 2, "matricula" => "EST-2026-002", "nombre" => "Carlos Daniel Gómez", "grado" => "2° Ciclo", "edad" => 14, "estado" => "Activo"],
    ["id" => 3, "matricula" => "EST-2026-003", "nombre" => "Esteban Valenzuela", "grado" => "3° Ciclo", "edad" => 16, "estado" => "En Proceso"]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudiantes — Colegio Adventista Esperanza</title>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=Lato:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../../public/css/app.css">
    <link rel="stylesheet" href="../../../public/css/estudiantes.css">
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div>
            <div class="sidebar-brand">
                <div class="brand-icon">
                    <span class="material-symbols-outlined">school</span>
                </div>
                <h2>Sistema Escolar</h2>
                <p>Aprender, Crecer y Brillar</p>
            </div>

            <nav class="nav-menu">
                <a href="/" class="nav-link">
                    <span class="nav-left">
                        <span class="material-symbols-outlined">home</span>
                        Dashboard
                    </span>
                </a>
                <a href="../../../public/php/estudiantes.php" class="nav-link active">
                    <span class="nav-left">
                        <span class="material-symbols-outlined">groups</span>
                        Estudiantes
                    </span>
                    <span class="badge">03</span>
                </a>
                <a href="#docentes" class="nav-link">
                    <span class="nav-left">
                        <span class="material-symbols-outlined">person_apron</span>
                        Docentes
                    </span>
                    <span class="badge">04</span>
                </a>
                <a href="#grados" class="nav-link">
                    <span class="nav-left">
                        <span class="material-symbols-outlined">menu_book</span>
                        Grados y Secciones
                    </span>
                    <span class="badge">05</span>
                </a>
                <a href="#matricula" class="nav-link">
                    <span class="nav-left">
                        <span class="material-symbols-outlined">edit_document</span>
                        Matrícula
                    </span>
                    <span class="badge">06</span>
                </a>
                <a href="#asistencia" class="nav-link">
                    <span class="nav-left">
                        <span class="material-symbols-outlined">fact_check</span>
                        Asistencia
                    </span>
                    <span class="badge">07</span>
                </a>
                <a href="#calificaciones" class="nav-link">
                    <span class="nav-left">
                        <span class="material-symbols-outlined">assignment</span>
                        Calificaciones
                    </span>
                    <span class="badge">08</span>
                </a>
            </nav>
        </div>

        <div class="sidebar-footer">
            <a href="#configuracion" class="nav-link">
                <span class="nav-left">
                    <span class="material-symbols-outlined">settings</span>
                    Configuración
                </span>
            </a>
            <?php if (isset($_SESSION['user'])): ?>
                <form method="post" action="/logout" class="logout-form">
                    <input type="hidden" name="_token" value="<?= e($_SESSION['_token'] ?? '') ?>">
                    <button type="submit" class="nav-link logout-button" style="width:100%; background:none; border:none; cursor:pointer; text-align:left;">
                        <span class="nav-left">
                            <span class="material-symbols-outlined">logout</span>
                            Cerrar Sesión
                        </span>
                    </button>
                </form>
            <?php else: ?>
                <a href="/login" class="nav-link">
                    <span class="nav-left">
                        <span class="material-symbols-outlined">login</span>
                        Iniciar Sesión
                    </span>
                </a>
            <?php endif; ?>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-btn" onclick="toggleSidebar()" aria-label="Menú">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div class="monogram">A</div>
                <div class="school-title">
                    <h1>Colegio Adventista Esperanza</h1>
                    <span>Disciplina • Valores • Excelencia</span>
                </div>
            </div>

            <div class="topbar-right">
                <button class="notif-btn" aria-label="Notificaciones">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="notif-badge">2</span>
                </button>

                <div class="user-profile">
                    <div class="avatar">JG</div>
                    <div class="user-info">
                        <p><?= htmlspecialchars($nombreUsuario) ?></p>
                        <span>Administrador</span>
                    </div>
                </div>
            </div>
        </header>

        <main class="content">
            <!-- Sección Principal: Listado de Estudiantes -->
            <div class="content-card">
                <div class="card-header-actions">
                    <div class="search-box">
                        <span class="material-symbols-outlined" style="color: var(--text-muted, #5A6270);">search</span>
                        <input type="text" placeholder="Buscar estudiante por nombre o matrícula...">
                    </div>
                    <a href="#nuevo-estudiante" class="btn-primary">
                        <span class="material-symbols-outlined">person_add</span>
                        Nuevo Estudiante
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Matrícula</th>
                                <th>Nombre Completo</th>
                                <th>Grado</th>
                                <th>Edad</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($estudiantes as $est): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($est['matricula']) ?></strong></td>
                                <td><?= htmlspecialchars($est['nombre']) ?></td>
                                <td><?= htmlspecialchars($est['grado']) ?></td>
                                <td><?= htmlspecialchars($est['edad']) ?> años</td>
                                <td>
                                    <?php if ($est['estado'] === 'Activo'): ?>
                                        <span class="badge-status activo">Activo</span>
                                    <?php else: ?>
                                        <span class="badge-status proceso">En Proceso</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="actions-cell">
                                        <button class="btn-icon-action" title="Ver detalles">
                                            <span class="material-symbols-outlined" style="font-size: 18px;">visibility</span>
                                        </button>
                                        <button class="btn-icon-action" title="Editar">
                                            <span class="material-symbols-outlined" style="font-size: 18px;">edit</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
        }
    </script>
</body>
</html>