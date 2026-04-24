<?php
include("security.php");
include("conexion.php");

start_secure_session();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit();
}

$correo = trim($_POST["correo"] ?? "");
$password = (string) ($_POST["password"] ?? "");
$loginError = "Credenciales invalidas.";

if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || $password === "") {
    http_response_code(400);
    exit($loginError);
}

$_SESSION["login_attempts"] = $_SESSION["login_attempts"] ?? 0;
$_SESSION["login_locked_until"] = $_SESSION["login_locked_until"] ?? 0;

if ((int) $_SESSION["login_locked_until"] > time()) {
    http_response_code(429);
    exit("Demasiados intentos. Espera un momento e intenta de nuevo.");
}

$sql = "SELECT id_usuario, correo, contraseña, rol FROM usuarios WHERE correo = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();

$isValid = false;

if ($usuario) {
    $storedPassword = (string) ($usuario["contraseña"] ?? "");

    if (password_verify($password, $storedPassword)) {
        $isValid = true;

        if (password_needs_rehash($storedPassword, PASSWORD_DEFAULT)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE usuarios SET contraseña = ? WHERE id_usuario = ?");
            $update->bind_param("si", $newHash, $usuario["id_usuario"]);
            $update->execute();
        }
    } elseif (hash_equals($storedPassword, $password)) {
        $isValid = true;

        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $update = $conn->prepare("UPDATE usuarios SET contraseña = ? WHERE id_usuario = ?");
        $update->bind_param("si", $newHash, $usuario["id_usuario"]);
        $update->execute();
    }
}

if (!$isValid) {
    $_SESSION["login_attempts"] = (int) $_SESSION["login_attempts"] + 1;

    if ((int) $_SESSION["login_attempts"] >= 5) {
        $_SESSION["login_locked_until"] = time() + 300;
        $_SESSION["login_attempts"] = 0;
        http_response_code(429);
        exit("Demasiados intentos. Espera 5 minutos e intenta de nuevo.");
    }

    http_response_code(401);
    exit($loginError);
}

session_regenerate_id(true);
$_SESSION["usuario_id"] = (int) $usuario["id_usuario"];
$_SESSION["correo"] = $usuario["correo"];
$_SESSION["rol"] = $usuario["rol"];
$_SESSION["login_attempts"] = 0;
$_SESSION["login_locked_until"] = 0;
$_SESSION["last_activity"] = time();

if ($usuario["rol"] === "admin") {
    header("Location: admin/dashboard_admin.php");
    exit();
}

header("Location: dashboard.php");
exit();
