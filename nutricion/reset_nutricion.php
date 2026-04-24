<?php
include("../security.php");
include("../conexion.php");

require_login("../login.html");

$id_usuario = $_SESSION["usuario_id"];

$stmt = $conn->prepare("DELETE FROM planes_nutricionales WHERE id_usuario = ?");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();

$conn->close();
header("Location: nutricion_view.php");
exit();
?>
