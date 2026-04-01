<?php
include("conexion.php");

if(isset($_POST['nombre'])){

    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $tipo_usuario = $_POST['tipo_usuario'];
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    // 🔐 Encriptar contraseña
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // 💾 Insertar en la base de datos
    $sql = "INSERT INTO usuarios (nombre, apellido, tipo_usuario, correo, password) 
            VALUES ('$nombre', '$apellido', '$tipo_usuario', '$correo', '$password_hash')";

    if(mysqli_query($conexion, $sql)){
        header("Location: usuarios.php");
        exit();
    } else {
        $error = "Error al registrar usuario";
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