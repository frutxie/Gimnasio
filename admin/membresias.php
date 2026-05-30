<?php
include("../security.php");
include("../conexion.php");

require_admin("../login.html");

$q = trim($_GET["q"] ?? "");

$planes = [];
$planesResult = $conn->query("SELECT id_plan, nombre, precio, duracion_dias FROM planes ORDER BY nombre ASC");
while ($row = $planesResult->fetch_assoc()) {
    $planes[] = $row;
}

$sql = "
SELECT
    u.id_usuario,
    u.nombre,
    u.apellido_paterno,
    u.apellido_materno,
    u.correo,
    u.estado AS estado_usuario,
    p.nombre AS plan_nombre,
    p.precio AS plan_precio,
    p.duracion_dias,
    m.id_membresia,
    m.id_plan,
    m.fecha_pago,
    m.fecha_inicio,
    m.fecha_fin,
    m.metodo_pago,
    m.estado AS estado_membresia,
    DATEDIFF(m.fecha_fin, CURDATE()) AS dias_restantes
FROM usuarios u
LEFT JOIN (
    SELECT m1.*
    FROM membresias m1
    INNER JOIN (
        SELECT id_usuario, MAX(id_membresia) AS max_id
        FROM membresias
        GROUP BY id_usuario
    ) ult ON ult.max_id = m1.id_membresia
) m ON m.id_usuario = u.id_usuario
LEFT JOIN planes p ON p.id_plan = COALESCE(m.id_plan, u.id_plan)
WHERE u.rol = 'cliente'
";

$types = "";
$params = [];

if ($q !== "") {
    $sql .= " AND (
        CONCAT(u.nombre, ' ', u.apellido_paterno, ' ', u.apellido_materno) LIKE ?
        OR u.correo LIKE ?
        OR u.id_usuario LIKE ?
    )";
    $like = "%" . $q . "%";
    $types = "sss";
    $params = [$like, $like, $like];
}

$sql .= " ORDER BY u.nombre ASC, u.apellido_paterno ASC";

$stmt = $conn->prepare($sql);
if ($types !== "") {
    $stmt->bind_param($types, $params[0], $params[1], $params[2]);
}
$stmt->execute();
$resultado = $stmt->get_result();

$resumen = $conn->query("
    SELECT
        SUM(CASE WHEN estado = 'activa' THEN 1 ELSE 0 END) AS activas,
        SUM(CASE WHEN estado = 'vencida' OR estado = 'cancelada' THEN 1 ELSE 0 END) AS inactivas
    FROM membresias
")->fetch_assoc();

function badgeEstado($estado, $diasRestantes) {
    $estado = strtolower((string) $estado);
    if ($estado === "activa" && $diasRestantes !== null && (int) $diasRestantes <= 5) {
        return ["Por vencer", "admin-badge admin-badge-warning"];
    }
    if ($estado === "activa") {
        return ["Activa", "admin-badge admin-badge-success"];
    }
    if ($estado === "vencida") {
        return ["Vencida", "admin-badge admin-badge-danger"];
    }
    if ($estado === "cancelada") {
        return ["Cancelada", "admin-badge admin-badge-danger"];
    }
    return ["Sin estado", "admin-badge admin-badge-info"];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Membresias | Clandestino Gym</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/login_style.css">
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

    <main class="app-main" style="text-align: center;">
            <span class="app-kicker">Control de Membresías</span>
            <h2 class="app-title">Pagos, vigencías y renovaciones</h2>
            <div class="is-active" style="text-align: center;">
                <a href="dashboard_admin.php" class="app-link" style="display: inline-block; margin: 0 auto; background-color: #4dc2d8; color: #000;">Panel administrador</a>
                <a href="membresias.php" class="app-link" style="display: inline-block; margin: 0 auto; background-color: #4dc2d8; color: #000;">Membresías</a>
                <a href="usuarios.php" class="app-link" style="display: inline-block; margin: 0 auto; background-color: #4dc2d8; color: #000;">Usuarios</a>

                <br></br>
            </div>


        <?php if (isset($_GET["ok"]) && $_GET["ok"] === "renovada"): ?>
            <section class="app-section">
                <div class="app-note-success">La membresía se actualizó correctamente.</div>
            </section>
        <?php endif; ?>

        <?php if (isset($_GET["error"])): ?>
            <section class="app-section">
                <div class="app-note-error">
                    <?php
                    $errores = [
                        "datos" => "Faltan datos para registrar la renovacion.",
                        "plan" => "El plan seleccionado no existe en la base de datos.",
                        "db" => "No fue posible actualizar la membresia en este momento."
                    ];
                    echo htmlspecialchars($errores[$_GET["error"]] ?? "Ocurrio un error.");
                    ?>
                </div>
            </section>
        <?php endif; ?>

        <section class="app-section">
            <div class="app-grid">
                <article class="app-stat">
                    <span class="app-label">Membresias activas</span>
                    <span class="app-value"><?php echo (int) ($resumen["activas"] ?? 0); ?></span>
                    <p class="app-muted">Registros vigentes marcados como activos.</p>
                </article>
                <article class="app-stat">
                    <span class="app-label">Membresias inactivas</span>
                    <span class="app-value"><?php echo (int) ($resumen["inactivas"] ?? 0); ?></span>
                    <p class="app-muted">Clientes que necesitan renovacion o seguimiento.</p>
                </article>
            </div>
        </section>

        <section class="app-section">
            <article class="app-panel">
                <h2>Buscar cliente</h2>

                <form method="GET" class="admin-search-form">
                    <div class="app-field">
                        <label>Busqueda</label>
                        <input type="text" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Ej. Ana, ana@mail.com o 15">
                    </div>
                    <button type="submit" class="btn">Buscar</button>
                </form>
            </article>
        </section>

        <section class="app-section">
            <article class="app-panel">
                <h2>Listado de membresias</h2>
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <tr>
                            <th>Cliente</th>
                            <th>Membresia</th>
                            <th>Pago</th>
                            <th>Vigencia</th>
                            <th>Estado</th>
                            <th>Renovar</th>
                        </tr>
                        <?php if ($resultado->num_rows > 0): ?>
                            <?php while ($row = $resultado->fetch_assoc()): ?>
                                <?php
                                $nombreCompleto = trim($row["nombre"] . " " . $row["apellido_paterno"] . " " . $row["apellido_materno"]);
                                $diasRestantes = $row["dias_restantes"];
                                [$estadoTexto, $estadoClase] = badgeEstado($row["estado_membresia"] ?? $row["estado_usuario"], $diasRestantes);
                                ?>
                                <tr>
                                    <td>
                                        <div class="admin-stack">
                                            <strong><?php echo htmlspecialchars($nombreCompleto); ?></strong>
                                            <span>ID usuario: <?php echo (int) $row["id_usuario"]; ?></span>
                                            <span><?php echo htmlspecialchars($row["correo"]); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="admin-stack">
                                            <strong><?php echo htmlspecialchars($row["plan_nombre"] ?? "Sin plan"); ?></strong>
                                            <span>ID membresia: <?php echo $row["id_membresia"] ? (int) $row["id_membresia"] : "Sin registro"; ?></span>
                                            <span>Duracion: <?php echo $row["duracion_dias"] ? (int) $row["duracion_dias"] . " dias" : "No definida"; ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="admin-stack">
                                            <span>Fecha pago: <strong><?php echo htmlspecialchars($row["fecha_pago"] ?? "Sin registro"); ?></strong></span>
                                            <span>Monto: <strong>$<?php echo number_format((float) ($row["plan_precio"] ?? 0), 2); ?></strong></span>
                                            <span>Metodo: <strong><?php echo htmlspecialchars($row["metodo_pago"] ?? "Sin definir"); ?></strong></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="admin-stack">
                                            <span>Inicio: <strong><?php echo htmlspecialchars($row["fecha_inicio"] ?? "Sin registro"); ?></strong></span>
                                            <span>Fin: <strong><?php echo htmlspecialchars($row["fecha_fin"] ?? "Sin registro"); ?></strong></span>
                                            <span>Dias restantes: <strong><?php echo $diasRestantes !== null ? (int) $diasRestantes : "Sin calcular"; ?></strong></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="<?php echo $estadoClase; ?>"><?php echo htmlspecialchars($estadoTexto); ?></span>
                                    </td>
                                    <td>
                                        <form action="renovar_membresia.php" method="POST" class="admin-inline-form">
                                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                                            <input type="hidden" name="id_usuario" value="<?php echo (int) $row["id_usuario"]; ?>">
                                            <input type="hidden" name="q" value="<?php echo htmlspecialchars($q); ?>">

                                            <div class="app-field">
                                                <label>Plan</label>
                                                <select name="id_plan" class="plan-select" required>
                                                    <option value="" disabled <?php echo empty($row["id_plan"]) ? "selected" : ""; ?>>Selecciona un plan</option>
                                                    <?php foreach ($planes as $plan): ?>
                                                        <option value="<?php echo (int) $plan["id_plan"]; ?>" data-precio="<?php echo htmlspecialchars((string) $plan["precio"]); ?>" <?php echo ((int) ($row["id_plan"] ?? 0) === (int) $plan["id_plan"]) ? "selected" : ""; ?>>
                                                            <?php echo htmlspecialchars($plan["nombre"]); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <div class="app-field">
                                                <label>Fecha pago</label>
                                                <input type="date" name="fecha_pago" value="<?php echo htmlspecialchars($row["fecha_pago"] ?? date("Y-m-d")); ?>" required>
                                            </div>

                                            <div class="app-field">
                                                <label>Fecha inicio</label>
                                                <input type="date" name="fecha_inicio" value="<?php echo htmlspecialchars($row["fecha_inicio"] ?? date("Y-m-d")); ?>" required>
                                            </div>

                                            <div class="app-field">
                                                <label>Monto</label>
                                                <input type="text" class="monto-display" value="$<?php echo number_format((float) ($row["plan_precio"] ?? 0), 2); ?>" readonly>
                                            </div>

                                            <div class="app-field">
                                                <label>Metodo</label>
                                                <?php $metodoActual = $row["metodo_pago"] ?? ""; ?>
                                                <select name="metodo_pago" required>
                                                    <option value="" disabled <?php echo $metodoActual === "" ? "selected" : ""; ?>>Selecciona un metodo</option>
                                                    <option value="efectivo" <?php echo $metodoActual === "efectivo" ? "selected" : ""; ?>>Efectivo</option>
                                                    <option value="tarjeta" <?php echo $metodoActual === "tarjeta" ? "selected" : ""; ?>>Tarjeta</option>
                                                    <option value="transferencia" <?php echo $metodoActual === "transferencia" ? "selected" : ""; ?>>Transferencia</option>
                                                </select>
                                            </div>

                                            <div class="app-field">
                                                <label>Estado</label>
                                                <?php
                                                $estadoActual = $row["estado_membresia"] ?? "";
                                                if ($estadoActual === "") {
                                                    $estadoActual = ($row["estado_usuario"] ?? "") === "activo" ? "activa" : "vencida";
                                                }
                                                ?>
                                                <select name="estado" required>
                                                    <option value="" disabled>Selecciona un estado</option>
                                                    <option value="activa" <?php echo $estadoActual === "activa" ? "selected" : ""; ?>>Activa</option>
                                                    <option value="vencida" <?php echo $estadoActual === "vencida" ? "selected" : ""; ?>>Vencida</option>
                                                    <option value="cancelada" <?php echo $estadoActual === "cancelada" ? "selected" : ""; ?>>Cancelada</option>
                                                </select>
                                            </div>

                                            <button type="submit" class="btn">Guardar renovacion</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6">
                                    <div class="app-empty">
                                        <p>No se encontraron clientes con esa busqueda.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </article>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 Clandestino Gym - Todos los derechos reservados.</p>
    </footer>

    <script>
        document.querySelectorAll('.plan-select').forEach(function(select) {
            function actualizarMonto() {
                const option = select.options[select.selectedIndex];
                const precio = option ? option.getAttribute('data-precio') : null;
                const form = select.closest('form');
                const display = form ? form.querySelector('.monto-display') : null;
                if (display) {
                    const numero = precio ? Number(precio).toFixed(2) : '0.00';
                    display.value = '$' + numero;
                }
            }

            select.addEventListener('change', actualizarMonto);
            actualizarMonto();
        });

        document.querySelectorAll('form[action="renovar_membresia.php"]').forEach(function(form) {
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                const submit = form.querySelector('button[type="submit"]');
                if (submit) {
                    submit.disabled = true;
                    submit.textContent = 'Guardando...';
                }

                fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(function(response) {
                    if (!response.ok) {
                        throw new Error('No se pudo guardar');
                    }
                    return response.json();
                })
                .then(function(data) {
                    if (data && data.ok && data.redirect) {
                        window.location.href = data.redirect;
                        return;
                    }
                    window.location.reload();
                })
                .catch(function() {
                    alert('No se pudo actualizar la membresia.');
                    if (submit) {
                        submit.disabled = false;
                        submit.textContent = 'Guardar renovacion';
                    }
                });
            });
        });
    </script>
</body>
</html>
