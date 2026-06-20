<?php
include("config/conexion.php");

if(isset($_POST['registrar'])){

$nombre=$_POST['nombre'];
$correo=$_POST['correo'];

$password=password_hash(
$_POST['password'],
PASSWORD_DEFAULT
);

$sql="INSERT INTO usuarios(
nombre,
correo,
password
)
VALUES(
'$nombre',
'$correo',
'$password'
)";

if($conn->query($sql)){
echo "Usuario registrado";
}else{
echo "Error";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Registro</title>
<link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<div class="container">

<form method="POST">

<h2>Registro</h2>

<input type="text"
name="nombre"
placeholder="Nombre"
required>

<input type="email"
name="correo"
placeholder="Correo"
required>

<input type="password"
name="password"
placeholder="Contraseña"
required>

<button
type="submit"
name="registrar">
Registrar
</button>

</form>

</div>

</body>
</html>