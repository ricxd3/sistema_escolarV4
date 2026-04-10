<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$direccion = $_POST['direccion'];
$telefono = $_POST['telefono'];
$anio = $_POST['anio'];
$asignatura = $_POST['asignatura'];

if(empty($_FILES['foto']['name'])){
    echo "La foto es obligatoria";
    exit();
}

$nombreFoto = time() . "_" . $_FILES['foto']['name'];
$rutaTemp = $_FILES['foto']['tmp_name'];
$rutaDestino = "fotos/" . $nombreFoto;

move_uploaded_file($rutaTemp, $rutaDestino);

$sql = "INSERT INTO alumnos(nombre_alumno, apellido_alumno, direccion_alumno, telefono_alumno, anio_escolar, asignatura, foto)
VALUES('$nombre','$apellido','$direccion','$telefono','$anio','$asignatura','$rutaDestino')";

mysqli_query($conexion, $sql);

header("Location: alumnos.php");
?>