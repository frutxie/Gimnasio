<?php
include("../security.php");
include("../conexion.php");

/* =========================
   VERIFICAR SESIÓN
========================= */
require_login("../login.html");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: nutricion_view.php");
    exit();
}

verify_csrf_or_abort();

$id_usuario = $_SESSION["usuario_id"];

/* =========================
   VALIDAR DATOS
========================= */
$calorias      = isset($_POST["calorias"])      ? (int) $_POST["calorias"]      : 0;
$proteinas     = isset($_POST["proteinas"])     ? (int) $_POST["proteinas"]     : 0;
$carbohidratos = isset($_POST["carbohidratos"]) ? (int) $_POST["carbohidratos"] : 0;
$grasas        = isset($_POST["grasas"])        ? (int) $_POST["grasas"]        : 0;
$objetivo      = isset($_POST["objetivo"])      ? $_POST["objetivo"]           : "";

/* =========================
   VALIDACIÓN
========================= */
if (!$calorias || !$proteinas || !$carbohidratos || !$grasas || !$objetivo) {
    header("Location: nutricion_view.php?error=datos_incompletos");
    exit();
}

/* =========================
   VERIFICAR SI YA EXISTE
========================= */
$check = $conn->prepare("SELECT id_plan FROM planes_nutricionales WHERE id_usuario = ?");
$check->bind_param("i", $id_usuario);
$check->execute();
$resultado = $check->get_result();

if ($resultado->num_rows > 0) {

    /* 🔄 ACTUALIZAR */
    $sql = "UPDATE planes_nutricionales
            SET calorias = ?, proteinas = ?, carbohidratos = ?, grasas = ?, objetivo = ?
            WHERE id_usuario = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiiisi", $calorias, $proteinas, $carbohidratos, $grasas, $objetivo, $id_usuario);

} else {

    /* ➕ INSERTAR */
    $sql = "INSERT INTO planes_nutricionales 
            (id_usuario, calorias, proteinas, carbohidratos, grasas, objetivo)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiiiis", $id_usuario, $calorias, $proteinas, $carbohidratos, $grasas, $objetivo);
}

/* =========================
   EJECUTAR
========================= */
if ($stmt->execute()) {
    header("Location: nutricion_view.php?ok=guardado");
} else {
    header("Location: nutricion_view.php?error=db");
}

$conn->close();
exit();
?>
