<?php
session_start();

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

require("../config/config.php");
include("../includes/BanneryMenu.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel Admin</title>

<style>

body{
    background: linear-gradient(180deg,#0f0825,#1a0f3c);
    font-family: Arial, sans-serif;
    color:white;
    margin:0;
}

.fade-in{
    opacity:0;
    transform:translateY(40px);
    transition: all 0.8s ease;
}

.container{
    max-width:1000px;
    margin:60px auto;
    text-align:center;
}

.grid{
    display:grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap:25px;
    margin-top:40px;
}

.card{
    background:#1a0f3c;
    padding:30px;
    border-radius:20px;
    width:260px;
    cursor:pointer;
    transition: all 0.3s ease;

    box-shadow:0 0 20px rgba(123,79,255,0.2);
}

.card:hover{
    transform:translateY(-10px) scale(1.05);
    box-shadow:0 0 30px rgba(123,79,255,0.6);
}

.card h3{
    margin-bottom:10px;
}

.card a{
    color:white;
    text-decoration:none;
    display:block;
}

.card p{
    color:#ccc;
}

h1{
    font-size:32px;
}

.user-info{
    margin-top:10px;
    color:#bfa8ff;
}

</style>

</head>

<body>

<div class="container fade-in">

<h1>Panel de Administrador 👑</h1>

<p class="user-info">
    Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?>
</p>

<div class="grid">

    <div class="card">
        <a href="listar_usuario.php">
            <h3>👥 Usuarios</h3>
            <p>Gestiona los usuarios registrados</p>
        </a>
    </div>

    <div class="card">
        <a href="crear_usuario.php">
            <h3>➕ Crear Usuario</h3>
            <p>Agregar nuevos usuarios o admins</p>
        </a>
    </div>

    <div class="card">
        <a href="crear_app.php">
            <h3>📱 Apps</h3>
            <p>Agregar nuevas apps aliadas</p>
        </a>
    </div>

    <div class="card">
        <a href="gestionar_apps.php">
            <h3>⚙️ Apps</h3>
            <p>Gestionar apps aliadas</p>
        </a>
    </div>

    <div class="card">
        <a href="crear_web.php">
            <h3>🌐 Webs</h3>
            <p>Agregar páginas web aliadas</p>
        </a>
    </div>

    <div class="card">
        <a href="gestionar_webs.php">
            <h3>⚙️ Webs</h3>
            <p>Gestionar webs aliadas</p>
        </a>
    </div>

    <div class="card">
        <a href="crear_tienda.php">
            <h3>🛒 Tiendas</h3>
            <p>Agregar tiendas aliadas</p>
        </a>
    </div>

    <div class="card">
        <a href="gestionar_tiendas.php">
            <h3>⚙️ Tiendas</h3>
            <p>Gestionar tiendas aliadas</p>
        </a>
    </div>

    <div class="card">
        <a href="../index.php">
            <h3>🏠 Sitio web</h3>
            <p>Volver al inicio público</p>
        </a>
    </div>

</div>

<script>
const el = document.querySelector('.fade-in');

window.addEventListener('load', () => {
    setTimeout(()=>{
        el.style.opacity = "1";
        el.style.transform = "translateY(0)";
    },200);
});
</script>

</body>
</html>