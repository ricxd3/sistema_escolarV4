<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$tipo = $_POST['tipo_usuario'];
$correo = $_POST['correo'];
$password = $_POST['password'];

$password_segura = password_hash($password, PASSWORD_DEFAULT);


$sql = "INSERT INTO usuarios(nombre,apellido,tipo_usuario,correo,password)
VALUES('$nombre','$apellido','$tipo','$correo','$password_segura')";

mysqli_query($conexion,$sql);


header("Location:index.php");

?>