<?php
include("../security.php");
include("../conexion.php");

require_login("../login.html");

$id_usuario = $_SESSION["usuario_id"];

$sql = "SELECT * FROM rutinas WHERE id_usuario = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$rutina = $stmt->get_result()->fetch_assoc();

$ejercicios_guardados = [];

if ($rutina) {
    $sql2 = "SELECT * FROM rutina_ejercicios WHERE id_rutina = ? ORDER BY dia, id";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("i", $rutina["id_rutina"]);
    $stmt2->execute();
    $res2 = $stmt2->get_result();

    while ($row = $res2->fetch_assoc()) {
        $ejercicios_guardados[$row["dia"]][] = $row;
    }
}

$tiene_rutina = !empty($rutina) && !empty($ejercicios_guardados);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rutina | Clandestino Gym</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/login_style.css">
</head>
<body class="login-body app-body">
    <header>
        <div class="logo-grupo">
            <a href="../index.html">
                <img src="../imagenes/LOGO_CLANDESTINO.png" alt="Logo Clandestino Gym" class="logo">
            </a>
            <h1>CLANDESTINO GYM</h1>
        </div>

        <nav>
            <a href="../dashboard.php">Resumen</a>
            <a href="../nutricion/nutricion_view.php">Nutrición</a>
            <a href="../logout.php" class="btn">Salir</a>
        </nav>
    </header>

    <main class="app-main">
        <?php if ($tiene_rutina): ?>
            <?php
            $badge_colors = [
                "Push" => "#f97316",
                "Pull" => "#3b82f6",
                "Pierna" => "#a855f7",
                "Full Body" => "#22c55e",
                "Upper" => "#f59e0b",
                "Lower" => "#ec4899",
            ];
            ?>

            <section class="app-section app-hero">
                <span class="app-kicker">Rutina Guardada</span>
                <h2 class="app-title">Tu plan de entrenamiento est&aacute; listo</h2>
                <p class="app-subtitle">
                    Consulta el orden de tus d&iacute;as, mant&eacute;n tu enfoque y cambia la rutina cuando quieras construir una nueva.
                </p>
                <div class="app-actions">
                    <a href="reset_rutina.php" class="app-link app-link-danger" onclick="return confirm('¿Seguro que quieres eliminar tu rutina y crear una nueva?')">Cambiar rutina</a>
                    <a href="../dashboard.php" class="app-link">Volver al dashboard</a>
                </div>
            </section>

            <section class="app-section">
                <div class="app-info-strip">
                    <div class="app-stat">
                        <span class="app-label">Objetivo</span>
                        <span class="app-value"><?php echo htmlspecialchars(ucfirst($rutina["objetivo"])); ?></span>
                    </div>
                    <div class="app-stat">
                        <span class="app-label">Nivel</span>
                        <span class="app-value"><?php echo htmlspecialchars(ucfirst($rutina["nivel"])); ?></span>
                    </div>
                    <div class="app-stat">
                        <span class="app-label">D&iacute;as por semana</span>
                        <span class="app-value"><?php echo (int) $rutina["dias"]; ?></span>
                    </div>
                    <div class="app-stat">
                        <span class="app-label">Guardada el</span>
                        <span class="app-value"><?php echo date("d/m/Y", strtotime($rutina["fecha_creacion"])); ?></span>
                    </div>
                </div>
            </section>

            <section class="app-section">
                <div class="app-stack">
                    <?php foreach ($ejercicios_guardados as $dia => $ejercicios): ?>
                        <?php
                        $tipo = $ejercicios[0]["tipo_dia"];
                        $color = $badge_colors[$tipo] ?? "#22c55e";
                        ?>
                        <article class="app-list-card">
                            <div class="app-actions" style="justify-content: space-between; margin-top: 0;">
                                <div>
                                    <span class="app-label">D&iacute;a <?php echo (int) $dia; ?></span>
                                    <h3 style="margin-bottom: 0;"><?php echo htmlspecialchars($tipo); ?></h3>
                                </div>
                                <span class="app-pill" style="border-color: <?php echo $color; ?>66; background: <?php echo $color; ?>22; color: <?php echo $color; ?>;">
                                    <?php echo htmlspecialchars(ucfirst($rutina["nivel"])); ?>
                                </span>
                            </div>

                            <div class="app-list" style="margin-top: 18px;">
                                <?php foreach ($ejercicios as $ej): ?>
                                    <div class="app-list-item">
                                        <strong><?php echo htmlspecialchars($ej["nombre"]); ?></strong>
                                        <span><?php echo htmlspecialchars($ej["intensidad"]); ?></span>
                                        <span class="app-pill"><?php echo htmlspecialchars($ej["series"]); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php else: ?>
            <section class="app-section app-hero">
                <span class="app-kicker">Generador de Rutinas</span>
                <h2 class="app-title">Crea una rutina a tu medida</h2>
                <p class="app-subtitle">
                    Elige tu nivel, objetivo y frecuencia semanal para construir un plan de entrenamiento pr&aacute;ctico y guardarlo en tu perfil.
                </p>
            </section>

            <section class="app-section">
                <div class="app-grid-2">
                    <div class="app-panel">
                        <h2>Configura tu rutina</h2>
                        <div class="app-form">
                            <div class="app-field">
                                <label for="nivel">Nivel</label>
                                <select id="nivel">
                                    <option value="">Selecciona tu nivel</option>
                                    <option value="principiante">Principiante</option>
                                    <option value="intermedio">Intermedio</option>
                                    <option value="avanzado">Avanzado</option>
                                </select>
                            </div>

                            <div class="app-field">
                                <label for="objetivo">Objetivo</label>
                                <select id="objetivo">
                                    <option value="">Selecciona tu objetivo</option>
                                    <option value="definir">Definir / Bajar grasa</option>
                                    <option value="mantener">Mantener</option>
                                    <option value="volumen">Volumen / Ganar m&uacute;sculo</option>
                                </select>
                            </div>

                            <div class="app-field">
                                <label for="dias">D&iacute;as por semana</label>
                                <select id="dias">
                                    <option value="">Cu&aacute;ntos d&iacute;as entrenas</option>
                                    <option value="3">3 d&iacute;as</option>
                                    <option value="4">4 d&iacute;as</option>
                                    <option value="5">5 d&iacute;as</option>
                                    <option value="6">6 d&iacute;as</option>
                                </select>
                            </div>

                            <div class="app-button-row">
                                <button class="btn" type="button" onclick="generarRutina()">Generar rutina</button>
                            </div>
                        </div>
                    </div>

                    <div class="app-stack">
                        <div id="empty-state" class="app-empty">
                            <h3 style="margin-top: 0;">Aún no has generado una rutina</h3>
                            <p>Completa el formulario y construye tu plan personalizado para empezar a organizar tus entrenamientos.</p>
                        </div>

                        <div id="rutinaResultado" class="app-stack"></div>

                        <div class="app-panel" id="save-section" style="display: none;">
                            <h2>Guardar rutina</h2>
                            <p>Si te gusta este plan, guárdalo en tu perfil para consultarlo siempre que vuelvas al dashboard.</p>
                            <form action="rutina.php" method="POST">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                                <input type="hidden" name="objetivo" id="h-objetivo">
                                <input type="hidden" name="nivel" id="h-nivel">
                                <input type="hidden" name="dias" id="h-dias">
                                <input type="hidden" name="ejercicios" id="h-ejercicios">
                                <button type="submit" class="btn">Guardar en mi perfil</button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>

            <script>
                const EJERCICIOS = {
                    Push: ["Press banca", "Press inclinado", "Fondos", "Elevaciones laterales", "Extension de triceps"],
                    Pull: ["Dominadas", "Remo con barra", "Face pull", "Curl biceps", "Curl martillo"],
                    Pierna: ["Sentadilla", "Prensa", "Peso muerto", "Curl femoral", "Pantorrillas"],
                    "Full Body": ["Sentadilla", "Press banca", "Dominadas", "Peso muerto", "Abdominales"],
                    Upper: ["Press banca", "Dominadas", "Remo", "Curl biceps", "Triceps"],
                    Lower: ["Sentadilla", "Prensa", "Peso muerto", "Femoral", "Pantorrilla"]
                };

                const SPLITS = {
                    3: ["Full Body", "Full Body", "Full Body"],
                    4: ["Push", "Pull", "Pierna", "Full Body"],
                    5: ["Push", "Pull", "Pierna", "Upper", "Lower"],
                    6: ["Push", "Pull", "Pierna", "Push", "Pull", "Pierna"]
                };

                const BADGE_COLORS = {
                    Push: "#f97316",
                    Pull: "#3b82f6",
                    Pierna: "#a855f7",
                    "Full Body": "#22c55e",
                    Upper: "#f59e0b",
                    Lower: "#ec4899"
                };

                function generarRutina() {
                    const nivel = document.getElementById("nivel").value;
                    const objetivo = document.getElementById("objetivo").value;
                    const dias = parseInt(document.getElementById("dias").value, 10);

                    if (!nivel || !objetivo || !dias) {
                        alert("Completa todos los campos.");
                        return;
                    }

                    const sets = nivel === "principiante" ? "3x10" : nivel === "intermedio" ? "4x10" : "5x8";
                    const intensidad = objetivo === "definir" ? "descanso corto" : objetivo === "volumen" ? "peso alto" : "moderado";
                    const split = SPLITS[dias];
                    const container = document.getElementById("rutinaResultado");

                    container.innerHTML = "";
                    document.getElementById("empty-state").style.display = "none";

                    split.forEach((tipo, i) => {
                        const color = BADGE_COLORS[tipo] || "#22c55e";
                        const ejercicios = EJERCICIOS[tipo] || [];
                        const list = ejercicios.map((ej) => `
                            <div class="app-list-item">
                                <strong>${ej}</strong>
                                <span>${intensidad}</span>
                                <span class="app-pill">${sets}</span>
                            </div>
                        `).join("");

                        const card = document.createElement("article");
                        card.className = "app-list-card";
                        card.innerHTML = `
                            <div class="app-actions" style="justify-content: space-between; margin-top: 0;">
                                <div>
                                    <span class="app-label">Dia ${i + 1}</span>
                                    <h3 style="margin-bottom: 0;">${tipo}</h3>
                                </div>
                                <span class="app-pill" style="border-color: ${color}66; background: ${color}22; color: ${color};">${nivel}</span>
                            </div>
                            <div class="app-list" style="margin-top: 18px;">${list}</div>
                        `;
                        container.appendChild(card);
                    });

                    const ejerciciosData = [];
                    split.forEach((tipo, i) => {
                        (EJERCICIOS[tipo] || []).forEach((nombre) => {
                            ejerciciosData.push({ dia: i + 1, tipo_dia: tipo, nombre, series: sets, intensidad });
                        });
                    });

                    document.getElementById("h-objetivo").value = objetivo;
                    document.getElementById("h-nivel").value = nivel;
                    document.getElementById("h-dias").value = dias;
                    document.getElementById("h-ejercicios").value = JSON.stringify(ejerciciosData);
                    document.getElementById("save-section").style.display = "block";
                }
            </script>
        <?php endif; ?>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 Clandestino Gym - Todos los derechos reservados.</p>
    </footer>
</body>
</html>
