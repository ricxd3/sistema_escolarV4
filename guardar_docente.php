<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$carrera = $_POST['carrera'];
$asignatura = $_POST['asignatura'];
$telefono = $_POST['telefono'];
$correo = $_POST['correo'];
$password = $_POST['password'];

// 🔐 Encriptar contraseña
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// 💾 Insertar con contraseña
$sql = "INSERT INTO docentes(nombre_docente, carrera_docente, asignatura, telefono_docente, correo_docente, password)
VALUES('$nombre','$carrera','$asignatura','$telefono','$correo','$password_hash')";

mysqli_query($conexion,$sql);

header("Location:docentes.php");
exit();

?>