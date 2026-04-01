<?php
include("conexion.php");

$sql="SELECT * FROM docentes";
$resultado=mysqli_query($conexion,$sql);
?>

<!DOCTYPE html>
<html>
<head>

<title>Lista Docentes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="estilos.css">

</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-body">

            <h2 class="text-center mb-4">Lista de Docentes</h2>

            <!-- BOTÓN EXPORTAR -->
            <div class="text-end mb-3">
                <a href="exportar_docentes.php" class="btn btn-success">
                    Exportar a Excel
                </a>
            </div>

            <table class="table table-bordered table-hover table-striped text-center align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Carrera</th>
                        <th>Asignatura</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                    </tr>
                </thead>

                <tbody>
                <?php while($fila=mysqli_fetch_array($resultado)){ ?>
                    <tr>
                        <td><?php echo $fila['id']; ?></td>
                        <td><?php echo $fila['nombre_docente']; ?></td>
                        <td><?php echo $fila['carrera_docente']; ?></td>
                        <td><?php echo $fila['asignatura']; ?></td>
                        <td><?php echo $fila['telefono_docente']; ?></td>
                        <td><?php echo $fila['correo_docente']; ?></td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>