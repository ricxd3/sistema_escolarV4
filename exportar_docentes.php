<?php
include("conexion.php");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=docentes.xls");

$sql = "SELECT * FROM docentes";
$resultado = mysqli_query($conexion, $sql);

// Encabezados
echo "ID\tNombre\tCarrera\tAsignatura\tTelefono\tCorreo\n";

// Datos
while ($fila = mysqli_fetch_assoc($resultado)) {
    echo $fila['id'] . "\t" .
         $fila['nombre_docente'] . "\t" .
         $fila['carrera_docente'] . "\t" .
         $fila['asignatura'] . "\t" .
         $fila['telefono_docente'] . "\t" .
         $fila['correo_docente'] . "\n";
}
?>