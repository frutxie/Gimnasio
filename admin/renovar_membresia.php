<?php
include("../security.php");
include("../conexion.php");

require_admin("../login.html");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: membresias.php");
    exit();
}

verify_csrf_or_abort();

$id_usuario = isset($_POST["id_usuario"]) ? (int) $_POST["id_usuario"] : 0;
$id_plan = isset($_POST["id_plan"]) ? (int) $_POST["id_plan"] : 0;
$fecha_pago = $_POST["fecha_pago"] ?? date("Y-m-d");
$fecha_inicio = $_POST["fecha_inicio"] ?? date("Y-m-d");
$metodo_pago = trim($_POST["metodo_pago"] ?? "");
$estado = trim($_POST["estado"] ?? "activa");
$q = trim($_POST["q"] ?? "");

$metodosValidos = ["efectivo", "tarjeta", "transferencia"];
$estadosValidos = ["activa", "vencida", "cancelada"];

$fechaPagoOk = DateTime::createFromFormat("Y-m-d", $fecha_pago) !== false;
$fechaInicioOk = DateTime::createFromFormat("Y-m-d", $fecha_inicio) !== false;

if (
    $id_usuario <= 0 ||
    $id_plan <= 0 ||
    !$fechaPagoOk ||
    !$fechaInicioOk ||
    !in_array($metodo_pago, $metodosValidos, true) ||
    !in_array($estado, $estadosValidos, true)
) {
    header("Location: membresias.php?error=datos&q=" . urlencode($q));
    exit();
}

$planStmt = $conn->prepare("SELECT duracion_dias, precio FROM planes WHERE id_plan = ? LIMIT 1");
$planStmt->bind_param("i", $id_plan);
$planStmt->execute();
$plan = $planStmt->get_result()->fetch_assoc();

if (!$plan) {
    header("Location: membresias.php?error=plan&q=" . urlencode($q));
    exit();
}

$userCheck = $conn->prepare("SELECT id_usuario FROM usuarios WHERE id_usuario = ? AND rol = 'cliente' LIMIT 1");
$userCheck->bind_param("i", $id_usuario);
$userCheck->execute();

if (!$userCheck->get_result()->fetch_assoc()) {
    header("Location: membresias.php?error=datos&q=" . urlencode($q));
    exit();
}

$duracion = (int) $plan["duracion_dias"];
$precio = (float) $plan["precio"];
$inicio = new DateTime($fecha_inicio);
$fin = clone $inicio;
$fin->modify("+" . $duracion . " days");
$fecha_fin = $fin->format("Y-m-d");
$tipo_pago = "mensual";

if ($duracion >= 365) {
    $tipo_pago = "anual";
} elseif ($duracion <= 1) {
    $tipo_pago = "visita";
}

$existsStmt = $conn->prepare("SELECT id_membresia FROM membresias WHERE id_usuario = ? ORDER BY id_membresia DESC LIMIT 1");
$existsStmt->bind_param("i", $id_usuario);
$existsStmt->execute();
$actual = $existsStmt->get_result()->fetch_assoc();

if ($actual) {
    $update = $conn->prepare("
        UPDATE membresias
        SET id_plan = ?, fecha_pago = ?, fecha_inicio = ?, fecha_fin = ?, tipo_pago = ?, metodo_pago = ?, estado = ?
        WHERE id_membresia = ?
    ");
    $update->bind_param("issssssi", $id_plan, $fecha_pago, $fecha_inicio, $fecha_fin, $tipo_pago, $metodo_pago, $estado, $actual["id_membresia"]);
    $ok = $update->execute();
} else {
    $insert = $conn->prepare("
        INSERT INTO membresias (id_usuario, id_plan, fecha_pago, fecha_inicio, fecha_fin, tipo_pago, metodo_pago, estado)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $insert->bind_param("iissssss", $id_usuario, $id_plan, $fecha_pago, $fecha_inicio, $fecha_fin, $tipo_pago, $metodo_pago, $estado);
    $ok = $insert->execute();
}

if ($ok) {
    $estadoUsuario = $estado === "activa" ? "activo" : "inactivo";
    $userUpdate = $conn->prepare("UPDATE usuarios SET id_plan = ?, estado = ? WHERE id_usuario = ?");
    $userUpdate->bind_param("isi", $id_plan, $estadoUsuario, $id_usuario);
    $userUpdate->execute();

    if (isset($_SERVER["HTTP_X_REQUESTED_WITH"]) && strtolower($_SERVER["HTTP_X_REQUESTED_WITH"]) === "xmlhttprequest") {
        header("Content-Type: application/json");
        echo json_encode([
            "ok" => true,
            "precio" => number_format($precio, 2, ".", ""),
            "estado" => $estado,
            "redirect" => "membresias.php?ok=renovada&q=" . urlencode($q)
        ]);
        exit();
    }

    header("Location: membresias.php?ok=renovada&q=" . urlencode($q));
    exit();
}

if (isset($_SERVER["HTTP_X_REQUESTED_WITH"]) && strtolower($_SERVER["HTTP_X_REQUESTED_WITH"]) === "xmlhttprequest") {
    header("Content-Type: application/json", true, 500);
    echo json_encode(["ok" => false]);
    exit();
}

header("Location: membresias.php?error=db&q=" . urlencode($q));
exit();
?>
