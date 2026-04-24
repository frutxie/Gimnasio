<?php
include("../security.php");
include("../conexion.php");

require_login("../login.html");

$id_usuario = $_SESSION["usuario_id"];

// Borrar rutina (el CASCADE elimina rutina_ejercicios automáticamente)
$stmt = $conn->prepare("DELETE FROM rutinas WHERE id_usuario = ?");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();

$conn->close();
header("Location: rutina_view.php");
exit();
?>
