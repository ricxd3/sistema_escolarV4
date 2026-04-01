<?php
include("conexion.php");

$sql = "SELECT asignatura, COUNT(*) as cantidad 
        FROM alumnos 
        GROUP BY asignatura";

$resultado = mysqli_query($conexion, $sql);

$asignaturas = [];
$cantidades = [];

while($fila = mysqli_fetch_assoc($resultado)){
    $asignaturas[] = $fila['asignatura'];
    $cantidades[] = $fila['cantidad'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Gráfico por Asignatura</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="estilos.css"> 

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
</head>

<body class="bg-light">

<div class="container mt-5">

<h2 class="text-white">Alumnos por Asignatura</h2>

<canvas id="miGrafico"></canvas>

</div>

<script>
let asignaturas = <?php echo json_encode($asignaturas); ?>;
let cantidades = <?php echo json_encode($cantidades); ?>;

const ctx = document.getElementById('miGrafico').getContext('2d');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: asignaturas,
        datasets: [{
            label: 'Cantidad de Alumnos',
            data: cantidades,
            borderWidth: 1,
            barThickness: 50,
            maxBarThickness: 60,
            backgroundColor: [
                '#FF6384',
                '#36A2EB',
                '#FFCE56',
                '#4BC0C0',
                '#9966FF',
                '#FF9F40'
            ]
        }]
    },
    options: {
        plugins: {
            legend: {
                labels: {
                    color: '#ffffff'
                }
            },
            datalabels: {
                color: '#ffffff',
                anchor: 'end',
                align: 'top',
                formatter: function(value, context) {
                    let total = context.chart.data.datasets[0].data.reduce((a, b) => Number(a) + Number(b), 0);
                    let porcentaje = (Number(value) / total * 100).toFixed(1);
                    return value + ' (' + porcentaje + '%)';
                }
            }
        },
        scales: {
            x: {
                ticks: {
                    color: '#ffffff'
                },
                grid: {
                    color: 'rgba(255,255,255,0.1)'
                }
            },
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#ffffff'
                },
                grid: {
                    color: 'rgba(255,255,255,0.1)'
                }
            }
        }
    },
    plugins: [ChartDataLabels]
});
</script>

</body>
</html>