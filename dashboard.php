<?php
session_start();
include("conexion.php");

if(!isset($_SESSION['usuario'])){
    header("Location:login.php");
    exit();
}

$correo = $_SESSION['usuario'];

$sql = "SELECT * FROM usuarios WHERE correo='$correo'";
$resultado = mysqli_query($conexion, $sql);

if($resultado && mysqli_num_rows($resultado) > 0){

    $usuario = mysqli_fetch_assoc($resultado);

    if($usuario['tipo_usuario'] != 'Administrador'){
        header("Location:dashboard_usuario.php");
        exit();
    }

} else {
    header("Location:dashboard_usuario.php");
    exit();
}
?>

<!DOCTYPE html>

<html>
<head>

<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="estilos.css"> 

</head>

<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container">

<span class="navbar-brand">Sistema Escolar</span>

<a href="logout.php" class="btn btn-danger">Cerrar Sesion</a>

</div>
</nav>

<div class="container mt-5">

<div class="row">

<div class="col-md-3">
<div class="card shadow text-center">
<div class="card-body">

<h5>Alumnos</h5>
<a href="alumnos.php" class="btn btn-primary">administrar</a>

</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow text-center">
<div class="card-body">

<h5>Docentes</h5>
<a href="docentes.php" class="btn btn-primary">administrar</a>

</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow text-center">
<div class="card-body">

<h5>Usuarios</h5>
<a href="usuarios.php" class="btn btn-primary">administrar</a>

</div>
</div>
</div>

</div>

<div class="row mt-4">

<div class="col-md-3">
<div class="card shadow text-center">
<div class="card-body">

<h5>Notas</h5>
<a href="notas.php" class="btn btn-primary">administrar</a>

</div>
</div>
</div>

<div class="col-md-3">
<div class="card shadow text-center">
<div class="card-body">

<h5>Administrativos</h5>
<a href="administrativos.php" class="btn btn-primary">administrar</a>

</div>
</div>
</div>

</div>

</div>

</body>
</html>