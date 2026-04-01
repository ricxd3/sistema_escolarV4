<?php
include("conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM docentes WHERE id = $id";
$resultado = mysqli_query($conexion, $sql);
$fila = mysqli_fetch_assoc($resultado);

function volverDocentes(){
    header("Location: docentes.php");
    exit();
}

if(isset($_POST['actualizar'])){

    $nombre = $_POST['nombre'];
    $carrera = $_POST['carrera'];
    $asignatura = $_POST['asignatura'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];

    $update = "UPDATE docentes SET 
        nombre_docente='$nombre',
        carrera_docente='$carrera',
        asignatura='$asignatura',
        telefono_docente='$telefono',
        correo_docente='$correo'
        WHERE id=$id";

    mysqli_query($conexion, $update);

    volverDocentes();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Editar Docente</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="estilos.css">
</head>

<body class="container mt-5">

<h2>Editar Docente</h2>

<form method="POST">

<input type="text" name="nombre" class="form-control mb-2"
value="<?php echo $fila['nombre_docente']; ?>">

<input type="text" name="carrera" class="form-control mb-2"
value="<?php echo $fila['carrera_docente']; ?>">

<input type="text" name="asignatura" class="form-control mb-2"
value="<?php echo $fila['asignatura']; ?>">

<input type="text" name="telefono" class="form-control mb-2"
value="<?php echo $fila['telefono_docente']; ?>">

<input type="email" name="correo" class="form-control mb-2"
value="<?php echo $fila['correo_docente']; ?>">

<button type="submit" name="actualizar" class="btn btn-primary">
Guardar Cambios
</button>

<a href="docentes.php" class="btn btn-secondary">Volver</a>

</form>

</body>
</html>