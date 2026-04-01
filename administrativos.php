<?php
session_start();
include("conexion.php");

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['agregar'])){
    $nombre = $_POST['nombre'];
    $cargo = $_POST['cargo'];

    mysqli_query($conexion, "INSERT INTO administrativos (nombre, cargo) VALUES ('$nombre','$cargo')");
    header("Location: administrativos.php");
}

if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    mysqli_query($conexion, "DELETE FROM administrativos WHERE id=$id");
    header("Location: administrativos.php");
}

if(isset($_POST['actualizar'])){
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $cargo = $_POST['cargo'];

    mysqli_query($conexion, "UPDATE administrativos SET nombre='$nombre', cargo='$cargo' WHERE id=$id");
    header("Location: administrativos.php");
}

$editar = null;
if(isset($_GET['editar'])){
    $id = $_GET['editar'];
    $resultado = mysqli_query($conexion, "SELECT * FROM administrativos WHERE id=$id");
    $editar = mysqli_fetch_assoc($resultado);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Administrativos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container mt-5">

<h2 class="text-white">Gestión de Administrativos</h2>

<a href="dashboard.php" class="btn btn-secondary mb-3">Volver</a>

<div class="card mb-4">
<div class="card-body">

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $editar['id'] ?? ''; ?>">

    <div class="row">
        <div class="col">
            <input type="text" name="nombre" class="form-control"
            placeholder="Nombre"
            value="<?php echo $editar['nombre'] ?? ''; ?>" required>
        </div>

        <div class="col">
            <input type="text" name="cargo" class="form-control"
            placeholder="Cargo"
            value="<?php echo $editar['cargo'] ?? ''; ?>" required>
        </div>

        <div class="col">
            <?php if($editar){ ?>
                <button type="submit" name="actualizar" class="btn btn-warning">Actualizar</button>
                <a href="administrativos.php" class="btn btn-secondary">Cancelar</a>
            <?php } else { ?>
                <button type="submit" name="agregar" class="btn btn-success">Agregar</button>
            <?php } ?>
        </div>
    </div>
</form>

</div>
</div>

<table class="table table-bordered text-center">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Cargo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>

    <?php
    $resultado = mysqli_query($conexion, "SELECT * FROM administrativos");

    while($fila = mysqli_fetch_assoc($resultado)){
    ?>
        <tr>
            <td><?php echo $fila['id']; ?></td>
            <td><?php echo $fila['nombre']; ?></td>
            <td><?php echo $fila['cargo']; ?></td>
            <td>
                <a href="administrativos.php?editar=<?php echo $fila['id']; ?>" class="btn btn-primary btn-sm">Editar</a>
                <a href="administrativos.php?eliminar=<?php echo $fila['id']; ?>" class="btn btn-danger btn-sm">Eliminar</a>
            </td>
        </tr>
    <?php } ?>

    </tbody>
</table>

</div>

</body>
</html>