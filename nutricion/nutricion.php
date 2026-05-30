<?php
include("../security.php");
include("../conexion.php");

/* =========================
   VERIFICAR SESIÓN
========================= */
require_login("../login.html");

function ensureNutritionProfileColumns(mysqli $conn): void
{
    $columns = [
        "peso" => "DECIMAL(5,2) NULL",
        "estatura" => "DECIMAL(5,2) NULL",
        "edad" => "INT NULL",
    ];

    foreach ($columns as $name => $definition) {
        $tableName = "planes_nutricionales";
        $databaseName = $conn->query("SELECT DATABASE() AS db")->fetch_assoc()["db"] ?? "";
        $check = $conn->prepare("
            SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = ?
              AND TABLE_NAME = ?
              AND COLUMN_NAME = ?
            LIMIT 1
        ");
        $check->bind_param("sss", $databaseName, $tableName, $name);
        $check->execute();
        $exists = $check->get_result()->fetch_assoc();
        $check->close();

        if ($exists) {
            continue;
        }

        $sql = "ALTER TABLE planes_nutricionales ADD COLUMN " . $name . " " . $definition;
        $conn->query($sql);
    }
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: nutricion_view.php");
    exit();
}

verify_csrf_or_abort();

$id_usuario = $_SESSION["usuario_id"];

/* =========================
   RECIBIR DATOS
========================= */
$calorias      = isset($_POST["calorias"]) ? (int) $_POST["calorias"] : 0;
$proteinas     = isset($_POST["proteinas"]) ? (int) $_POST["proteinas"] : 0;
$carbohidratos = isset($_POST["carbohidratos"]) ? (int) $_POST["carbohidratos"] : 0;
$grasas        = isset($_POST["grasas"]) ? (int) $_POST["grasas"] : 0;
$objetivo      = isset($_POST["objetivo"]) ? trim($_POST["objetivo"]) : "";
$peso          = isset($_POST["peso"]) ? (float) $_POST["peso"] : 0;
$estatura      = isset($_POST["estatura"]) ? (float) $_POST["estatura"] : 0;
$edad          = isset($_POST["edad"]) ? (int) $_POST["edad"] : 0;
$objetivosValidos = ["mantener", "perder_peso", "aumentar_musculo"];

ensureNutritionProfileColumns($conn);

/* =========================
   VALIDACIÓN BÁSICA
========================= */
if (
    $calorias <= 0 ||
    $proteinas <= 0 ||
    $carbohidratos <= 0 ||
    $grasas <= 0 ||
    empty($objetivo) ||
    !in_array($objetivo, $objetivosValidos, true) ||
    $peso <= 0 ||
    $estatura <= 0 ||
    $edad <= 0
) {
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

/* =========================
   ACTUALIZAR O INSERTAR
========================= */
if ($resultado->num_rows > 0) {

    // ACTUALIZAR
    $sql = "UPDATE planes_nutricionales 
            SET calorias = ?, proteinas = ?, carbohidratos = ?, grasas = ?, objetivo = ?, peso = ?, estatura = ?, edad = ?
            WHERE id_usuario = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "iiiisddii",
        $calorias,
        $proteinas,
        $carbohidratos,
        $grasas,
        $objetivo,
        $peso,
        $estatura,
        $edad,
        $id_usuario
    );

} else {

    // INSERTAR
    $sql = "INSERT INTO planes_nutricionales 
            (id_usuario, calorias, proteinas, carbohidratos, grasas, objetivo, peso, estatura, edad)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "iiiiisddi",
        $id_usuario,
        $calorias,
        $proteinas,
        $carbohidratos,
        $grasas,
        $objetivo,
        $peso,
        $estatura,
        $edad
    );
}

/* =========================
   EJECUTAR
========================= */
if ($stmt->execute()) {
    header("Location: nutricion_view.php?ok=guardado");
} else {
    header("Location: nutricion_view.php?error=db");
}

$stmt->close();
$conn->close();
exit();
?>
