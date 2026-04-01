<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>

<title>Sistema Escolar</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="estilos.css">

</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">

<div class="card shadow p-4 text-center" style="width: 350px;">

<img src="logo/logo.png" alt="Logo" class="mb-3 shadow d-block mx-auto" style="width:240px; height:auto;">

<h1 class="mb-4">Sistema Escolar</h1>
<p class="text-muted">Panel de Acceso</p>

<div class="mt-3">
    <a href="login.php" class="btn btn-primary me-2">Iniciar Sesión</a>
    <a href="registro_usuario.php" class="btn btn-success">Registrar Usuario</a>
</div>

</div>

</div>

</body>
</html>