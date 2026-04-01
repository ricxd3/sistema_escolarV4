<?php
include("conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM usuarios WHERE id = $id";
$resultado = mysqli_query($conexion, $sql);
$fila = mysqli_fetch_assoc($resultado);

function volverUsuarios(){
    header("Location: usuarios.php");
    exit();
}

if(isset($_POST['actualizar'])){

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $tipo = $_POST['tipo'];
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $update = "UPDATE usuarios SET 
        nombre='$nombre',
        apellido='$apellido',
        tipo_usuario='$tipo',
        correo='$correo',
        password='$password'
        WHERE id=$id";

    mysqli_query($conexion, $update);

    volverUsuarios();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Editar Usuario</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="estilos.css">
</head>

<body class="container mt-5">

<h2>Editar Usuario</h2>

<form method="POST">

<input type="text" name="nombre" class="form-control mb-2"
value="<?php echo $fila['nombre']; ?>">

<input type="text" name="apellido" class="form-control mb-2"
value="<?php echo $fila['apellido']; ?>">

<input type="text" name="tipo" class="form-control mb-2"
value="<?php echo $fila['tipo_usuario']; ?>">

<input type="email" name="correo" class="form-control mb-2"
value="<?php echo $fila['correo']; ?>">

<input type="text" name="password" class="form-control mb-2"
value="<?php echo $fila['password']; ?>">

<button type="submit" name="actualizar" class="btn btn-primary">
Guardar Cambios
</button>

<a href="usuarios.php" class="btn btn-secondary">Volver</a>

</form>

</body>
</html>