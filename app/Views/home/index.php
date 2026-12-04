<?php
$nombreUsuario = $_SESSION['user']['name'] ?? 'José García';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Colegio Adventista Esperanza</title>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=Lato:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../../public/css/app.css">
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
                <a href="#dashboard" class="nav-link active">
                    <span class="nav-left">
                        <span class="material-symbols-outlined">home</span>
                        Dashboard
                    </span>
                </a>
                <a href="escolar/Views/students/estudiante.php" class="nav-link">
                    <span class="nav-left">
                        <span class="material-symbols-outlined">groups</span>
                        Estudiantes
                    </span>
                    <span class="badge">03</span>
                </a>
                <a href="escolar/Views/students/docentes.php" class="nav-link">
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
                    <button type="submit" class="nav-link logout-button">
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
            <!-- Hero Banner -->
            <section class="hero-banner">
                <h2>Bienvenido, <?= htmlspecialchars($nombreUsuario) ?></h2>
                <p>Gestiona tu centro educativo de forma fácil y segura.</p>
            </section>

            <!-- KPI Cards -->
            <section class="kpi-grid">
                <article class="kpi-card">
                    <div class="kpi-info">
                        <span>Estudiantes</span>
                        <strong>125</strong>
                    </div>
                    <div class="kpi-icon">
                        <span class="material-symbols-outlined">groups</span>
                    </div>
                </article>

                <article class="kpi-card gold">
                    <div class="kpi-info">
                        <span>Docentes</span>
                        <strong>12</strong>
                    </div>
                    <div class="kpi-icon">
                        <span class="material-symbols-outlined">co_present</span>
                    </div>
                </article>

                <article class="kpi-card">
                    <div class="kpi-info">
                        <span>Grados</span>
                        <strong>8</strong>
                    </div>
                    <div class="kpi-icon">
                        <span class="material-symbols-outlined">school</span>
                    </div>
                </article>

                <article class="kpi-card green">
                    <div class="kpi-info">
                        <span>Asistencia</span>
                        <strong>95%</strong>
                    </div>
                    <div class="kpi-icon">
                        <span class="material-symbols-outlined">event_available</span>
                    </div>
                </article>
            </section>

            <!-- Resumen Académico y Accesos Rápidos -->
            <section class="middle-grid">
                <!-- Resumen Académico -->
                <article class="panel-card">
                    <div class="panel-header">
                        <h3>Resumen Académico</h3>
                        <span>Año Lectivo 2026</span>
                    </div>
                    <div class="panel-body">
                        <div class="chart-legend">
                            <div class="legend-item">
                                <span class="dot" style="background: var(--primary);"></span>
                                Aprobados
                            </div>
                            <div class="legend-item">
                                <span class="dot" style="background: var(--secondary);"></span>
                                En Proceso
                            </div>
                        </div>

                        <div class="chart-container">
                            <div class="y-axis">
                                <span>100</span>
                                <span>75</span>
                                <span>50</span>
                                <span>25</span>
                                <span>0</span>
                            </div>
                            <div class="bars-area">
                                <div class="bar-group">
                                    <div class="bar primary" style="height: 88%;" title="Aprobados: 88%"></div>
                                    <div class="bar gold" style="height: 64%;" title="En Proceso: 64%"></div>
                                </div>
                                <div class="bar-group">
                                    <div class="bar primary" style="height: 82%;" title="Aprobados: 82%"></div>
                                    <div class="bar gold" style="height: 58%;" title="En Proceso: 58%"></div>
                                </div>
                                <div class="bar-group">
                                    <div class="bar primary" style="height: 76%;" title="Aprobados: 76%"></div>
                                    <div class="bar gold" style="height: 58%;" title="En Proceso: 58%"></div>
                                </div>
                                <div class="bar-group">
                                    <div class="bar primary" style="height: 83%;" title="Aprobados: 83%"></div>
                                    <div class="bar gold" style="height: 57%;" title="En Proceso: 57%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="x-axis">
                            <span>1° Ciclo</span>
                            <span>2° Ciclo</span>
                            <span>3° Ciclo</span>
                            <span>4° Ciclo</span>
                        </div>
                    </div>
                </article>

                <!-- Accesos Rápidos -->
                <article class="panel-card">
                    <div class="panel-header">
                        <h3>Accesos Rápidos</h3>
                        <span>Operaciones Frecuentes</span>
                    </div>
                    <div class="panel-body">
                        <div class="quick-actions">
                            <a href="#nueva-matricula" class="action-btn">
                                <div class="action-icon">
                                    <span class="material-symbols-outlined">person_add</span>
                                </div>
                                <div class="action-text">
                                    <strong>Nueva Matrícula</strong>
                                    <span>Inscribir estudiante</span>
                                </div>
                            </a>

                            <a href="#registrar-asistencia" class="action-btn gold">
                                <div class="action-icon">
                                    <span class="material-symbols-outlined">fact_check</span>
                                </div>
                                <div class="action-text">
                                    <strong>Pasar Lista</strong>
                                    <span>Asistencia del día</span>
                                </div>
                            </a>

                            <a href="#cargar-notas" class="action-btn gold">
                                <div class="action-icon">
                                    <span class="material-symbols-outlined">grade</span>
                                </div>
                                <div class="action-text">
                                    <strong>Calificaciones</strong>
                                    <span>Registrar evaluaciones</span>
                                </div>
                            </a>

                            <a href="#generar-boletines" class="action-btn">
                                <div class="action-icon">
                                    <span class="material-symbols-outlined">print</span>
                                </div>
                                <div class="action-text">
                                    <strong>Boletines</strong>
                                    <span>Reportes académicos</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </article>
            </section>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
        }
    </script>
</body>
</html>