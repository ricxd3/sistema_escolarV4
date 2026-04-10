<!DOCTYPE html>
<html>
<head>

<title>Nuevo Alumno</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="estilos.css">

</head>

<h2>Registrar Alumno</h2>

<form action="guardar_alumno.php" method="POST" enctype="multipart/form-data">

<input type="text" name="nombre" class="form-control mb-3" placeholder="Nombre Alumno" required>

<input type="text" name="apellido" class="form-control mb-3" placeholder="Apellido Alumno" required>

<input type="text" name="direccion" class="form-control mb-3" placeholder="Dirección">

<input type="text" name="telefono" class="form-control mb-3" placeholder="Teléfono">

<input type="text" name="anio" class="form-control mb-3" placeholder="Año Escolar">

<input type="text" name="asignatura" class="form-control mb-3" placeholder="Asignatura">

<input type="file" name="foto" class="form-control mb-3" required>

<button class="btn btn-primary">Guardar</button>

</form>

</body>
</html>