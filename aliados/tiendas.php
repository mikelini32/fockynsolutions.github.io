<?php
require_once("../config/config.php");
require_once("../config/db.php");
include("../includes/BanneryMenu.php");

$result = $conn->query("SELECT * FROM tiendas ORDER BY id DESC");

if(!$result){
    die("Error en la consulta: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Tiendas Aliadas</title>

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
    transition:0.3s;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

.card:hover{
    transform: translateY(-8px) scale(1.03);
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

.activo{
    background:#00c896;
}

.inactivo{
    background:#ff4f6d;
}
</style>

</head>
<body>

<h1 style="text-align:center;">🛒 Tiendas Aliadas</h1>

<div class="grid">

<?php if($result->num_rows > 0): ?>

    <?php while($row = $result->fetch_assoc()): ?>

        <?php
        $url = !empty($row['url']) ? $row['url'] : "#";
        ?>

        <a href="<?php echo htmlspecialchars($url); ?>" target="_blank" class="card-link">

            <div class="card">

                <img src="<?php echo BASE_URL; ?>assets/img/<?php echo htmlspecialchars($row['logo']); ?>" alt="logo">

                <h3><?php echo htmlspecialchars($row['nombre']); ?></h3>

                <p><?php echo htmlspecialchars($row['descripcion']); ?></p>

                <div class="estado <?php echo $row['estado']; ?>">
                    <?php echo strtoupper($row['estado']); ?>
                </div>

            </div>

        </a>

    <?php endwhile; ?>

<?php else: ?>

    <p style="text-align:center; width:100%;">
        ⚠️ No hay tiendas registradas
    </p>

<?php endif; ?>

</div>

</body>
</html>