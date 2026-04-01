<?php
include("conexion.php");

$sql = "SELECT * FROM usuarios";
$resultado = mysqli_query($conexion,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Usuarios</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="estilos.css">

</head>

<body>

<h2>Gestion de Usuarios</h2>

<a href="nuevo_usuario.php" class="btn btn-success mb-3">Nuevo Usuario</a>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Apellido</th>
<th>Tipo Usuario</th>
<th>Correo</th>
<th>Acciones</th>
</tr>

<?php while($fila=mysqli_fetch_array($resultado)){ ?>

<tr>
<td><?php echo $fila['id']; ?></td>
<td><?php echo $fila['nombre']; ?></td>
<td><?php echo $fila['apellido']; ?></td>
<td><?php echo $fila['tipo_usuario']; ?></td>
<td><?php echo $fila['correo']; ?></td>

<td>
<a href="editar_usuario.php?id=<?php echo $fila['id']; ?>" class="btn btn-warning btn-sm">Editar</a>

<a href="eliminar_usuario.php?id=<?php echo $fila['id']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>

