<?php
include("conexion.php");

$buscar = isset($_GET['buscar']) ? $_GET['buscar'] : '';

$sql = "SELECT * FROM docentes 
        WHERE nombre_docente LIKE '%$buscar%' 
        OR carrera_docente LIKE '%$buscar%' 
        OR asignatura LIKE '%$buscar%' 
        OR telefono_docente LIKE '%$buscar%' 
        OR correo_docente LIKE '%$buscar%'";

$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Docentes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="estilos.css">

</head>

<body>

<h2>Gestion de Docentes</h2>

<a href="nuevo_docente.php" class="btn btn-success mb-3">Nuevo Docente</a>
<a href="exportar_docentes.php" class="btn btn-primary mb-3">Exportar a Excel</a>

<form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="buscar" class="form-control" placeholder="Buscar docente..." value="<?php echo $buscar; ?>">
        <button class="btn btn-dark" type="submit">Buscar</button>
    </div>
</form>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Carrera</th>
<th>Asignatura</th>
<th>Telefono</th>
<th>Correo</th>
<th>Acciones</th>
</tr>

<?php while($fila = mysqli_fetch_array($resultado)){ ?>

<tr>
    <td><?php echo $fila['id']; ?></td>
    <td><?php echo $fila['nombre_docente']; ?></td>
    <td><?php echo $fila['carrera_docente']; ?></td>
    <td><?php echo $fila['asignatura']; ?></td>
    <td><?php echo $fila['telefono_docente']; ?></td>
    <td><?php echo $fila['correo_docente']; ?></td>
    <td>
    <a href="editar_docente.php?id=<?php echo $fila['id']; ?>" class="btn btn-warning btn-sm">Editar</a>

    <a href="eliminar_docente.php?id=<?php echo $fila['id']; ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('¿Seguro que deseas eliminar este docente?')">
       Eliminar
    </a>
</td>
</tr>

<?php } ?>

</table>

</body>
</html>