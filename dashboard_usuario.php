<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location:login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Usuario</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="estilos.css"> 

</head>

<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container">

<span class="navbar-brand">Sistema Escolar</span>

<a href="logout.php" class="btn btn-danger">Cerrar Sesión</a>

</div>
</nav>

<div class="container mt-5">

<div class="row">

<div class="col-md-12">
<div class="card shadow text-center">
<div class="card-body">

<h4>Bienvenido</h4>
<p>Has iniciado sesión correctamente.</p>

<div class="mt-4">

    <a href="listar_alumnos.php" class="btn btn-primary m-2">
        Alumnos
    </a>

    <a href="listar_docentes.php" class="btn btn-success m-2">
        Docentes
    </a>

    <a href="grafico_asignaturas.php" class="btn btn-warning m-2">
        Gráfica Asignatura
    </a>

</div>

</div>
</div>
</div>

</div>

</div>

</body>
</html>