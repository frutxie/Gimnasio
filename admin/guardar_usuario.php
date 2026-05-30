<?php
include("../security.php");
include("../conexion.php");

require_admin("../login.html");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: usuarios.php");
    exit();
}

verify_csrf_or_abort();

$nombre = trim($_POST["nombre"] ?? "");
$apellido_paterno = trim($_POST["apellido_paterno"] ?? "");
$apellido_materno = trim($_POST["apellido_materno"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$password = (string) ($_POST["password"] ?? "");
$rol = trim($_POST["rol"] ?? "");
$id_plan = isset($_POST["id_plan"]) && $_POST["id_plan"] !== "" ? (int) $_POST["id_plan"] : null;
$estado = trim($_POST["estado"] ?? "activo");

$rolesValidos = ["admin", "cliente"];
$estadosValidos = ["activo", "inactivo"];

if (
    $nombre === "" ||
    $apellido_paterno === "" ||
    $apellido_materno === "" ||
    !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
    $password === "" ||
    strlen($password) > 8 ||
    !in_array($rol, $rolesValidos, true) ||
    !in_array($estado, $estadosValidos, true)
) {
    http_response_code(400);
    exit("Datos invalidos.");
}

if ($rol === "admin") {
    $id_plan = null;
    $estado = "activo";
}

if ($rol === "cliente" && $id_plan !== null) {
    $planCheck = $conn->prepare("SELECT id_plan FROM planes WHERE id_plan = ? LIMIT 1");
    $planCheck->bind_param("i", $id_plan);
    $planCheck->execute();

    if (!$planCheck->get_result()->fetch_assoc()) {
        http_response_code(400);
        exit("Plan invalido.");
    }
}

$check = $conn->prepare("SELECT id_usuario FROM usuarios WHERE correo = ? LIMIT 1");
$check->bind_param("s", $correo);
$check->execute();

if ($check->get_result()->fetch_assoc()) {
    http_response_code(409);
    exit("Ya existe un usuario con ese correo.");
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nombre, apellido_paterno, apellido_materno, correo, contrasena, rol, id_plan, estado)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param(
    "ssssssis",
    $nombre,
    $apellido_paterno,
    $apellido_materno,
    $correo,
    $passwordHash,
    $rol,
    $id_plan,
    $estado
);
$stmt->execute();

header("Location: usuarios.php");
exit();
