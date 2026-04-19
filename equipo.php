<?php

require("config/config.php");
include("includes/BanneryMenu.php");

?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php include("includes/logo.php"); ?>
<title>Equipo - Focky</title>

<link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/Stylebannerysimple.css">
<link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/estilos.css">

<style>

body{
    background: linear-gradient(180deg,#0f0825,#1a0f3c);
    font-family: Arial, sans-serif;
    color: white;
    margin: 0;
}

.fade-in{
    opacity:0;
    transform:translateY(40px);
    transition: all 0.8s ease;
}

.hero{
    text-align: center;
    padding: 60px 20px;
}

.form-section{
    display: flex;
    justify-content: center;
    padding: 40px 20px;
}

.form-box{
    width: 350px;
    padding: 30px;
    border-radius: 20px;

    background: rgba(255, 255, 255, 0.05); /* más neutro */
    backdrop-filter: blur(10px);

    box-shadow: 0 0 20px rgba(0,0,0,0.4);
}

.form-box input,
.form-box textarea{
    width: 100%;
    padding: 12px;
    margin: 10px 0;

    border-radius: 10px;
    border: none;
    outline: none;

    background: rgba(255,255,255,0.1);
    color: white;
}

.form-box input::placeholder,
.form-box textarea::placeholder{
    color: rgba(255,255,255,0.6);
}

.form-box button{
    width: 100%;
    padding: 12px;

    background: #7b4fff;
    color: white;

    border: none;
    border-radius: 10px;

    font-weight: bold;
    cursor: pointer;

    transition: all 0.3s ease;
}

.form-box button:hover{
    background: #5a35cc;
    transform: scale(1.05);
    box-shadow: 0 0 15px #7b4fff;
}

.admin-btn{
    margin-top:20px;
    display:inline-block;
    padding:12px 25px;
    background:#00c896;
    color:white;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}

.admin-btn:hover{
    background:#00a77a;
    transform:scale(1.05);
}

</style>

</head>

<body>

<section class="hero fade-in">

    <h1>¿Quieres ser parte de nuestro equipo? 🚀</h1>

    <p style="margin-top:10px;">
        Llena este formulario y únete a Focky
    </p>

    <?php 
    if(isset($_SESSION['rol'])){
        if(strtolower($_SESSION['rol']) == "admin"){
            echo '<a href="'.BASE_URL.'admin/dashboard.php" class="admin-btn">
            ⚙️ Panel Admin
            </a>';
        }
    }
    ?>
</section>

<section class="form-section fade-in">

    <div class="form-box">

        <form method="POST" action="backend/guardar_equipo.php">

            <label>Nombre</label>
            <input type="text" name="nombre" placeholder="Tu nombre" required>

            <label>Correo</label>
            <input type="email" name="correo" placeholder="Tu correo" required>

            <label>Cuéntanos sobre ti</label>
            <textarea name="mensaje" placeholder="Escribe aquí..." required></textarea>

            <button>Enviar solicitud</button>

        </form>

    </div>

</section>

<script>
const elementos = document.querySelectorAll('.fade-in');

function mostrarElementos() {
    elementos.forEach(el => {
        const top = el.getBoundingClientRect().top;

        if(top < window.innerHeight - 100){
            el.style.opacity = "1";
            el.style.transform = "translateY(0)";
        }
    });
}

window.addEventListener('scroll', mostrarElementos);
window.addEventListener('load', mostrarElementos);
</script>

</body>
</html>
