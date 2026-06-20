<?php

session_start();

if(!isset($_SESSION['id'])){
header("Location: login.php");
}

include("config/conexion.php");

$id=$_SESSION['id'];

$sql="
SELECT
r.*,
c.nombre as cancha
FROM reservas r
INNER JOIN canchas c
ON r.cancha_id=c.id
WHERE r.usuario_id='$id'
ORDER BY r.fecha DESC
";

$reservas=$conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
<title>Mis Reservas</title>
<link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<div class="container">

<h2>Mis Reservas</h2>

<table>

<tr>
<th>ID</th>
<th>Cancha</th>
<th>Fecha</th>
<th>Inicio</th>
<th>Fin</th>
<th>Estado</th>
</tr>

<?php

while($r=$reservas->fetch_assoc()){

?>

<tr>

<td><?php echo $r['id']; ?></td>

<td><?php echo $r['cancha']; ?></td>

<td><?php echo $r['fecha']; ?></td>

<td><?php echo $r['hora_inicio']; ?></td>

<td><?php echo $r['hora_fin']; ?></td>

<td><?php echo $r['estado']; ?></td>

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