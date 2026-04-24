<?php
include("../security.php");
include("../conexion.php");

/* =========================
   VERIFICAR SESIÓN
========================= */
require_login("../login.html");
verify_csrf_or_abort();

$id_usuario = $_SESSION["usuario_id"];

/* =========================
   VALIDAR DATOS
========================= */
$objetivo   = isset($_POST["objetivo"])   ? trim($_POST["objetivo"])   : "";
$nivel      = isset($_POST["nivel"])      ? trim($_POST["nivel"])      : "";
$dias       = isset($_POST["dias"])       ? (int) $_POST["dias"]       : 0;
$ejercicios = isset($_POST["ejercicios"]) ? $_POST["ejercicios"]       : "";

$objetivos_validos = ["definir", "mantener", "volumen"];
$niveles_validos   = ["principiante", "intermedio", "avanzado"];
$dias_validos      = [3, 4, 5, 6];

if (
    !in_array($objetivo, $objetivos_validos) ||
    !in_array($nivel, $niveles_validos)      ||
    !in_array($dias, $dias_validos)          ||
    empty($ejercicios)
) {
    header("Location: rutina_view.php?error=datos_invalidos");
    exit();
}

// Decodificar JSON de ejercicios
$ejercicios_arr = json_decode($ejercicios, true);

if (!is_array($ejercicios_arr) || count($ejercicios_arr) === 0) {
    header("Location: rutina_view.php?error=ejercicios_invalidos");
    exit();
}

/* =========================
   TRANSACCIÓN: guardar rutina + ejercicios
========================= */
$conn->begin_transaction();

try {

    /* 1. Borrar rutina anterior si existe (CASCADE borra sus ejercicios también) */
    $del = $conn->prepare("DELETE FROM rutinas WHERE id_usuario = ?");
    $del->bind_param("i", $id_usuario);
    $del->execute();

    /* 2. Insertar nueva rutina */
    $ins = $conn->prepare(
        "INSERT INTO rutinas (id_usuario, objetivo, nivel, dias) VALUES (?, ?, ?, ?)"
    );
    $ins->bind_param("issi", $id_usuario, $objetivo, $nivel, $dias);
    $ins->execute();

    $id_rutina = $conn->insert_id;

    /* 3. Insertar cada ejercicio */
    $stmt_ej = $conn->prepare(
        "INSERT INTO rutina_ejercicios (id_rutina, dia, tipo_dia, nombre, series, intensidad)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    foreach ($ejercicios_arr as $ej) {
        $dia        = (int)   ($ej["dia"]        ?? 0);
        $tipo_dia   = substr(trim($ej["tipo_dia"]   ?? ""), 0, 50);
        $nombre     = substr(trim($ej["nombre"]     ?? ""), 0, 100);
        $series     = substr(trim($ej["series"]     ?? ""), 0, 20);
        $intensidad = substr(trim($ej["intensidad"] ?? ""), 0, 50);

        if (!$dia || !$tipo_dia || !$nombre) continue;

        $stmt_ej->bind_param("iissss", $id_rutina, $dia, $tipo_dia, $nombre, $series, $intensidad);
        $stmt_ej->execute();
    }

    $conn->commit();
    header("Location: ../dashboard.php?ok=rutina");

} catch (Exception $e) {
    $conn->rollback();
    header("Location: rutina_view.php?error=db");
}

$conn->close();
exit();
?>
