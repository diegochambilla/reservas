<?php
session_start();

if(!isset($_SESSION['id'])){
header("Location: login.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<div class="container">

<h1>Bienvenido <?php echo $_SESSION['nombre']; ?></h1>

<hr>

<a href="reserva.php">Reservar Cancha</a>
<br><br>

<a href="mis_reservas.php">Mis Reservas</a>
<br><br>

<?php
if($_SESSION['rol']=="admin"){
echo "<a href='admin/dashboard.php'>Panel Administrador</a><br><br>";
}
?>

<a href="logout.php">Cerrar Sesión</a>

</div>

</body>
</html>