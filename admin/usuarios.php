<?php
include("../security.php");
include("../conexion.php");

require_admin("../login.html");

$admins = $conn->query("SELECT * FROM usuarios WHERE rol='admin' ORDER BY nombre ASC");
$clientes = $conn->query("
    SELECT u.*, p.nombre AS plan_nombre
    FROM usuarios u
    LEFT JOIN planes p ON u.id_plan = p.id_plan
    WHERE rol='cliente'
    ORDER BY u.nombre ASC, u.apellido_paterno ASC
");

$planesResult = $conn->query("SELECT * FROM planes ORDER BY nombre ASC");
$planes = [];
while ($row = $planesResult->fetch_assoc()) {
    $planes[] = $row;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios | Clandestino Gym</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/login_style.css">
    <script>
        function mostrar(tab) {
            document.querySelectorAll('.admin-tab').forEach((t) => t.classList.remove('active'));
            document.querySelectorAll('.admin-tabs button').forEach((b) => b.classList.remove('is-active'));
            document.getElementById(tab).classList.add('active');
            document.querySelector('[data-tab="' + tab + '"]').classList.add('is-active');
        }
    </script>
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
            <span class="app-kicker">Gestion de Usuarios</span>
            <h2 class="app-title">Administra personal y clientes</h2>
            <p class="app-subtitle">
                Crea administradores, registra clientes y mant&eacute;n control claro del plan y estado de cada cuenta.
            </p>
            <div class="app-actions">
                <a href="dashboard_admin.php" class="app-link">Panel admin</a>
                <a href="membresias.php" class="app-link">Membresias</a>
            </div>
        </section>

        <section class="app-section">
            <div class="admin-tabs">
                <button type="button" data-tab="admins" class="is-active" onclick="mostrar('admins')">Personal</button>
                <button type="button" data-tab="clientes" onclick="mostrar('clientes')">Clientes</button>
            </div>

            <section id="admins" class="admin-tab active">
                <div class="app-stack">
                    <article class="app-panel">
                        <h2>Agregar administrador</h2>
                        <form action="guardar_usuario.php" method="POST" class="admin-form-grid">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="rol" value="admin">

                            <div class="app-field">
                                <label>Nombre</label>
                                <input type="text" name="nombre" required>
                            </div>
                            <div class="app-field">
                                <label>Apellido paterno</label>
                                <input type="text" name="apellido_paterno" required>
                            </div>
                            <div class="app-field">
                                <label>Apellido materno</label>
                                <input type="text" name="apellido_materno" required>
                            </div>
                            <div class="app-field">
                                <label>Correo</label>
                                <input type="email" name="correo" required>
                            </div>
                            <div class="app-field">
                                <label>Contrasena</label>
                                <input type="password" name="password" minlength="8" required>
                            </div>
                            <div>
                                <button type="submit" class="btn">Crear admin</button>
                            </div>
                        </form>
                    </article>

                    <article class="app-panel">
                        <h2>Administradores registrados</h2>
                        <div class="admin-table-wrap">
                            <table class="admin-table">
                                <tr>
                                    <th>Nombre completo</th>
                                    <th>Correo</th>
                                    <th>Accion</th>
                                </tr>
                                <?php while ($row = $admins->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row["nombre"] . " " . $row["apellido_paterno"] . " " . $row["apellido_materno"]); ?></td>
                                        <td><?php echo htmlspecialchars($row["correo"]); ?></td>
                                        <td>
                                            <form action="eliminar_usuarios.php" method="POST" onsubmit="return confirm('Eliminar admin?')">
                                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                                                <input type="hidden" name="id" value="<?php echo (int) $row["id_usuario"]; ?>">
                                                <button type="submit" class="app-link app-link-danger" style="cursor: pointer;">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </table>
                        </div>
                    </article>
                </div>
            </section>

            <section id="clientes" class="admin-tab">
                <div class="app-stack">
                    <article class="app-panel">
                        <h2>Agregar cliente</h2>
                        <form action="guardar_usuario.php" method="POST" class="admin-form-grid">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                            <input type="hidden" name="rol" value="cliente">

                            <div class="app-field">
                                <label>Nombre</label>
                                <input type="text" name="nombre" required>
                            </div>
                            <div class="app-field">
                                <label>Apellido paterno</label>
                                <input type="text" name="apellido_paterno" required>
                            </div>
                            <div class="app-field">
                                <label>Apellido materno</label>
                                <input type="text" name="apellido_materno" required>
                            </div>
                            <div class="app-field">
                                <label>Correo</label>
                                <input type="email" name="correo" required>
                            </div>
                            <div class="app-field">
                                <label>Contrasena</label>
                                <input type="password" name="password" minlength="8" required>
                            </div>
                            <div class="app-field">
                                <label>Plan</label>
                                <select name="id_plan">
                                    <option value="">Seleccionar plan</option>
                                    <?php foreach ($planes as $p): ?>
                                        <option value="<?php echo (int) $p["id_plan"]; ?>"><?php echo htmlspecialchars($p["nombre"]); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="app-field">
                                <label>Estado</label>
                                <select name="estado">
                                    <option value="activo">Activo</option>
                                    <option value="inactivo">Inactivo</option>
                                </select>
                            </div>
                            <div>
                                <button type="submit" class="btn">Crear cliente</button>
                            </div>
                        </form>
                    </article>

                    <article class="app-panel">
                        <h2>Clientes registrados</h2>
                        <div class="admin-table-wrap">
                            <table class="admin-table">
                                <tr>
                                    <th>Nombre completo</th>
                                    <th>Correo</th>
                                    <th>Plan</th>
                                    <th>Estado</th>
                                    <th>Accion</th>
                                </tr>
                                <?php while ($row = $clientes->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($row["nombre"] . " " . $row["apellido_paterno"] . " " . $row["apellido_materno"]); ?></td>
                                        <td><?php echo htmlspecialchars($row["correo"]); ?></td>
                                        <td><?php echo htmlspecialchars($row["plan_nombre"] ?? "Sin plan"); ?></td>
                                        <td>
                                            <span class="admin-badge <?php echo $row["estado"] === "activo" ? "admin-badge-success" : "admin-badge-danger"; ?>">
                                                <?php echo htmlspecialchars(ucfirst($row["estado"])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <form action="eliminar_usuarios.php" method="POST" onsubmit="return confirm('Eliminar cliente?')">
                                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8'); ?>">
                                                <input type="hidden" name="id" value="<?php echo (int) $row["id_usuario"]; ?>">
                                                <button type="submit" class="app-link app-link-danger" style="cursor: pointer;">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </table>
                        </div>
                    </article>
                </div>
            </section>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 Clandestino Gym - Todos los derechos reservados.</p>
    </footer>

    <script>
        mostrar('admins');
    </script>
</body>
</html>
