<?php
include("conexion.php");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=alumnos.xls");

$sql = "SELECT * FROM alumnos";
$resultado = mysqli_query($conexion, $sql);

echo "ID\tNombre\tApellido\tDireccion\tTelefono\tAño\n";

while ($fila = mysqli_fetch_assoc($resultado)) {
    echo $fila['id'] . "\t" .
         $fila['nombre_alumno'] . "\t" .
         $fila['apellido_alumno'] . "\t" .
         $fila['direccion_alumno'] . "\t" .
         $fila['telefono_alumno'] . "\t" .
         $fila['anio_escolar'] . "\n";
}
?>