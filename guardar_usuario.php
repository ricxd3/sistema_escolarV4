<?php
session_start();
include("conexion.php");

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$correo_sesion = $_SESSION['usuario'];

$stmt = $conexion->prepare("SELECT tipo_usuario FROM usuarios WHERE correo=?");
$stmt->bind_param("s", $correo_sesion);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows == 0){
    header("Location: dashboard_usuario.php");
    exit();
}

$user = $res->fetch_assoc();

if($user['tipo_usuario'] != 'Administrador'){
    header("Location: dashboard_usuario.php");
    exit();
}

if(
    empty($_POST['nombre']) ||
    empty($_POST['apellido']) ||
    empty($_POST['tipo_usuario']) ||
    empty($_POST['correo']) ||
    empty($_POST['password'])
){
    die("Todos los campos son obligatorios");
}

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$tipo = $_POST['tipo_usuario'];
$correo = $_POST['correo'];
$password = $_POST['password'];

if(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
    die("Correo inválido");
}

if($tipo != "Administrador" && $tipo != "Usuario"){
    die("Tipo de usuario inválido");
}

$stmt = $conexion->prepare("SELECT id FROM usuarios WHERE correo=?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if($resultado->num_rows > 0){
    die("El correo ya está registrado");
}

$password_segura = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conexion->prepare("INSERT INTO usuarios(nombre,apellido,tipo_usuario,correo,password) VALUES(?,?,?,?,?)");
$stmt->bind_param("sssss", $nombre, $apellido, $tipo, $correo, $password_segura);

if($stmt->execute()){
    header("Location: usuarios.php");
    exit();
} else {
    echo "Error al guardar usuario";
}
?>