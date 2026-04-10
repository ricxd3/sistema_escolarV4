<?php
include("conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM alumnos WHERE id = $id";
$resultado = mysqli_query($conexion, $sql);
$fila = mysqli_fetch_assoc($resultado);

if(isset($_POST['actualizar'])){
    
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $direccion = $_POST['direccion'];
    $telefono = $_POST['telefono'];
    $anio = $_POST['anio'];
    $asignatura = $_POST['asignatura'];

    $rutaFoto = $fila['foto'];

    if(!empty($_FILES['foto']['name'])){
        $nombreFoto = time() . "_" . $_FILES['foto']['name'];
        $rutaTemp = $_FILES['foto']['tmp_name'];
        $nuevaRuta = "fotos/" . $nombreFoto;

        if(file_exists($rutaFoto)){
            unlink($rutaFoto);
        }

        move_uploaded_file($rutaTemp, $nuevaRuta);

        $rutaFoto = $nuevaRuta;
    }

    $update = "UPDATE alumnos SET 
        nombre_alumno='$nombre',
        apellido_alumno='$apellido',
        direccion_alumno='$direccion',
        telefono_alumno='$telefono',
        anio_escolar='$anio',
        asignatura='$asignatura',
        foto='$rutaFoto'
        WHERE id=$id";

    mysqli_query($conexion, $update);

    header("Location: alumnos.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Editar Alumno</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="estilos.css">
</head>

<h2>Editar Alumno</h2>

<form method="POST" enctype="multipart/form-data">

    <input type="text" name="nombre" class="form-control mb-2" 
    value="<?php echo $fila['nombre_alumno']; ?>" placeholder="Nombre">

    <input type="text" name="apellido" class="form-control mb-2" 
    value="<?php echo $fila['apellido_alumno']; ?>" placeholder="Apellido">

    <input type="text" name="direccion" class="form-control mb-2" 
    value="<?php echo $fila['direccion_alumno']; ?>" placeholder="Dirección">

    <input type="text" name="telefono" class="form-control mb-2" 
    value="<?php echo $fila['telefono_alumno']; ?>" placeholder="Teléfono">

    <input type="text" name="anio" class="form-control mb-2" 
    value="<?php echo $fila['anio_escolar']; ?>" placeholder="Año Escolar">

    <input type="text" name="asignatura" class="form-control mb-2" 
    value="<?php echo $fila['asignatura']; ?>" placeholder="Asignatura">

    <p>Foto actual:</p>
    <img src="<?php echo $fila['foto']; ?>" width="80" height="80" style="border-radius:50%; object-fit:cover;" class="mb-2">

    <input type="file" name="foto" class="form-control mb-3">

    <button type="submit" name="actualizar" class="btn btn-primary">
        Guardar Cambios
    </button>

    <a href="alumnos.php" class="btn btn-secondary">Volver</a>

</form>

</body>
</html>