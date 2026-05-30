<?php
include("../security.php");
include("../conexion.php");

require_login("../login.html");

$id_usuario = $_SESSION["usuario_id"];

$stmt = $conn->prepare("SELECT * FROM planes_nutricionales WHERE id_usuario = ? LIMIT 1");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$plan = $stmt->get_result()->fetch_assoc();
$tiene_plan = !empty($plan);

function textoObjetivo($objetivo) {
    $mapa = [
        "definir" => "Definir / Bajar grasa",
        "perder_peso" => "Definir / Bajar grasa",
        "mantener" => "Mantener peso",
        "volumen" => "Volumen / Ganar musculo",
        "aumentar_musculo" => "Volumen / Ganar musculo",
    ];

    return $mapa[$objetivo] ?? ucfirst((string) $objetivo);
}

function consejoObjetivo($objetivo) {
    if ($objetivo === "definir" || $objetivo === "perder_peso") {
        return "Manten deficit calorico, entrena fuerte y agrega cardio de forma constante.";
    }

    if ($objetivo === "volumen" || $objetivo === "aumentar_musculo") {
        return "Mantente en superavit limpio y prioriza proteina suficiente y progresion en tus cargas.";
    }

    return "Sostiene un equilibrio entre entrenamiento, descanso y alimentacion para conservar resultados.";
}

function calcularImc($peso, $estaturaCm) {
    $peso = (float) $peso;
    $estaturaCm = (float) $estaturaCm;

    if ($peso <= 0 || $estaturaCm <= 0) {
        return null;
    }

    $estaturaM = $estaturaCm / 100;

    if ($estaturaM <= 0) {
        return null;
    }

    return round($peso / ($estaturaM * $estaturaM), 1);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nutricion | Clandestino Gym</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/login_style.css">
</head>
<body class="login-body app-body">
    <header>
        <div class="logo-grupo">
            <a href="../dasboard.php">
                <img src="../imagenes/LOGO_CLANDESTINO.png" alt="Logo Clandestino Gym" class="logo">
            </a>
            <h1>CLANDESTINO GYM</h1>
        </div>

        <nav>
            <a href="../dashboard.php">Resumen</a>
            <a href="../rutina/rutina_view.php">Rutina</a>
            <a href="../logout.php" class="btn">Salir</a>
        </nav>
    </header>

    <main class="app-main">
        <?php if ($tiene_plan): ?>
            <section class="app-section app-hero">
                <span class="app-kicker">Nutrición Guardada</span>
                <h2 class="app-title">Tu plan nutricional ya est&aacute; activo</h2>
                <p class="app-subtitle">
                    Consulta tus macros actuales y actualiza tu plan cuando lo necesites.
                </p>
                <div class="app-actions">
                    <a href="reset_nutricion.php" class="app-link app-link-danger" onclick="return confirm('Seguro que quieres eliminar tu plan nutricional para crear uno nuevo?')">Cambiar plan</a>
                    <a href="../dashboard.php" class="app-link">Volver al dashboard</a>
                </div>
            </section>

            <?php if (isset($_GET["ok"]) && $_GET["ok"] === "guardado"): ?>
                <section class="app-section">
                    <div class="app-note-success">Plan nutricional guardado correctamente.</div>
                </section>
            <?php endif; ?>

            <?php if (isset($_GET["error"]) && $_GET["error"] === "db"): ?>
                <section class="app-section">
                    <div class="app-note-error">No se pudo guardar el plan nutricional. Intenta nuevamente.</div>
                </section>
            <?php endif; ?>

            <?php $imcPlan = calcularImc($plan["peso"] ?? 0, $plan["estatura"] ?? 0); ?>

            <section class="app-section">
                <div class="app-info-strip">
                    <div class="app-stat">
                        <span class="app-label">Objetivo</span>
                        <span class="app-value"><?php echo htmlspecialchars(textoObjetivo($plan["objetivo"])); ?></span>
                    </div>
                    <div class="app-stat">
                        <span class="app-label">Calorías</span>
                        <span class="app-value"><?php echo (int) $plan["calorias"]; ?> kcal</span>
                    </div>
                    <div class="app-stat">
                        <span class="app-label">Proteína</span>
                        <span class="app-value"><?php echo (int) $plan["proteinas"]; ?> g</span>
                    </div>
                    <div class="app-stat">
                        <span class="app-label">Carbohidratos</span>
                        <span class="app-value"><?php echo (int) $plan["carbohidratos"]; ?> g</span>
                    </div>
                    <div class="app-stat">
                        <span class="app-label">Grasas</span>
                        <span class="app-value"><?php echo (int) $plan["grasas"]; ?> g</span>
                    </div>
                    <?php if ($imcPlan !== null): ?>
                        <div class="app-stat">
                            <span class="app-label">IMC</span>
                            <span class="app-value"><?php echo htmlspecialchars((string) $imcPlan); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <section class="app-section">
                <div class="app-grid">
                    <article class="app-card">
                        <h3>Resumen del plan</h3>
                        <p>Calorías diarias: <strong><?php echo (int) $plan["calorias"]; ?> kcal</strong></p>
                        <p>Objetivo: <strong><?php echo htmlspecialchars(textoObjetivo($plan["objetivo"])); ?></strong></p>
                        <p>Proteína: <strong><?php echo (int) $plan["proteinas"]; ?> g</strong></p>
                        <p>Carbohidratos: <strong><?php echo (int) $plan["carbohidratos"]; ?> g</strong></p>
                        <p>Grasas: <strong><?php echo (int) $plan["grasas"]; ?> g</strong></p>
                        <?php if ($imcPlan !== null): ?>
                            <p>IMC: <strong><?php echo htmlspecialchars((string) $imcPlan); ?></strong></p>
                        <?php endif; ?>
                    </article>

                    <article class="app-card">
                        <h3>Consejo principal</h3>
                        <p><?php echo htmlspecialchars(consejoObjetivo($plan["objetivo"])); ?></p>
                    </article>
                </div>
            </section>
        <?php else: ?>
            <section class="app-section app-hero">
                <span class="app-kicker">Plan Nutricional</span>
                <h2 class="app-title">Calcula tus macros y organiza tus comidas</h2>
                <p class="app-subtitle">
                    Llena tus datos, estima tus requerimientos y genera una referencia de comidas para guardar en tu perfil.
                </p>
            </section>

            <?php if (isset($_GET["error"]) && $_GET["error"] === "datos_incompletos"): ?>
                <section class="app-section">
                    <div class="app-note-error">Completa todos los datos antes de guardar tu plan nutricional.</div>
                </section>
            <?php elseif (isset($_GET["error"]) && $_GET["error"] === "db"): ?>
                <section class="app-section">
                    <div class="app-note-error">Ocurrio un error al guardar en la base de datos. Intenta nuevamente.</div>
                </section>
            <?php endif; ?>

            <section class="app-section">
                <div class="app-grid-2">
                    <div class="app-panel">
                        <h2>Tus datos</h2>
                        <div class="app-form">
                            <div class="app-field">
                                <label for="peso">Peso (kg)</label>
                                <input type="number" id="peso" placeholder="Ej. 75" min="30" max="250" step="0.1" inputmode="decimal" oninput="limitarDigitos(this, 3)">
                            </div>
                            <div class="app-field">
                                <label for="altura">Altura (cm)</label>
                                <input type="number" id="altura" placeholder="Ej. 175" min="100" max="220" oninput="limitarDigitos(this, 3, 220)">
                            </div>
                            <div class="app-field">
                                <label for="edad">Edad</label>
                                <input type="number" id="edad" placeholder="Ej. 25" min="10" max="99" oninput="limitarDigitos(this, 2)">
                            </div>
                            <div class="app-field">
                                <label for="genero">Genero</label>
                                <select id="genero">
                                    <option value="">Selecciona</option>
                                    <option value="hombre">Hombre</option>
                                    <option value="mujer">Mujer</option>
                                </select>
                            </div>
                            <div class="app-field">
                                <label for="objetivo">Objetivo</label>
                                <select id="objetivo">
                                    <option value="">Selecciona</option>
                                    <option value="perder_peso">Definir / Bajar grasa</option>
                                    <option value="mantener">Mantener peso</option>
                                    <option value="aumentar_musculo">Volumen / Ganar musculo</option>
                                </select>
                            </div>

                            <div class="app-button-row">
                                <button class="btn" type="button" onclick="calcularPlan()">Calcular macros</button>
                                <button class="btn app-btn-accent" type="button" onclick="generarPlanIA()">Generar plan de comidas</button>

                            </div>
                        </div>
                    </div>

                    <div class="app-stack">
                        <div id="resultado" class="app-panel" style="display: none;">
                            <h2>Tus macros</h2>
                            <div class="app-grid" id="macro-grid"></div>
                            <div class="app-note-success" id="consejo-box" style="margin-top: 18px;"></div>
                        </div>

                        <div id="planIA" class="app-panel" style="display: none;">
                            <h2>Plan de comidas</h2>
                            <div class="app-grid" id="plan-macros-mini"></div>
                            <div class="app-stack" id="plan-comidas" style="margin-top: 18px;"></div>
                        </div>

                        <div class="app-panel" id="save-section" style="display: none;">
                            <h2>Guardar plan</h2>
                            <p>Guarda este plan en tu perfil para no volver a llenar los datos al regresar a nutricion.</p>
                            <form action="nutricion.php" method="POST" id="form-guardar">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                                <input type="hidden" name="calorias" id="h-calorias">
                                <input type="hidden" name="proteinas" id="h-proteinas">
                                <input type="hidden" name="carbohidratos" id="h-carbohidratos">
                                <input type="hidden" name="grasas" id="h-grasas">
                                <input type="hidden" name="objetivo" id="h-objetivo">
                                <input type="hidden" name="peso" id="h-peso">
                                <input type="hidden" name="estatura" id="h-estatura">
                                <input type="hidden" name="edad" id="h-edad">
                                <button type="submit" class="btn">Guardar en mi perfil</button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>

            <script>
                function limitarDigitos(input, maxDigitos, maxValor) {
                    if (!input) {
                        return;
                    }

                    var valor = String(input.value);
                    var partes = valor.split(".");
                    var enteros = partes[0].replace(/\D/g, "").slice(0, maxDigitos);

                    if (partes.length > 1 && input.step && input.step !== "1") {
                        var decimal = enteros + "." + partes[1];
                        var decimalNumero = parseFloat(decimal);

                        if (!isNaN(maxValor) && !isNaN(decimalNumero) && decimalNumero > maxValor) {
                            input.value = String(maxValor);
                            return;
                        }

                        input.value = decimal;
                        return;
                    }

                    if (!isNaN(maxValor) && enteros !== "") {
                        var numero = parseInt(enteros, 10);

                        if (!isNaN(numero) && numero > maxValor) {
                            input.value = String(maxValor);
                            return;
                        }
                    }

                    if (partes.length > 1 && input.step && input.step !== "1") {
                        return;
                    }

                    input.value = enteros;
                }

                function getDatos() {
                    return {
                        peso: parseFloat(document.getElementById("peso")?.value),
                        altura: parseFloat(document.getElementById("altura")?.value),
                        edad: parseFloat(document.getElementById("edad")?.value),
                        genero: document.getElementById("genero")?.value,
                        objetivo: document.getElementById("objetivo")?.value
                    };
                }
                function validarPeso(peso) {

                    if (isNaN(peso)) {
                        alert("Ingresa un peso valido");
                        return false;
                    }

                    if (peso <= 0 || peso > 250) {
                        alert("El peso debe estar entre 1 y 250 kg");
                        return false;
                    }

                    return true;
                }

                function calcularTMB(d) {
                    if (d.genero === "hombre") return 10 * d.peso + 6.25 * d.altura - 5 * d.edad + 5;
                    return 10 * d.peso + 6.25 * d.altura - 5 * d.edad - 161;
                }

                function calcularIMC(d) {
                    if (!d || !d.peso || !d.altura) {
                        return null;
                    }

                    const alturaM = d.altura / 100;

                    if (!alturaM) {
                        return null;
                    }

                    return (d.peso / (alturaM * alturaM)).toFixed(1);
                }

                function renderMacroCard(label, value, highlight = false) {
                    return `
                        <div class="app-card" style="${highlight ? 'border-color: rgba(240, 202, 52, 0.45);' : ''}">
                            <span class="app-label">${label}</span>
                            <span class="app-value">${value}</span>
                        </div>
                    `;
                }

                function calcular() {
                    const d = getDatos();
                    if (!validarPeso(d.peso) || !d.altura || !d.edad || !d.genero) {
                        alert("Completa todos los datos");
                        return;
                    }

                    const tmb = Math.round(calcularTMB(d));
                    document.getElementById("resultado").style.display = "block";
                    document.getElementById("macro-grid").innerHTML = renderMacroCard("TMB (Calorias base)", `${tmb} kcal`, true);
                    document.getElementById("consejo-box").textContent = "Esta es tu tasa metabolica basal: las calorías que tu cuerpo necesita en reposo.";
                }

                function calcularPlan() {
                    const d = getDatos();
                    if (!validarPeso(d.peso) || !d.altura || !d.edad || !d.genero || !d.objetivo) {
                        alert("Completa todos los datos");
                        return;
                    }

                    let calorias = calcularTMB(d) * 1.55;
                    if (d.objetivo === "perder_peso") calorias -= 400;
                    else if (d.objetivo === "aumentar_musculo") calorias += 400;

                    const proteina = Math.round(d.peso * 2);
                    const grasa = Math.round(d.peso * 1);
                    const carbs = Math.round((calorias - (proteina * 4 + grasa * 9)) / 4);
                    calorias = Math.round(calorias);
                    const imc = calcularIMC(d);

                    document.getElementById("resultado").style.display = "block";
                    document.getElementById("macro-grid").innerHTML = [
                        renderMacroCard("Calorias", `${calorias} kcal`, true),
                        renderMacroCard("Proteina", `${proteina} g`),
                        renderMacroCard("Carbohidratos", `${carbs} g`),
                        renderMacroCard("Grasas", `${grasa} g`),
                        renderMacroCard("IMC", imc ?? "N/D")
                    ].join("");

                    document.getElementById("consejo-box").textContent = generarConsejo(d.objetivo);
                    document.getElementById("h-calorias").value = calorias;
                    document.getElementById("h-proteinas").value = proteina;
                    document.getElementById("h-carbohidratos").value = carbs;
                    document.getElementById("h-grasas").value = grasa;
                    document.getElementById("h-objetivo").value = d.objetivo;
                    document.getElementById("h-peso").value = d.peso;
                    document.getElementById("h-estatura").value = d.altura;
                    document.getElementById("h-edad").value = d.edad;
                    document.getElementById("save-section").style.display = "block";
                }

                function generarPlanIA() {
                    const d = getDatos();
                    if (!validarPeso(d.peso) || !d.altura || !d.edad || !d.genero || !d.objetivo) {
                        alert("Completa todos los datos");
                        return;
                    }

                    let calorias = calcularTMB(d) * 1.55;
                    if (d.objetivo === "perder_peso") calorias -= 400;
                    else if (d.objetivo === "aumentar_musculo") calorias += 400;

                    const proteina = Math.round(d.peso * 2);
                    const grasa = Math.round(d.peso * 1);
                    const carbs = Math.round((calorias - (proteina * 4 + grasa * 9)) / 4);
                    calorias = Math.round(calorias);
                    const imc = calcularIMC(d);

                    document.getElementById("planIA").style.display = "block";
                    document.getElementById("plan-macros-mini").innerHTML = [
                        renderMacroCard("Kcal", calorias, true),
                        renderMacroCard("Proteina", `${proteina} g`),
                        renderMacroCard("Carbohidratos", `${carbs} g`),
                        renderMacroCard("Grasa", `${grasa} g`),
                        renderMacroCard("IMC", imc ?? "N/D")
                    ].join("");

                    document.getElementById("plan-comidas").innerHTML = generarComidas(d.objetivo);
                    document.getElementById("h-calorias").value = calorias;
                    document.getElementById("h-proteinas").value = proteina;
                    document.getElementById("h-carbohidratos").value = carbs;
                    document.getElementById("h-grasas").value = grasa;
                    document.getElementById("h-objetivo").value = d.objetivo;
                    document.getElementById("h-peso").value = d.peso;
                    document.getElementById("h-estatura").value = d.altura;
                    document.getElementById("h-edad").value = d.edad;
                    document.getElementById("save-section").style.display = "block";
                }

                function generarConsejo(objetivo) {
                    if (objetivo === "perder_peso") return "Manten deficit calorico, entrena pesado y agrega cardio.";
                    if (objetivo === "aumentar_musculo") return "Superavit calorico limpio, enfocate en fuerza y progresion.";
                    return "Manten equilibrio entre dieta y entrenamiento constante.";
                }

                function generarComidas(objetivo) {
                    const opciones = {
                        proteinas: ["pollo a la plancha", "carne magra", "atun", "huevos", "salmon"],
                        carbs: ["arroz", "pasta", "papas", "avena", "pan integral"],
                        grasas: ["aguacate", "nueces", "aceite de oliva", "almendras"]
                    };
                    const r = (arr) => arr[Math.floor(Math.random() * arr.length)];
                    const desayuno = `${r(opciones.proteinas)} + ${r(opciones.carbs)}`;
                    const comida = `${r(opciones.proteinas)} + ${r(opciones.carbs)} + ${r(opciones.grasas)}`;
                    const cena = `${r(opciones.proteinas)} + verduras`;
                    let extra = "";

                    if (objetivo === "aumentar_musculo") extra = `<div class="app-card"><h3>Snack sugerido</h3><p>Batido de proteina + avena.</p></div>`;
                    else if (objetivo === "perder_peso") extra = `<div class="app-card"><h3>Tip</h3><p>Agrega cardio y controla mejor las porciones.</p></div>`;

                    return `
                        <div class="app-card"><h3>Desayuno</h3><p>${desayuno}</p></div>
                        <div class="app-card"><h3>Comida</h3><p>${comida}</p></div>
                        <div class="app-card"><h3>Cena</h3><p>${cena}</p></div>
                        ${extra}
                    `;
                }
            </script>
        <?php endif; ?>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 Clandestino Gym - Todos los derechos reservados.</p>
    </footer>
</body>
</html>
