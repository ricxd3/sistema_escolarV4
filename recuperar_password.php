<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/PHPMailer.php';
require 'src/SMTP.php';
require 'src/Exception.php';

include("conexion.php");

$mensaje = "";

if(isset($_POST['correo'])){

    $correo = $_POST['correo'];

    $sql = "SELECT * FROM usuarios WHERE correo='$correo'";
    $resultado = mysqli_query($conexion, $sql);

    if(mysqli_num_rows($resultado) > 0){

        $nueva_password = rand(1000,9999);

        $update = "UPDATE usuarios SET password='$nueva_password' WHERE correo='$correo'";
        mysqli_query($conexion, $update);

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'pruebast840@gmail.com';
            $mail->Password = 'khiu iqxi chcw kjbm';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('TU_CORREO@gmail.com', 'Sistema Escolar');
            $mail->addAddress($correo);

            $mail->isHTML(true);
            $mail->Subject = 'Recuperar contraseña';
            $mail->Body = "Tu nueva contraseña es: <b>$nueva_password</b>";

            $mail->send();

            $mensaje = "Se envió una nueva contraseña a tu correo";

        } catch (Exception $e) {
            $mensaje = "Error al enviar correo: {$mail->ErrorInfo}";
        }

    } else {
        $mensaje = "Correo no encontrado";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Recuperar contraseña</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="estilos.css">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card shadow">
<div class="card-body">

<h3>Recuperar contraseña</h3>

<?php if($mensaje != "") echo "<div class='alert alert-info'>$mensaje</div>"; ?>

<form method="POST">
<input type="email" name="correo" class="form-control mb-3" placeholder="Ingresa tu correo" required>
<button class="btn btn-primary">Recuperar</button>
</form>

</div>
</div>

</div>
</div>
</div>

</body>
</html>

