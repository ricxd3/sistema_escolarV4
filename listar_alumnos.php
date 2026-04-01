<?php
include("conexion.php");

$sql="SELECT * FROM alumnos";
$resultado=mysqli_query($conexion,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Lista Alumnos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="estilos.css">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-body">

            <h2 class="text-center mb-4">Lista de Alumnos</h2>

            <!-- BOTÓN EXPORTAR CORREGIDO -->
            <div class="text-end mb-3">
                <a href="exportar_excel.php" class="btn btn-success">
                    Exportar a Excel
                </a>
            </div>

            <table class="table table-bordered table-hover table-striped text-center align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Dirección</th>
                        <th>Teléfono</th>
                        <th>Año</th>
                    </tr>
                </thead>

                <tbody>
                <?php while($fila=mysqli_fetch_array($resultado)){ ?>
                    <tr>
                        <td><?php echo $fila['id']; ?></td>
                        <td><?php echo $fila['nombre_alumno']; ?></td>
                        <td><?php echo $fila['apellido_alumno']; ?></td>
                        <td><?php echo $fila['direccion_alumno']; ?></td>
                        <td><?php echo $fila['telefono_alumno']; ?></td>
                        <td><?php echo $fila['anio_escolar']; ?></td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>