<?php
include("conexion.php");

function volverUsuarios(){
    header("Location: usuarios.php");
    exit();
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    $sql = "DELETE FROM usuarios WHERE id = $id";
    mysqli_query($conexion, $sql);
}

volverUsuarios();
?>