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
<title>Contacto - Focky</title>

<link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/Stylebannerysimple.css">
<link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/styles.css">

<style>

.fade-in{
    opacity:0;
    transform:translateY(40px);
    transition: all 0.8s ease;
}

</style>

</head>

<body>

<section class="fade-in" style="padding:60px; color:white; text-align:center;">

    <h1>Contáctanos </h1>

    <p style="margin-top:10px;">
   
    ¿Tienes dudas o quieres reportar un servicio? Escríbenos.
  
</p>

</section>

<section class="fade-in" style="display:flex; justify-content:center; gap:50px; flex-wrap:wrap; padding:40px; color:white;">

    <div style="background:#1a0f3c; padding:30px; border-radius:15px; width:300px;">
  
    <h3>Correo</h3>

        <p>Fokysolutions@gmail.com</p>

        <h3 style="margin-top:20px;">📱 Teléfono</h3>

        <p>+57 318 365 4642</p>

        <h3 style="margin-top:20px;">📍 Ubicación</h3>

        <p>Cali, Colombia</p>

        <h3 style="margin-top:20px;">🕒 Horario</h3>

        <p>Lunes a viernes<br>8:00 am – 6:00 pm</p>

    </div>

    <div style="background:#1a0f3c; padding:30px; border-radius:15px; width:300px;">

        <h3>Envíanos un mensaje</h3>

        <form method="POST" action="backend/guardar_contacto.php">

            <input type="text" name="nombre" placeholder="Tu nombre" required
        
            style="width:100%; padding:10px; margin:10px 0; border-radius:8px; border:none;">

            <input type="email" name="email" placeholder="Tu correo" required
        
            style="width:100%; padding:10px; margin:10px 0; border-radius:8px; border:none;">

            <textarea name="mensaje" placeholder="Tu mensaje" required
        
            style="width:100%; padding:10px; margin:10px 0; border-radius:8px; border:none;"></textarea>

            <button 
          
            style="width:100%; padding:10px; background:#7b4fff; color:white; border:none; border-radius:10px;">
          
            Enviar
          
        </button>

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