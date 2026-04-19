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


<?php include("../includes/head.php"); ?>

<title>Aliados</title>

    <style>

body{

background: linear-gradient(180deg,#0f0825,#1a0f3c);

font-family: Arial;

color:white;

}

    .container{

    max-width:800px;

    margin:60px auto;

    text-align:center;

}

    .card{

    background:#1a0f3c;

    padding:30px;

    margin:20px;

    border-radius:20px;

    display:inline-block;

    width:250px;

    transition:0.3s;

}

    .card:hover{

    transform:scale(1.08);

    box-shadow:0 0 25px #7b4fff;

}

    a{
        color:white;

        text-decoration:none;

    }

</style>

</head>

<body>

<div class="container">

<h1>🤝 Gestión de Aliados</h1>

<div class="card">

<a href="<?php echo BASE_URL; ?>webs.php">

<h3>🌐 Páginas Web</h3>

<p>Ver webs aliadas</p>

</a>

</div>

<div class="card">

<a href="<?php echo BASE_URL; ?>apps.php">

<h3>📱 Aplicaciones</h3>

<p>Ver apps aliadas</p>

</a>

</div>

<div class="card">

<a href="<?php echo BASE_URL; ?>tiendas.php">

<h3>🛒 Tiendas</h3>

<p>Ver tiendas aliadas</p>

</a>

</div>

<br><br>

<a href="dashboard.php" style="color:#bfa8ff;">⬅ Volver al panel</a>

</div>

</body>

</html>