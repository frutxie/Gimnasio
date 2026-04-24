<?php
session_start();
include("../conexion.php");

if ($_SESSION["rol"] != "admin") {
    header("Location: ../login.html");
    exit();
}

$sql = "SELECT * FROM usuarios";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Usuarios</title>
</head>

<body>

<h2>Usuarios</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Correo</th>
    <th>Rol</th>
</tr>

<?php while($row = $resultado->fetch_assoc()): ?>
<tr>
    <td><?php echo $row["id_usuario"]; ?></td>
    <td><?php echo $row["correo"]; ?></td>
    <td><?php echo $row["rol"]; ?></td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>