<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<link rel="stylesheet" href="estilos.css">
<head>
<meta charset="UTF-8">
<title>Dashboard Usuario</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
}

/* 🔷 BARRA SUPERIOR */
.topbar {
    width: 100%;
    height: 60px;
    background: #333;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 15px;
}

/* BOTÓN ☰ */
.menu-btn {
    font-size: 28px;
    cursor: pointer;
    color: white;
    background: none;
    border: none;
}

/* CERRAR SESIÓN */
.logout-btn {
    color: white;
    text-decoration: none;
    background: #e74c3c;
    padding: 8px 15px;
    border-radius: 5px;
}

/* SIDEBAR */
.sidebar {
    height: 100%;
    width: 0;
    position: fixed;
    top: 0;
    left: 0;
    background-color: #222;
    overflow-x: hidden;
    transition: 0.3s;
    padding-top: 60px;
}

.sidebar a {
    padding: 15px 20px;
    text-decoration: none;
    font-size: 18px;
    color: white;
    display: block;
}

.sidebar a:hover {
    background-color: #575757;
}

.close-btn {
    position: absolute;
    top: 10px;
    right: 20px;
    font-size: 30px;
}

/* CONTENIDO */
.main {
    padding: 20px;
}

/* TARJETAS */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.card {
    background: #f4f4f4;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    text-decoration: none;
    color: inherit;
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.05);
    background: #eaeaea;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.card h3 {
    margin: 0;
    font-size: 20px;
}
</style>

</head>
<body>

<!-- 🔷 TOPBAR -->
<div class="topbar">
    <button class="menu-btn" onclick="abrirMenu()">☰</button>
    <a href="logout.php" class="logout-btn">Cerrar sesión</a>
</div>

<!-- 🔷 SIDEBAR -->
<div id="menu" class="sidebar">
    <a href="javascript:void(0)" class="close-btn" onclick="cerrarMenu()">×</a>

    <!-- 🔥 SOLO FUNCIONES DE USUARIO -->
    <a href="listar_alumnos.php">Alumnos</a>
    <a href="listar_docentes.php">Docentes</a>
    <a href="grafico_asignaturas.php">Gráfica Asignaturas</a>
</div>

<!-- 🔷 CONTENIDO -->
<div class="main">
    <h1>Bienvenido</h1>
    <p>Has iniciado sesión correctamente.</p>

    <div class="cards">

        <a href="listar_alumnos.php" class="card">
            <h3>Alumnos</h3>
        </a>

        <a href="listar_docentes.php" class="card">
            <h3>Docentes</h3>
        </a>

        <a href="grafico_asignaturas.php" class="card">
            <h3>Gráfica Asignaturas</h3>
        </a>

    </div>
</div>

<script>
function abrirMenu() {
    document.getElementById("menu").style.width = "250px";
}

function cerrarMenu() {
    document.getElementById("menu").style.width = "0";
}
</script>

</body>
</html>