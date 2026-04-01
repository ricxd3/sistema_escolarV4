<!DOCTYPE html>
<html>
<head>

<title>Nuevo Docente</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="estilos.css">

</head>

<body>

<h2>Registrar Docente</h2>

<form action="guardar_docente.php" method="POST">

<input type="text" name="nombre" class="form-control mb-3" placeholder="Nombre">

<input type="text" name="carrera" class="form-control mb-3" placeholder="Carrera">

<input type="text" name="asignatura" class="form-control mb-3" placeholder="Asignatura">

<input type="text" name="telefono" class="form-control mb-3" placeholder="Teléfono">

<input type="email" name="correo" class="form-control mb-3" placeholder="Correo">

<input type="text" name="contraseña" class="form-control mb-3" placeholder="contraseña">

<button class="btn btn-primary">Guardar</button>

</form>

</body>
</html>
