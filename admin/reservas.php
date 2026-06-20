<?php

session_start();

if($_SESSION['rol']!='admin'){
header("Location: ../login.php");
}

include("../config/conexion.php");

if(isset($_GET['cancelar'])){

$id=$_GET['cancelar'];

$conn->query(
"UPDATE reservas
SET estado='Cancelado'
WHERE id='$id'"
);
}

$reservas=$conn->query(

"SELECT
r.*,
u.nombre as usuario,
c.nombre as cancha

FROM reservas r

INNER JOIN usuarios u
ON r.usuario_id=u.id

INNER JOIN canchas c
ON r.cancha_id=c.id

ORDER BY r.fecha DESC"

);

?>

<!DOCTYPE html>
<html>
<head>
<title>Reservas</title>
<link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

<div class="container">

<h2>Gestión de Reservas</h2>

<table>

<tr>

<th>ID</th>
<th>Usuario</th>
<th>Cancha</th>
<th>Fecha</th>
<th>Inicio</th>
<th>Fin</th>
<th>Estado</th>
<th>Acción</th>

</tr>

<?php
while($r=$reservas->fetch_assoc()){
?>

<tr>

<td><?php echo $r['id']; ?></td>

<td><?php echo $r['usuario']; ?></td>

<td><?php echo $r['cancha']; ?></td>

<td><?php echo $r['fecha']; ?></td>

<td><?php echo $r['hora_inicio']; ?></td>

<td><?php echo $r['hora_fin']; ?></td>

<td><?php echo $r['estado']; ?></td>

<td>

<a href="?cancelar=<?php echo $r['id']; ?>">
Cancelar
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