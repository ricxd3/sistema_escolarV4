<?php
include("conexion.php");

// Verificar si llega el ID
if(isset($_GET['id'])){

    $id = $_GET['id'];

    // Eliminar alumno
    $sql = "DELETE FROM alumnos WHERE id = $id";
    mysqli_query($conexion, $sql);

}

// Redirigir de vuelta
header("Location: alumnos.php");
?>