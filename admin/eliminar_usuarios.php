<?php
include("../security.php");
include("../conexion.php");

require_admin("../login.html");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: usuarios.php");
    exit();
}

verify_csrf_or_abort();

$id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;

if ($id <= 0) {
    http_response_code(400);
    exit("ID no valido.");
}

if ($id === (int) $_SESSION["usuario_id"]) {
    http_response_code(403);
    exit("No puedes eliminar tu propia cuenta.");
}

$sql = "DELETE FROM usuarios WHERE id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: usuarios.php");
exit();
