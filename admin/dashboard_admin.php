<?php
include("../security.php");
include("../conexion.php");

require_admin("../login.html");

$totalUsuarios = (int) ($conn->query("SELECT COUNT(*) AS total FROM usuarios")->fetch_assoc()["total"] ?? 0);
$totalClientes = (int) ($conn->query("SELECT COUNT(*) AS total FROM usuarios WHERE rol = 'cliente'")->fetch_assoc()["total"] ?? 0);
$totalAdmins = (int) ($conn->query("SELECT COUNT(*) AS total FROM usuarios WHERE rol = 'admin'")->fetch_assoc()["total"] ?? 0);
$membresiasActivas = (int) ($conn->query("SELECT COUNT(*) AS total FROM membresias WHERE estado = 'activo'")->fetch_assoc()["total"] ?? 0);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin | Clandestino Gym</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/login_style.css">
</head>

<body class="login-body app-body" style="background: url('../imagenes/FONDO_BODY.png') no-repeat center center fixed; background-size: cover;">

    <header>
        <div class="logo-grupo">
            <a href="../index.html">
                <img src="../imagenes/LOGO_CLANDESTINO.png" alt="Logo Clandestino Gym" class="logo">
            </a>
            <h1>CLANDESTINO GYM</h1>
        </div>

        <nav>
            <a href="dashboard_admin.php">Admin</a>
            <a href="usuarios.php">Usuarios</a>
            <a href="membresias.php">Membresias</a>
            <a href="../logout.php" class="btn">Salir</a>
        </nav>
    </header>

    <main class="app-main">
        <section class="app-section app-hero">
            <span class="app-kicker">Panel Administrativo</span>
            <h2 class="app-title">Gestion central del gimnasio</h2>
            <p class="app-subtitle">
                Supervisa usuarios, membresias y operaciones clave desde una interfaz coherente con el resto del sistema.
            </p>
            <div class="app-actions">
                <a href="usuarios.php" class="btn">Gestionar usuarios</a>
                <a href="membresias.php" class="app-link">Ver membresias</a>
                <a href="../dashboard.php" class="app-link">Dashboard cliente</a>
            </div>
        </section>

        <section class="app-section">
            <div class="app-grid">
                <article class="app-stat">
                    <span class="app-label">Usuarios totales</span>
                    <span class="app-value"><?php echo $totalUsuarios; ?></span>
                    <p class="app-muted">Todos los registros activos en la plataforma.</p>
                </article>
                <article class="app-stat">
                    <span class="app-label">Clientes</span>
                    <span class="app-value"><?php echo $totalClientes; ?></span>
                    <p class="app-muted">Usuarios con acceso al gimnasio.</p>
                </article>
                <article class="app-stat">
                    <span class="app-label">Administradores</span>
                    <span class="app-value"><?php echo $totalAdmins; ?></span>
                    <p class="app-muted">Personal con permisos de gestion.</p>
                </article>
                <article class="app-stat">
                    <span class="app-label">Membresias activas</span>
                    <span class="app-value"><?php echo $membresiasActivas; ?></span>
                    <p class="app-muted">Suscripciones con estado activo registradas.</p>
                </article>
            </div>
        </section>

        <section class="app-section">
            <div class="app-grid-3">
                <article class="app-card">
                    <span class="app-pill">Usuarios</span>
                    <h3>Personal y clientes</h3>
                    <p>Registra administradores, crea clientes y organiza el acceso general del sistema desde una sola vista.</p>
                    <div class="app-actions">
                        <a href="usuarios.php" class="app-link">Abrir usuarios</a>
                    </div>
                </article>

                <article class="app-card">
                    <span class="app-pill">Membresias</span>
                    <h3>Control de pagos y vigencias</h3>
                    <p>Consulta renovaciones, fechas y estados para mantener seguimiento puntual de cada cliente.</p>
                    <div class="app-actions">
                        <a href="membresias.php" class="app-link">Abrir membresias</a>
                    </div>
                </article>

                
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 Clandestino Gym - Todos los derechos reservados.</p>
    </footer>
</body>
</html>
