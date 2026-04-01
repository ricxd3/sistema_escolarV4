<?php
session_start();
include("conexion.php");

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$correo_sesion = $_SESSION['usuario'];

$stmt = $conexion->prepare("SELECT tipo_usuario FROM usuarios WHERE correo=?");
$stmt->bind_param("s", $correo_sesion);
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

if(isset($_POST['nombre'])){

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $tipo_usuario = $_POST['tipo_usuario'];
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    if(empty($nombre) || empty($apellido) || empty($correo) || empty($password)){
        $error = "Todos los campos son obligatorios";
    } 
    elseif(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
        $error = "Correo inválido";
    }
    elseif($tipo_usuario != "Administrador"){
        $error = "Tipo de usuario inválido";
    } 
    else {

        $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE correo=?");
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if($resultado->num_rows > 0){
            $error = "El correo ya está registrado";
        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, apellido, tipo_usuario, correo, password) VALUES (?,?,?,?,?)");
            $stmt->bind_param("sssss", $nombre, $apellido, $tipo_usuario, $correo, $password_hash);

            if($stmt->execute()){
                header("Location: usuarios.php");
                exit();
            } else {
                $error = "Error al registrar usuario";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Nuevo Usuario</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="estilos.css">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow">
<div class="card-body">

<h3>Registrar Nuevo Usuario</h3>

<?php if(isset($error)){ echo "<div class='alert alert-danger'>$error</div>"; } ?>

<form method="POST">

<input type="text" name="nombre" class="form-control mb-3" placeholder="Nombre" required>

<input type="text" name="apellido" class="form-control mb-3" placeholder="Apellido" required>

<select name="tipo_usuario" class="form-control mb-3" required>
    <option value="">Seleccione tipo de usuario</option>
    <option value="Administrador">Administrador</option>
</select>

<input type="email" name="correo" class="form-control mb-3" placeholder="Correo" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Contraseña" required>

<button class="btn btn-success w-100">Guardar Usuario</button>

<br><br>

<a href="usuarios.php" class="btn btn-secondary w-100">Volver</a>

</form>

</div>
</div>

</div>
</div>
</div>

</body>
</html>