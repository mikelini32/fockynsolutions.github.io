<?php
require_once("../config/config.php");
require_once("../config/db.php");
include("../includes/BanneryMenu.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

$result = $conn->query("SELECT * FROM paginas_web ORDER BY id DESC");

if(!$result){
    die("Error en la consulta: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Páginas Web Aliadas</title>

<link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/styles.css">

<style>
body{
    background: linear-gradient(180deg,#0f0825,#1a0f3c);
    color:white;
    font-family: Arial;
    margin:0;
}


.grid{
    display:flex;
    flex-wrap:wrap;
    gap:25px;
    justify-content:center;
    padding:40px;
}


.card-link{
    text-decoration:none;
    color:inherit;
}

.card{
    background:#1a0f3c;
    padding:20px;
    border-radius:20px;
    width:260px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
    transition:0.3s;
}


.card:hover{
    transform:translateY(-8px) scale(1.03);
    box-shadow:0 0 25px rgba(123,79,255,0.6);
}


.card img{
    width:70px;
    height:70px;
    object-fit:contain;
    margin-bottom:10px;
}


p{
    font-size:14px;
    color:#ccc;
}


.estado{
    margin-top:10px;
    padding:6px 12px;
    border-radius:10px;
    display:inline-block;
    font-weight:bold;
}

.estado.activo{
    background:#00c896;
}

.estado.inactivo{
    background:#ff4f6d;
}
</style>

</head>
<body>

<h1 style="text-align:center;">🌐 Páginas Web Aliadas</h1>

<div class="grid">

<?php if($result && $result->num_rows > 0): ?>

    <?php while($web = $result->fetch_assoc()): ?>

    <?php
    
    $url = !empty($web['url']) ? $web['url'] : "#";
    ?>

    <a href="<?php echo htmlspecialchars($url); ?>" target="_blank" class="card-link">

        <div class="card">

            <img src="<?php echo BASE_URL; ?>assets/img/<?php echo htmlspecialchars($web['logo']); ?>" alt="logo">

            <h3><?php echo htmlspecialchars($web['nombre']); ?></h3>

            <p><?php echo htmlspecialchars($web['descripcion']); ?></p>

            <div class="estado <?php echo $web['estado']; ?>">
                <?php echo strtoupper($web['estado']); ?>
            </div>

        </div>

    </a>

    <?php endwhile; ?>

<?php else: ?>

    <p style="text-align:center; width:100%;">
        No hay páginas registradas 😢
    </p>

<?php endif; ?>

</div>

<script src="../js/webs.js"></script>

</body>
</html>