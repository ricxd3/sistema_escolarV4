<!DOCTYPE html>
<html>
<head>

<title>Registro Usuario</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="estilos.css">

</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">

<div class="card shadow p-4" style="width: 400px;">

<h2 class="text-center mb-3">Registro de Usuario</h2>

<form action="guardar_usuario.php" method="POST">

<input type="text" name="nombre" class="form-control mb-3" placeholder="Nombre">

<input type="text" name="apellido" class="form-control mb-3" placeholder="Apellido">

<select name="tipo_usuario" class="form-control mb-3">
<option>Docente</option>
</select>

<input type="email" name="correo" class="form-control mb-3" placeholder="Correo">

<input type="password" name="password" class="form-control mb-3" placeholder="Contraseña">

<button class="btn btn-primary w-100">Guardar</button>

</form>

</div>

</div>

</body>
</html>