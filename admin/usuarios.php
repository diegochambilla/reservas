<?php

session_start();

if($_SESSION['rol']!='admin'){
header("Location: ../login.php");
}

include("../config/conexion.php");

if(isset($_GET['eliminar'])){

$id=$_GET['eliminar'];

$conn->query(
"DELETE FROM usuarios WHERE id='$id'"
);
}

$usuarios=$conn->query(
"SELECT * FROM usuarios"
);

?>

<!DOCTYPE html>
<html>
<head>
<title>Usuarios</title>
<link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

<div class="container">

<h2>Usuarios Registrados</h2>

<table>

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Correo</th>
<th>Rol</th>
<th>Acción</th>
</tr>

<?php
while($u=$usuarios->fetch_assoc()){
?>

<tr>

<td><?php echo $u['id']; ?></td>

<td><?php echo $u['nombre']; ?></td>

<td><?php echo $u['correo']; ?></td>

<td><?php echo $u['rol']; ?></td>

<td>

<a href="?eliminar=<?php echo $u['id']; ?>">
Eliminar
</a>

</td>

</tr>

<?php
}
?>

</table>

<br>

<a href="dashboard.php">
Volver
</a>

</div>

</body>
</html>