<?php

session_start();

if($_SESSION['rol']!='admin'){
header("Location: ../login.php");
}

include("../config/conexion.php");

if(isset($_POST['guardar'])){

$nombre=$_POST['nombre'];
$tipo=$_POST['tipo'];
$precio=$_POST['precio'];

$sql="
INSERT INTO canchas(
nombre,
tipo,
precio
)
VALUES(
'$nombre',
'$tipo',
'$precio'
)
";

$conn->query($sql);
}

if(isset($_GET['eliminar'])){

$id=$_GET['eliminar'];

$conn->query(
"DELETE FROM canchas WHERE id='$id'"
);
}

$canchas=$conn->query(
"SELECT * FROM canchas"
);

?>

<!DOCTYPE html>
<html>
<head>
<title>Canchas</title>
<link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

<div class="container">

<h2>Gestión de Canchas</h2>

<form method="POST">

<input
type="text"
name="nombre"
placeholder="Nombre Cancha"
required>

<input
type="text"
name="tipo"
placeholder="Tipo"
required>

<input
type="number"
name="precio"
placeholder="Precio"
required>

<button
type="submit"
name="guardar">
Guardar
</button>

</form>

<br>

<table>

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Tipo</th>
<th>Precio</th>
<th>Acción</th>
</tr>

<?php
while($c=$canchas->fetch_assoc()){
?>

<tr>

<td><?php echo $c['id']; ?></td>

<td><?php echo $c['nombre']; ?></td>

<td><?php echo $c['tipo']; ?></td>

<td><?php echo $c['precio']; ?></td>

<td>

<a href="?eliminar=<?php echo $c['id']; ?>">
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