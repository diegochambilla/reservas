<?php
session_start();

if(!isset($_SESSION['id']) || $_SESSION['rol']!='admin'){
header("Location: ../login.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Panel Administrador</title>
<link rel="stylesheet" href="../css/estilos.css">
</head>

<body>

<div class="container">

<h1>Panel Administrador</h1>

<hr>

<a href="canchas.php">Gestionar Canchas</a>
<br><br>

<a href="usuarios.php">Gestionar Usuarios</a>
<br><br>

<a href="reservas.php">Gestionar Reservas</a>
<br><br>

<a href="../dashboard.php">Volver</a>

</div>

</body>
</html>