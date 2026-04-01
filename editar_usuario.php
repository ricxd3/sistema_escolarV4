<?php
session_start();
include("conexion.php");

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$correo = $_SESSION['usuario'];

$stmt = $conexion->prepare("SELECT tipo_usuario FROM usuarios WHERE correo=?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows == 0){
    header("Location: dashboard_usuario.php");
    exit();
}

$user = $res->fetch_assoc();

if($user['tipo_usuario'] != 'Administrador'){
    header("Location: dashboard_usuario.php");
    exit();
}

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("ID inválido");
}

$id = $_GET['id'];

$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$fila = $resultado->fetch_assoc();

if(!$fila){
    die("Usuario no encontrado");
}

if(isset($_POST['actualizar'])){

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $tipo = $_POST['tipo'];
    $correo_nuevo = $_POST['correo'];
    $password = $_POST['password'];

    if(!empty($password)){
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conexion->prepare("UPDATE usuarios SET nombre=?, apellido=?, tipo_usuario=?, correo=?, password=? WHERE id=?");
        $stmt->bind_param("sssssi", $nombre, $apellido, $tipo, $correo_nuevo, $password_hash, $id);

    } else {
        $stmt = $conexion->prepare("UPDATE usuarios SET nombre=?, apellido=?, tipo_usuario=?, correo=? WHERE id=?");
        $stmt->bind_param("ssssi", $nombre, $apellido, $tipo, $correo_nuevo, $id);
    }

    $stmt->execute();

    header("Location: usuarios.php");
    exit();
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
value="<?php echo htmlspecialchars($fila['nombre']); ?>">

<input type="text" name="apellido" class="form-control mb-2"
value="<?php echo htmlspecialchars($fila['apellido']); ?>">

<input type="text" name="tipo" class="form-control mb-2"
value="<?php echo htmlspecialchars($fila['tipo_usuario']); ?>">

<input type="email" name="correo" class="form-control mb-2"
value="<?php echo htmlspecialchars($fila['correo']); ?>">

<input type="password" name="password" class="form-control mb-2"
placeholder="Nueva contraseña (opcional)">

<button type="submit" name="actualizar" class="btn btn-primary">
Guardar Cambios
</button>

<a href="usuarios.php" class="btn btn-secondary">Volver</a>

</form>

</body>
</html>