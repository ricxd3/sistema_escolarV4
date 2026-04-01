<?php 
session_start();
include("conexion.php");

// 🔴 MOSTRAR ERRORES (IMPORTANTE)
error_reporting(E_ALL);
ini_set('display_errors', 1);

$error = "";

if(isset($_POST['correo'])){

    $correo = $_POST['correo'];
    $password = $_POST['password'];

    // 🔍 BUSCAR EN USUARIOS
    $sql = "SELECT * FROM usuarios WHERE correo='$correo'";
    $resultado = mysqli_query($conexion, $sql);

    if($resultado && mysqli_num_rows($resultado) > 0){

        $usuario = mysqli_fetch_assoc($resultado);

        if(password_verify($password, $usuario['password'])){

            $_SESSION['usuario'] = $correo;
if(isset($usuario['tipo_usuario']) && $usuario['tipo_usuario'] == 'Administrador'){
    header("Location: dashboard.php");
} else {
    header("Location: dashboard_usuario.php");
}
exit();

        } else {
            $error = "Contraseña incorrecta";
        }

    } else {

        // 🔍 BUSCAR EN DOCENTES (SIN PASSWORD)
        $sql = "SELECT * FROM docentes WHERE correo_docente='$correo'";
        $resultado = mysqli_query($conexion, $sql);

        if($resultado && mysqli_num_rows($resultado) > 0){

            $_SESSION['usuario'] = $correo;
            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Correo no encontrado";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="estilos.css">

</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">
<div class="card shadow">
<div class="card-body">

<h3>Iniciar de Sesión</h3>

<?php if(!empty($error)){ echo "<div class='alert alert-danger'>$error</div>"; } ?>

<form method="POST">

<input type="email" name="correo" class="form-control mb-3" placeholder="Correo" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Contraseña" required>

<button class="btn btn-success w-100">Ingresar</button>

<br><br>

<a href="recuperar_password.php">¿Olvidaste tu contraseña?</a>

</form>

</div>
</div>
</div>
</div>
</div>

</body>
</html>