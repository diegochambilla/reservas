<?php
session_start();

if(!isset($_SESSION['id'])){
header("Location: login.php");
}

include("config/conexion.php");

if(isset($_POST['reservar'])){

$usuario=$_SESSION['id'];
$cancha=$_POST['cancha'];
$fecha=$_POST['fecha'];
$inicio=$_POST['inicio'];
$fin=$_POST['fin'];

$verificar="
SELECT *
FROM reservas
WHERE cancha_id='$cancha'
AND fecha='$fecha'
AND hora_inicio='$inicio'
";

$consulta=$conn->query($verificar);

if($consulta->num_rows>0){

echo "<script>
alert('Horario ocupado');
</script>";

}else{

$sql="
INSERT INTO reservas(
usuario_id,
cancha_id,
fecha,
hora_inicio,
hora_fin,
estado
)
VALUES(
'$usuario',
'$cancha',
'$fecha',
'$inicio',
'$fin',
'Reservado'
)
";

if($conn->query($sql)){
echo "<script>
alert('Reserva registrada');
</script>";
}
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reservar</title>
<link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<div class="container">

<h2>Nueva Reserva</h2>

<form method="POST">

<label>Cancha</label>

<select name="cancha">

<?php

$canchas=$conn->query(
"SELECT * FROM canchas"
);

while($c=$canchas->fetch_assoc()){

echo "
<option value='".$c['id']."'>
".$c['nombre']." - Bs ".$c['precio']."
</option>
";

}

?>

</select>

<label>Fecha</label>
<input type="date" name="fecha" required>

<label>Hora Inicio</label>
<input type="time" name="inicio" required>

<label>Hora Fin</label>
<input type="time" name="fin" required>

<button type="submit" name="reservar">
Reservar
</button>

</form>

<br>

<a href="dashboard.php">
Volver
</a>

</div>

</body>
</html>