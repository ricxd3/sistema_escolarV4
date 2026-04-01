<?php
session_start();
include("conexion.php");

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$correo = $_SESSION['usuario'];

$sql = "SELECT tipo_usuario FROM usuarios WHERE correo = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if($resultado->num_rows == 0){
    header("Location: dashboard_usuario.php");
    exit();
}

$usuario = $resultado->fetch_assoc();

if($usuario['tipo_usuario'] != 'Administrador'){
    header("Location: dashboard_usuario.php");
    exit();
}

if(isset($_GET['id'])){

    $id = $_GET['id'];

    if(!is_numeric($id)){
        die("ID inválido");
    }

    $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        header("Location: usuarios.php");
        exit();
    } else {
        echo "Error al eliminar";
    }
}
?>