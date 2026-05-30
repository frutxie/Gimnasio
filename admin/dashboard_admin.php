<?php
include("../security.php");
include("../conexion.php");

require_admin("../login.html");

$totalUsuarios = (int) ($conn->query("SELECT COUNT(*) AS total FROM usuarios")->fetch_assoc()["total"] ?? 0);
$totalClientes = (int) ($conn->query("SELECT COUNT(*) AS total FROM usuarios WHERE rol = 'cliente'")->fetch_assoc()["total"] ?? 0);
$totalAdmins = (int) ($conn->query("SELECT COUNT(*) AS total FROM usuarios WHERE rol = 'admin'")->fetch_assoc()["total"] ?? 0);
$membresiasActivas = (int) ($conn->query("SELECT COUNT(*) AS total FROM membresias WHERE estado = 'activa'")->fetch_assoc()["total"] ?? 0);

$historicoClientes = [];
$historicoQuery = $conn->query("
    SELECT DATE_FORMAT(fecha_creacion, '%Y-%m') AS periodo, COUNT(*) AS total
    FROM usuarios
    WHERE rol = 'cliente'
      AND fecha_creacion >= DATE_SUB(CURDATE(), INTERVAL 5 MONTH)
    GROUP BY DATE_FORMAT(fecha_creacion, '%Y-%m')
    ORDER BY periodo ASC
");

while ($row = $historicoQuery->fetch_assoc()) {
    $historicoClientes[$row["periodo"]] = (int) $row["total"];
}

$meses = [
    1 => "Ene",
    2 => "Feb",
    3 => "Mar",
    4 => "Abr",
    5 => "May",
    6 => "Jun",
    7 => "Jul",
    8 => "Ago",
    9 => "Sep",
    10 => "Oct",
    11 => "Nov",
    12 => "Dic",
];

$graficaClientes = [];
$maxHistorico = 0;

for ($i = 5; $i >= 0; $i--) {
    $fecha = new DateTime("first day of -" . $i . " month");
    $periodo = $fecha->format("Y-m");
    $total = $historicoClientes[$periodo] ?? 0;
    $graficaClientes[] = [
        "label" => $meses[(int) $fecha->format("n")] . " " . $fecha->format("y"),
        "total" => $total,
    ];
    $maxHistorico = max($maxHistorico, $total);
}

$maxHistorico = max($maxHistorico, 1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/login_style.css">
    <style>
    .admin-chart {
        display: flex !important;
        align-items: flex-end !important;
        gap: 12px;
        height: 160px;
        margin-top: 24px;
        padding: 0 8px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .admin-chart-item {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        flex: 1;
        height: 100%;
        gap: 4px;
    }

    .admin-chart-bar-wrap {
        flex: 1;
        width: 100%;
        display: flex !important;
        align-items: flex-end !important;
    }

    .admin-chart-bar {
        width: 100% !important;
        background: #4dc2d8 !important;
        border-radius: 6px 6px 0 0;
        min-height: 4px;
    }

    .admin-chart-value {
        font-size: 12px;
        font-weight: 700;
        color: #ffffff;
    }

    .admin-chart-label {
        font-size: 11px;
        color: #94a3b8;
        white-space: nowrap;
    }
</style>
</head>

<body class="login-body app-body admin-theme" style="background: url('../imagenes/FONDO_BODY.png') no-repeat center center fixed; background-size: cover;">

    <header>
        <div class="logo-grupo">
            <a href="../index.html">
                <img src="../imagenes/LOGO_CLANDESTINO.png" alt="Logo Clandestino Gym" class="logo">
            </a>
            <h1>CLANDESTINO GYM</h1>
        </div>

        <nav>
            <a href="dashboard_admin.php">Administración</a>
            <a href="usuarios.php">Usuarios</a>
            <a href="membresias.php">Membresias</a>
            <a href="../logout.php" class="btn">Salir</a>
        </nav>
    </header>

    <main class="app-main">
        <section style="text-align: center;">
            <span class="app-kicker">Panel Administrativo</span>
            <h2 class="app-title">Gestión central del gimnasio</h2>
                <br></br>
        </section>


        <section class="app-section">
            <div class="app-grid-3"> 
                <article class="app-card" style="text-align: center;">

                    <h3>Personal y clientes</h3>
                    <p>Registra administradores y crea clientes.</p>
                    <div class="app-actions">
                        <a href="usuarios.php" class="app-link" style="display: inline-block; margin: 0 auto;">Abrir usuarios</a>
                    </div>
                </article>

                <article class="app-card" style="text-align: center;">

                    <h3>Control de pagos y vigencias</h3>
                    <p>Consulta renovaciones, fechas y estados.</p>
                    <div class="app-actions" style="text-align: center;">
                        <a href="membresias.php" class="app-link" style="display: inline-block; margin: 0 auto;">Abrir membresías</a>
                    </div>
                </article>

                
            </div>
        </section>


        <section class="app-section">
            <div class="app-grid">
                <article class="app-stat" style="text-align: center;">
                    <span class="app-label">Usuarios totales</span>
                    <span class="app-value"><?php echo $totalUsuarios; ?></span>
                    <p class="app-muted">Todos los registros activos en la plataforma.</p>
                </article>
                <article class="app-stat" style="text-align: center;"> 
                    <span class="app-label">Clientes</span>
                    <span class="app-value"><?php echo $totalClientes; ?></span>
                    <p class="app-muted">Usuarios con acceso al gimnasio.</p>
                </article>
                <article class="app-stat" style="text-align: center;">
                    <span class="app-label">Administradores</span>
                    <span class="app-value"><?php echo $totalAdmins; ?></span>
                    <p class="app-muted">Personal con permisos de gestión.</p>
                </article>
                <article class="app-stat" style="text-align: center;">
                    <span class="app-label">Membresías activas</span>
                    <span class="app-value"><?php echo $membresiasActivas; ?></span>
                    <p class="app-muted">Suscripciones activas registradas.</p>
                </article>
            </div>
        </section>

        <section class="app-section">
            <article class="app-panel">
                <div class="app-actions" style="justify-content: space-between; align-items: flex-end; margin-top: 0;">
                    <div>
                        <span class="app-pill">Historico</span>
                        <h2 style="margin-bottom: 8px;">Altas de clientes por mes</h2>
                        <p class="app-muted">Vista de los ultimos 6 meses basada en la fecha de creacion de usuarios cliente.</p>
                    </div>
                </div>

                <div class="admin-chart">
                    <?php foreach ($graficaClientes as $punto): ?>
                        <?php $altura = max(12, (int) round(($punto["total"] / $maxHistorico) * 100)); ?>
                        <div class="admin-chart-item">
                            <span class="admin-chart-value"><?php echo $punto["total"]; ?></span>
                            <div class="admin-chart-bar-wrap">
                                <div class="admin-chart-bar" style="height: <?php echo $altura; ?>%;"></div>
                            </div>
                            <span class="admin-chart-label"><?php echo htmlspecialchars($punto["label"]); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </article>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 Clandestino Gym - Todos los derechos reservados.</p>
    </footer>
</body>
</html>
