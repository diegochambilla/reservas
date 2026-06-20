<?php
session_start();
include("config/conexion.php");

if(isset($_POST['login'])){

$correo=$_POST['correo'];
$password=$_POST['password'];

$sql="SELECT * FROM usuarios
WHERE correo='$correo'";

$res=$conn->query($sql);

if($res->num_rows>0){

$user=$res->fetch_assoc();

if(password_verify(
$password,
$user['password']
)){

$_SESSION['id']=$user['id'];
$_SESSION['nombre']=$user['nombre'];
$_SESSION['rol']=$user['rol'];

header("Location: dashboard.php");
}

}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<div class="container">

<form method="POST">

<h2>Login</h2>

<input type="email"
name="correo"
placeholder="Correo">

<input type="password"
name="password"
placeholder="Contraseña">

<button
type="submit"
name="login">
Ingresar
</button>

</form>

</div>

</body>
</html>