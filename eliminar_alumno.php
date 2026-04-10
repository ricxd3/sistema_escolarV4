<?php
include("conexion.php");

if(isset($_GET['id'])){

    $id = $_GET['id'];

    $sql = "SELECT foto FROM alumnos WHERE id = $id";
    $resultado = mysqli_query($conexion, $sql);
    $fila = mysqli_fetch_assoc($resultado);

    if($fila){
        $rutaFoto = $fila['foto'];

        if(file_exists($rutaFoto)){
            unlink($rutaFoto);
        }
    }

    $sql = "DELETE FROM alumnos WHERE id = $id";
    mysqli_query($conexion, $sql);
}

header("Location: alumnos.php");
?>