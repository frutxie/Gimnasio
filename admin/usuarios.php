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
    <title>Usuarios</title>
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
            <a href="membresias.php">Membresias</a>
            <a href="../logout.php" class="btn">Salir</a>
        </nav>
    </header>

    <main class="app-main" style="text-align: center;">
            <span class="app-kicker">Gestión de Usuarios</span>
            <h2 class="app-title">Administra personal y clientes</h2>
            <div class="is-active" style="text-align: center;">
                <a href="dashboard_admin.php" class="app-link" style="display: inline-block; margin: 0 auto; background-color: #4dc2d8; color: #000;">Panel administrador</a>
                <a href="usuarios.php" class="app-link" style="display: inline-block; margin: 0 auto; background-color: #4dc2d8; color: #000;">Usuarios</a>
                <a href="membresias.php" class="app-link" style="display: inline-block; margin: 0 auto; background-color: #4dc2d8; color: #000;">Membresías</a>

                <br></br>
            </div>


            <section class="app-section">
                <div class="admin-tabs" style="justify-content: center;">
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
                                <label>Contraseña</label>
                                <div class="password-field" style="position: relative; width: 100%;">
                                    <input type="password" name="password" maxlength="8" required>
                                <button type="button" class="password-toggle" data-toggle-password 
                                            aria-label="Mostrar contrasena" aria-pressed="false"
                                            style="position:absolute; top:50%; right:10px; transform:translateY(-50%); background:none; border:none; padding:0; margin:0; cursor:pointer; width:20px; height:20px; z-index:3;">
                                            <img src="../imagenes/ojo_cerrado.png" alt="" class="password-toggle-icon" 
                                                data-icon-closed="../imagenes/ojo_cerrado.png" 
                                                data-icon-open="../imagenes/ojo_abierto.png"
                                                style="width:16px; height:16px; object-fit:contain; display:block; pointer-events:none;">
                                    </button>
                                </div>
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
                                    <th>Acción</th>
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
                                <label>Contraseña</label>
                                <div class="password-field" style="position: relative; width: 100%;">
                                    <input type="password" name="password" maxlength="8" required>
                                <button type="button" class="password-toggle" data-toggle-password 
                                            aria-label="Mostrar contrasena" aria-pressed="false"
                                            style="position:absolute; top:50%; right:10px; transform:translateY(-50%); background:none; border:none; padding:0; margin:0; cursor:pointer; width:20px; height:20px; z-index:3;">
                                            <img src="../imagenes/ojo_cerrado.png" alt="" class="password-toggle-icon" 
                                                data-icon-closed="../imagenes/ojo_cerrado.png" 
                                                data-icon-open="../imagenes/ojo_abierto.png"
                                                style="width:16px; height:16px; object-fit:contain; display:block; pointer-events:none;">
                                    </button>
                                </div>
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
                                    <th>Acción</th>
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

        document.querySelectorAll('.password-field input').forEach(function (input) {
            input.addEventListener('input', function () {
                if (input.value.length > 8) {
                    input.value = input.value.slice(0, 8);
                }
            });
        });

        document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
            button.addEventListener('click', function () {
                var wrapper = button.closest('.password-field');
                var input = wrapper ? wrapper.querySelector('input') : null;
                var icon = button.querySelector('.password-toggle-icon');

                if (!input) {
                    return;
                }

                var isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                button.setAttribute('aria-label', isPassword ? 'Ocultar contrasena' : 'Mostrar contrasena');
                button.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
                button.classList.toggle('is-visible', isPassword);

                if (icon) {
                    icon.src = isPassword ? icon.dataset.iconOpen : icon.dataset.iconClosed;
                }
            });
        });
    </script>
</body>
</html>
