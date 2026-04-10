<?php
include("conexion.php");

$buscar = "";

if(isset($_GET['buscar'])){
    $buscar = trim(mysqli_real_escape_string($conexion, $_GET['buscar']));

    $sql = "SELECT * FROM alumnos 
            WHERE TRIM(nombre_alumno) LIKE '%$buscar%' 
            OR TRIM(apellido_alumno) LIKE '%$buscar%'";
} else {
    $sql = "SELECT * FROM alumnos";
}

$resultado = mysqli_query($conexion,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Alumnos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="estilos.css">

</head>

<h2>Gestión de Alumnos</h2>

<a href="nuevo_alumno.php" class="btn btn-success mb-3">Nuevo Alumno</a>

<a href="exportar_excel.php" class="btn btn-primary mb-3">Exportar a Excel</a>

<a href="grafico_asignaturas.php" class="btn btn-info mb-3">Ver gráfico de asignaturas</a>

<form method="GET" class="mb-3">
    <input 
        type="text" 
        name="buscar" 
        class="form-control" 
        placeholder="Buscar alumno..." 
        value="<?php echo $buscar; ?>">
</form>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Apellido</th>
<th>Dirección</th>
<th>Teléfono</th>
<th>Año</th>
<th>Foto</th>
<th>Acciones</th>
</tr>

<?php while($fila=mysqli_fetch_array($resultado)){ ?>

<tr>
    <td><?php echo $fila['id'];?></td>
    <td><?php echo $fila['nombre_alumno'];?></td>
    <td><?php echo $fila['apellido_alumno'];?></td>
    <td><?php echo $fila['direccion_alumno'];?></td>
    <td><?php echo $fila['telefono_alumno'];?></td>
    <td><?php echo $fila['anio_escolar'];?></td>

    <td>
        <img src="<?php echo $fila['foto']; ?>" width="60" height="60">
    </td>

    <td>
        <a href="editar_alumno.php?id=<?php echo $fila['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
        <a href="eliminar_alumno.php?id=<?php echo $fila['id']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
    </td>
</tr>

<?php } ?>

</table>

</body>
</html>