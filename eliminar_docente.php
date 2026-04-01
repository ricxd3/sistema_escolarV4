<?php
include("conexion.php");

function volverDocentes(){
    header("Location: docentes.php");
    exit();
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']);

    $sql = "DELETE FROM docentes WHERE id = $id";
    mysqli_query($conexion, $sql);
}

volverDocentes();
?>