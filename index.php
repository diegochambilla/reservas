<?php
session_start();

if(isset($_SESSION['id'])){
header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Sistema de Reservas</title>
<link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<div class="container">

<h1>Sistema de Reservas de Canchas</h1>

<a href="login.php">Iniciar Sesión</a>
<br><br>
<a href="registro.php">Registrarse</a>

</div>

</body>
</html>