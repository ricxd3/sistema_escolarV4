<?php
session_start();
include("conexion.php");

// 🔒 Verificar sesión
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

// 🔍 Verificar ADMIN
$correo = $_SESSION['usuario'];

$stmt = $conexion->prepare("SELECT tipo_usuario FROM usuarios WHERE correo=?");
$stmt->bind_param("s", $correo);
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

// 📊 CONTADORES
$res = $conexion->query("SELECT COUNT(*) as total FROM usuarios");
$usuarios = $res->fetch_assoc()['total'];

$res = $conexion->query("SELECT COUNT(*) as total FROM docentes");
$docentes = $res->fetch_assoc()['total'];

$res = $conexion->query("SELECT COUNT(*) as total FROM alumnos");
$alumnos = $res->fetch_assoc()['total'];

$res = $conexion->query("SELECT COUNT(*) as total FROM administrativos");
$administrativos = $res->fetch_assoc()['total'];

// 🔥 TOTAL GENERAL
$total = $usuarios + $docentes + $alumnos + $administrativos;
?>

<!DOCTYPE html>
<html lang="es">
<link rel="stylesheet" href="estilos.css">
<head>
<meta charset="UTF-8">
<title>Dashboard Administrador</title>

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
    box-sizing: border-box;
}

/* BOTÓN ☰ */
.menu-btn {
    font-size: 28px;
    cursor: pointer;
    color: white;
    background: none;
    border: none;
}

/* BOTÓN CERRAR SESIÓN */
.logout-btn {
    color: white;
    text-decoration: none;
    background: #e74c3c;
    padding: 8px 15px;
    border-radius: 5px;
    transition: 0.3s;
}

.logout-btn:hover {
    background: #c0392b;
}

/* MENÚ LATERAL */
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

/* LINKS */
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

/* BOTÓN CERRAR MENU */
.sidebar .close-btn {
    position: absolute;
    top: 10px;
    right: 20px;
    font-size: 30px;
}

/* CONTENIDO */
.main {
    padding: 20px;
}

/* 🔥 TARJETAS */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.card {
    background: #f4f4f4;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    text-decoration: none;
    color: inherit;
    transition: 0.3s;
    cursor: pointer;
}

.card:hover {
    transform: scale(1.05);
    background: #eaeaea;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.card h3 {
    margin: 0;
    font-size: 18px;
    color: #555;
}

.card p {
    font-size: 30px;
    margin-top: 10px;
    font-weight: bold;
    color: #333;
}
</style>

</head>
<body>

<!-- 🔷 BARRA SUPERIOR -->
<div class="topbar">
    <button class="menu-btn" onclick="abrirMenu()">☰</button>
    <a href="logout.php" class="logout-btn">Cerrar sesión</a>
</div>

<!-- MENÚ LATERAL -->
<div id="menu" class="sidebar">
    <a href="javascript:void(0)" class="close-btn" onclick="cerrarMenu()">×</a>

    <a href="usuarios.php">Gestión de Usuarios</a>
    <a href="docentes.php">Gestión de Docentes</a>
    <a href="alumnos.php">Gestión de Alumnos</a>
    <a href="notas.php">Gestión de Notas</a>
    <a href="administrativos.php">Administrativos</a>
</div>

<!-- CONTENIDO -->
<div class="main">
    <h1>Panel de Control</h1>

    <div class="cards">

        <a href="usuarios.php" class="card">
            <h3>Total Usuarios</h3>
            <p><?php echo $total; ?></p>
        </a>

        <a href="docentes.php" class="card">
            <h3>Docentes</h3>
            <p><?php echo $docentes; ?></p>
        </a>

        <a href="alumnos.php" class="card">
            <h3>Alumnos</h3>
            <p><?php echo $alumnos; ?></p>
        </a>

        <a href="administrativos.php" class="card">
            <h3>Administrativos</h3>
            <p><?php echo $administrativos; ?></p>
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