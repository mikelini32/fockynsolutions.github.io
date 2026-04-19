<?php
require_once("../config/config.php");
require_once("../config/db.php");
include("../includes/BanneryMenu.php");

$result = $conn->query("SELECT * FROM apps ORDER BY id DESC");

if(!$result){
    die("Error en la consulta: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Apps Aliadas</title>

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

.card{
    background:#1a0f3c;
    padding:20px;
    border-radius:20px;
    width:260px;
    text-align:center;
    transition:0.3s;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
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

h3{
    margin:10px 0;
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
    font-size:13px;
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

<h1 style="text-align:center;">📱 Apps Aliadas</h1>

<div class="grid">

<?php if($result->num_rows > 0): ?>

    <?php while($app = $result->fetch_assoc()): ?>

    <div class="card">

        <img src="<?php echo BASE_URL; ?>assets/img/<?php echo htmlspecialchars($app['logo']); ?>" alt="logo">

        <h3><?php echo htmlspecialchars($app['nombre']); ?></h3>

        <p><?php echo htmlspecialchars($app['descripcion']); ?></p>

        <div class="estado <?php echo $app['estado']; ?>">
            <?php echo strtoupper($app['estado']); ?>
        </div>

    </div>

    <?php endwhile; ?>

<?php else: ?>

    <p style="text-align:center; width:100%;">
        ⚠️ No hay apps registradas
    </p>

<?php endif; ?>

</div>

</body>
</html>