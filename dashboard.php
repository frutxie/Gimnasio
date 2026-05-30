<?php
include("security.php");
include("conexion.php");

require_login("login.html");

$id_usuario = $_SESSION["usuario_id"];
$perfil = null;
$rutina = null;
$nutricion = null;

$stmtRutina = $conn->prepare("SELECT * FROM rutinas WHERE id_usuario = ? LIMIT 1");
$stmtRutina->bind_param("i", $id_usuario);
$stmtRutina->execute();
$rutina = $stmtRutina->get_result()->fetch_assoc();

$stmtNutricion = $conn->prepare("SELECT * FROM planes_nutricionales WHERE id_usuario = ? LIMIT 1");
$stmtNutricion->bind_param("i", $id_usuario);
$stmtNutricion->execute();
$nutricion = $stmtNutricion->get_result()->fetch_assoc();

if ($nutricion) {
    $perfil = [
        "peso" => $nutricion["peso"] ?? null,
        "estatura" => $nutricion["estatura"] ?? null,
        "edad" => $nutricion["edad"] ?? null,
    ];
}

function textoObjetivoNutricion($objetivo)
{
    $mapa = [
        "perder_peso" => "Definir / Bajar grasa",
        "mantener" => "Mantener peso",
        "aumentar_musculo" => "Volumen / Ganar musculo",
        "definir" => "Definir / Bajar grasa",
        "volumen" => "Volumen / Ganar musculo",
    ];

    return $mapa[$objetivo] ?? ucfirst((string) $objetivo);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Clandestino Gym</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/login_style.css">
</head>
<body class="login-body app-body">
    <header>
        <div class="logo-grupo">
            <a href="#">
                <img src="imagenes/LOGO_CLANDESTINO.png" alt="Logo Clandestino Gym" class="logo">
            </a>
            <h1>CLANDESTINO GYM</h1>
        </div>

        <nav>
            <a href="rutina/rutina_view.php">Rutina</a>
            <a href="nutricion/nutricion_view.php">Nutrici&oacute;n</a>
            <a href="logout.php" class="btn">Salir</a>
        </nav>
    </header>

    <?php if (isset($_GET["ok"])): ?>
        <div class="app-toast">
            <?php
            $msgs = [
                "rutina" => "Rutina guardada correctamente.",
                "nutricion" => "Plan nutricional guardado."
            ];
            echo htmlspecialchars($msgs[$_GET["ok"]] ?? "Guardado correctamente.");
            ?>
        </div>
    <?php endif; ?>

    <main class="app-main">
        <section class="app-section app-hero">
            <span class="app-kicker">Panel Principal</span>
            <h2 class="app-title">Tu progreso empieza aqu&iacute;</h2>
            <p class="app-subtitle">
                Revisa tu resumen, entra a tu rutina personalizada, consulta tu plan nutricional.
            </p>

            <div class="app-actions">
                <a href="rutina/rutina_view.php" class="btn">Ver rutina</a>
                <a href="nutricion/nutricion_view.php" class="app-link">Ver nutrición</a>
            </div>
        </section>

        <section class="app-section">
            <div class="app-info-strip">
                <div class="app-stat">
                    <span class="app-label">Estado de rutina</span>
                    <span class="app-value"><?php echo $rutina ? "Activa" : "Pendiente"; ?></span>
                </div>
                <div class="app-stat">
                    <span class="app-label">Estado de nutrici&oacute;n</span>
                    <span class="app-value"><?php echo $nutricion ? "Activa" : "Pendiente"; ?></span>
                </div>
                <div class="app-stat">
                    <span class="app-label">D&iacute;as de entrenamiento</span>
                    <span class="app-value"><?php echo $rutina ? (int) $rutina["dias"] : 0; ?></span>
                </div>
            </div>
        </section>

        <section class="app-section">
            <div class="app-grid-3">
                                <article class="app-card">
                    <span class="app-pill">Perfil</span>
                    <h3>Datos actuales</h3>
                    <?php if ($perfil && $perfil["peso"] !== null && $perfil["estatura"] !== null && $perfil["edad"] !== null): ?>
                        <p>Edad: <strong><?php echo (int) $perfil["edad"]; ?> años</strong></p>
                        <p>Peso: <strong><?php echo htmlspecialchars((string) $perfil["peso"]); ?> kg</strong></p>
                        <p>Estatura: <strong><?php echo htmlspecialchars((string) $perfil["estatura"]); ?> cm</strong></p>
                    <?php else: ?>
                        <p class="app-muted">A&uacute;n no hay datos de perfil disponibles para mostrar.</p>
                    <?php endif; ?>
                </article>

                <article class="app-card">
                    <span class="app-pill">Rutina</span>
                    <h3>Resumen de entrenamiento</h3>
                    <?php if ($rutina): ?>
                        <p>Objetivo: <strong><?php echo htmlspecialchars(ucfirst($rutina["objetivo"])); ?></strong></p>
                        <p>Nivel: <strong><?php echo htmlspecialchars(ucfirst($rutina["nivel"])); ?></strong></p>
                        <p>D&iacute;as por semana: <strong><?php echo (int) $rutina["dias"]; ?></strong></p>
                    <?php else: ?>
                        <p class="app-muted">Todav&iacute;a no has guardado una rutina.</p>
                    <?php endif; ?>
                    <div class="app-actions">
                        <a href="rutina/rutina_view.php" class="app-link">Abrir rutina</a>
                    </div>
                </article>

                <article class="app-card">
                    <span class="app-pill">Nutrici&oacute;n</span>
                    <h3>Resumen nutricional</h3>
                    <?php if ($nutricion): ?>
                        <p>Objetivo: <strong><?php echo htmlspecialchars(textoObjetivoNutricion($nutricion["objetivo"])); ?></strong></p>
                        <p>Calor&iacute;as: <strong><?php echo (int) $nutricion["calorias"]; ?> kcal</strong></p>
                        <p>Prote&iacute;nas: <strong><?php echo (int) $nutricion["proteinas"]; ?> g</strong></p>
                        <p>Carbohidratos: <strong><?php echo (int) $nutricion["carbohidratos"]; ?> g</strong></p>
                        <p>Grasas: <strong><?php echo (int) $nutricion["grasas"]; ?> g</strong></p>
                    <?php else: ?>
                        <p class="app-muted">Todav&iacute;a no has guardado un plan nutricional.</p>
                    <?php endif; ?>
                    <div class="app-actions">
                        <a href="nutricion/nutricion_view.php" class="app-link">Abrir nutrici&oacute;n</a>
                    </div>
                </article>
            </div>
        </section>

        <section class="app-section">
            <article class="app-banner">
                <span class="app-pill">Templo Sonoro</span>
                <h2>Entrena con ritmo</h2>
                <p class="app-subtitle">
                    Reproduce la playlist del gimnasio mientras entrenas y mant&eacute;n la energ&iacute;a alta durante toda tu sesi&oacute;n.
                </p>
                <div class="map-frame" style="margin-top: 20px;">
                    <iframe
                        src="https://open.spotify.com/embed/playlist/0EbQnTcF1lVdlsNJtorKcL?utm_source=generator"
                        loading="lazy"
                        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                        title="Playlist Clandestino Gym"
                        style="height: 352px;"></iframe>
                </div>
            </article>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 Clandestino Gym - Todos los derechos reservados.</p>
    </footer>
</body>
</html>
