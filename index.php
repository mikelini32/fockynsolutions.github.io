<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require("config/config.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php include("includes/logo.php"); ?>
<title>Focky - Estado de Servicios</title>

<meta name="description" content="Consulta el estado de plataformas digitales como bancos, apps y servicios web en tiempo real">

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
    display: flex;
    justify-content: center;
    padding: 80px 20px;
}

.hero-box{
    max-width: 800px;
    padding: 40px;
    border-radius: 20px;

    background: rgba(0, 123, 255, 0.15);
    backdrop-filter: blur(10px);

    box-shadow: 0 0 25px rgba(0, 123, 255, 0.3);
    text-align: center;
}


.historia{
    display: flex;
    justify-content: center;
    padding: 60px 20px;
}

.historia-box{
    max-width: 900px;
    padding: 40px;
    border-radius: 20px;

    background: rgba(0, 123, 255, 0.1);
    backdrop-filter: blur(8px);

    box-shadow: 0 0 20px rgba(0, 123, 255, 0.2);
    text-align: center;
}


.card{
    border-radius:12px;
    transition: all 0.3s ease;
}
.card:hover{
    transform: translateY(-8px) scale(1.03);
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

</style>

</head>

<body>

<?php include("includes/BanneryMenu.php"); ?>

<section class="hero fade-in">

    <div class="hero-box">
        <h1>Estado de Servicios en Tiempo Real</h1>

        <p>
            <br>
            En un mundo digital donde dependemos constantemente de aplicaciones, páginas web y plataformas online, 
            es fundamental saber si un servicio está funcionando correctamente o si presenta alguna falla.            
            Focky te permitira consultar de forma rápida, clara y visual el estado de diferentes servicios digitales.
        </p>
    </div>

</section>

<section class="historia fade-in">

    <div class="historia-box">

        <h2>Nuestra Historia</h2>

        <br>
        <p>
            Focky nace como una idea desarrollada por dos estudiantes con el objetivo de resolver un problema cotidiano 
            en la era digital ya que la incertidumbre sobre el estado de los servicios online hace que muchas veces, cuando una página no carga 
            o una aplicación deja de funcionar, los usuarios no saben si el problema es de su dispositivo, su conexión o del servicio en sí.
        </p>
<br>
        <p>
            Esta situación genera frustración, pérdida de tiempo e incluso errores en procesos importantes como pagos, trámites o comunicación. 
            Por esta razón, surgió la idea de crear una plataforma que simule el monitoreo del estado de servicios digitales, aunque actualmente 
            Focky es un proyecto en inicio, su diseño está inspirado en soluciones reales utilizadas a nivel global.
        </p>

        <p>
            A futuro, esta idea podría evolucionar hacia una plataforma real que integre datos automáticos y reportes de usuarios, 
            convirtiéndose en una herramienta útil para miles de personas.
        </p>

    </div>

</section>


<section class="fade-in" style="padding:50px; text-align:center; color:white;">
    <h2>Misión y Visión</h2>

    <div style="display:flex; gap:30px; justify-content:center; flex-wrap:wrap; margin-top:30px;">

        <div class="card" style="background:#1a0f3c; padding:25px; width:300px;">
            <h3>Misión</h3>
            <p>
                Ofrecer una plataforma informativa clara y rápida sobre el estado de servicios digitales.
            </p>
        </div>

        <div class="card" style="background:#1a0f3c; padding:25px; width:300px;">
            <h3>Visión</h3>
            <p>
                Convertirnos en una referencia en el monitoreo de servicios digitales.
            </p>
        </div>

    </div>

    <div style="margin-top:40px;">
        <a href="<?php echo BASE_URL;?>auth/registro.php" 
        style="padding:15px 30px; background:#7b4fff; color:white; border-radius:10px; text-decoration:none;">
            Únete a Fock-y
        </a>
    </div>
</section>

<section class="fade-in" style="padding:50px; text-align:center; color:white;">
    <h2>Beneficios</h2>

    <div style="display:flex; gap:20px; flex-wrap:wrap; justify-content:center; margin-top:30px;">

        <div class="card" style="background:#1a0f3c; padding:20px; width:250px;">
            <h3>⏱ Ahorro de tiempo</h3>
            <p>Evita intentos innecesarios en servicios caídos.</p>
        </div>

        <div class="card" style="background:#1a0f3c; padding:20px; width:250px;">
            <h3>📊 Información clara</h3>
            <p>Datos fáciles de entender.</p>
        </div>

        <div class="card" style="background:#1a0f3c; padding:20px; width:250px;">
            <h3>📱 Accesibilidad</h3>
            <p>Disponible para todos.</p>
        </div>

    </div>
</section>

<section class="fade-in" style="padding:50px; color:white; text-align:center;">
<h2>Páginas Web Monitoreadas</h2>
<br>
<div style="display:flex; flex-wrap:wrap; gap:20px; justify-content:center;">

<?php
$webs = [
["dian.png","DIAN","Trámites tributarios"],
["policia.png","Policía","Seguridad"],
["sena.png","SENA","Educación"],
["icetex.png","ICETEX","Créditos"],
["registraduria.png","Registraduría","Identificación"]
];

foreach($webs as $w){
echo "
<div class='card' style='background:#1a0f3c; padding:20px; width:220px;'>
<img src='".BASE_URL."assets/media/".$w[0]."' width='80'>
<h3>".$w[1]."</h3>
<p>".$w[2]."</p>
</div>";
}
?>

</div>
</section>

<section class="fade-in" style="padding:50px; color:white; text-align:center; background:#140a2e;">
<h2>Aplicaciones</h2>

<div style="display:flex; flex-wrap:wrap; gap:20px; justify-content:center;">

<?php
$apps = [
["nequi.png","Nequi","Pagos"],
["bancolombia.png","Bancolombia","Banco"],
["daviplata.png","DaviPlata","Transferencias"],
["rappi.png","Rappi","Domicilios"],
["whatsapp.png","WhatsApp","Mensajería"]
];

foreach($apps as $a){
echo "
<div class='card' style='background:#1a0f3c; padding:20px; width:220px;'>
<img src='".BASE_URL."assets/media/".$a[0]."' width='80'>
<h3>".$a[1]."</h3>
<p>".$a[2]."</p>
</div>";
}
?>

</div>
</section>

<section class="fade-in" style="padding:50px; color:white; text-align:center;">
<h2>Tiendas Digitales</h2>

<div style="display:flex; flex-wrap:wrap; gap:20px; justify-content:center;">

<?php
$tiendas = [
["taqui.png","Taqui","Tickets"],
["amazon.png","Amazon","Compras"],
["mercadolibre.png","MercadoLibre","Marketplace"],
["falabella.png","Falabella","Retail"],
["exito.png","Éxito","Supermercado"]
];

foreach($tiendas as $t){
echo "
<div class='card' style='background:#1a0f3c; padding:20px; width:220px;'>
<img src='".BASE_URL."assets/media/".$t[0]."' width='80'>
<h3>".$t[1]."</h3>
<p>".$t[2]."</p>
</div>";
}
?>

</div>
</section>

<p style="text-align:center; color:gray; font-size:12px;">
*Derechos de autor a Mikeo y Stefani
</p>

<script>
const elementos = document.querySelectorAll('.fade-in');

const mostrar = () => {
    elementos.forEach(el => {
        const top = el.getBoundingClientRect().top;
        if(top < window.innerHeight - 50){
            el.style.opacity = 1;
            el.style.transform = "translateY(0)";
        }
    });
};

window.addEventListener("scroll", mostrar);
mostrar();
</script>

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