<?php
session_start();
include("conexion.php");

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['agregar'])){
    $alumno = $_POST['alumno'];
    $materia = $_POST['materia'];
    $nota = $_POST['nota'];

    mysqli_query($conexion, "INSERT INTO notas (alumno, materia, nota) VALUES ('$alumno','$materia','$nota')");
    header("Location: notas.php");
}

if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    mysqli_query($conexion, "DELETE FROM notas WHERE id=$id");
    header("Location: notas.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Notas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container mt-5">

<h2 class="text-white">Gestión de Notas</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">Volver</a>

<div class="card mb-4">
<div class="card-body">

<form method="POST">
    <div class="row">
        <div class="col">
            <input type="text" name="alumno" class="form-control" placeholder="Alumno" required>
        </div>

        <div class="col">
            <input type="text" name="materia" class="form-control" placeholder="Materia" required>
        </div>

        <div class="col">
            <input type="number" step="0.1" name="nota" class="form-control" placeholder="Nota" required>
        </div>

        <div class="col">
            <button type="submit" name="agregar" class="btn btn-success">Agregar</button>
        </div>
    </div>
</form>

</div>
</div>

<table class="table table-bordered text-center">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Alumno</th>
            <th>Materia</th>
            <th>Nota</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

    <?php
    $resultado = mysqli_query($conexion, "SELECT * FROM notas");

    while($fila = mysqli_fetch_assoc($resultado)){
    ?>
        <tr>
            <td><?php echo $fila['id']; ?></td>
            <td><?php echo $fila['alumno']; ?></td>
            <td><?php echo $fila['materia']; ?></td>
            <td><?php echo $fila['nota']; ?></td>
            <td>
                <a href="notas.php?eliminar=<?php echo $fila['id']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
            </td>
        </tr>
    <?php } ?>

    </tbody>
</table>

</div>

</body>
</html>