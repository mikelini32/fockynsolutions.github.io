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
<title>Información - Focky</title>

<link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/Stylebannerysimple.css">
<link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/estilo.css">

<style>

.fade-in{
    opacity:0;
    transform:translateY(40px);
    transition: all 0.8s ease;
}

</style>

</head>

<body>

<section class="fade-in" style="text-align:center; padding:60px; color:white;">

    <h1>Sobre Focky</h1>

    <p style="margin-top:10px; max-width:800px; margin:auto;">
        Focky es una plataforma digital diseñada para informar a los usuarios sobre el estado de servicios en línea. 
        Nuestro objetivo es brindar claridad en momentos donde la tecnología falla y generar confianza en el entorno digital.
    </p>

</section>

<section class="fade-in" style="padding:40px; color:white; text-align:center;">

    <h2>¿Quiénes somos?</h2>

    <p style="max-width:800px; margin:20px auto;">
        Somos un equipo enfocado en brindar información clara sobre el estado de plataformas digitales como páginas web, 
        aplicaciones y servicios financieros. Nuestro objetivo es ayudar a los usuarios a saber si un servicio está funcionando correctamente 
        o presenta fallas.
    </p>

    <p style="max-width:800px; margin:20px auto;">
        Este proyecto nace como una iniciativa académica, pero con una visión real: crear soluciones digitales útiles que 
        impacten positivamente la vida de las personas en su día a día.
    </p>

</section>

<section class="fade-in" style="padding:40px; color:white; text-align:center; background:#140a2e;">

    <h2>¿Qué hacemos?</h2>

    <p style="max-width:800px; margin:20px auto;">
        Monitoreamos y simulamos el estado de diferentes servicios digitales para ofrecer una experiencia informativa rápida y sencilla. 
        De esta manera, los usuarios pueden verificar si una plataforma está activa, caída o intermitente.
    </p>

    <p style="max-width:800px; margin:20px auto;">
        Nuestro sistema está pensado para ser visual, intuitivo y accesible, permitiendo que cualquier persona pueda entender 
        el estado de un servicio sin necesidad de conocimientos técnicos.
    </p>

</section>

<section class="fade-in" style="padding:40px; color:white; text-align:center;">

    <h2>¿Por qué elegirnos?</h2>

    <div style="display:flex; justify-content:center; gap:30px; flex-wrap:wrap; margin-top:30px;">

        <div style="background:#1a0f3c; padding:20px; border-radius:10px; width:250px;">
        <h3>⚡ Rápido</h3>
        <p>Consulta el estado de servicios en cuestión de segundos.</p>
        </div>

        <div style="background:#1a0f3c; padding:20px; border-radius:10px; width:250px;">
        <h3>📊 Claro</h3>
        <p>Información simple, directa y fácil de entender.</p>
        </div>

        <div style="background:#1a0f3c; padding:20px; border-radius:10px; width:250px;">
        <h3>🎯 Útil</h3>
        <p>Evita perder tiempo en plataformas que no están funcionando.</p>
        </div>

    </div>

</section>

<section class="fade-in" style="padding:40px; color:white; text-align:center; background:#140a2e;">

    <h2>Misión</h2>

    <p style="max-width:700px; margin:20px auto;">
        Brindar a los usuarios una herramienta confiable para conocer el estado de servicios digitales de manera rápida, clara y accesible, 
        mejorando su experiencia en el entorno digital.
    </p>

    <h2 style="margin-top:40px;">Visión</h2>

    <p style="max-width:700px; margin:20px auto;">
        Convertirnos en una plataforma reconocida a nivel nacional e internacional por facilitar el acceso a información sobre 
        el funcionamiento de servicios digitales, integrando tecnologías más avanzadas en el futuro.
    </p>

</section>
    
<section class="fade-in" style="padding:60px; color:white; text-align:center;">



<section class="fade-in" style="padding:60px; color:white; text-align:center;">

<h2 style="margin-bottom:30px;">Preguntas Frecuentes</h2>

<div id="faqContainer" class="faq-container">

    <div class="faq-item">
        <div class="faq-question">❓ ¿Qué es Focky?</div>
        <div class="faq-answer">Es una plataforma que permite consultar el estado de servicios digitales de forma rápida y sencilla.</div>
    </div>

    <div class="faq-item">
        <div class="faq-question">❓ ¿Focky monitorea servicios reales?</div>
        <div class="faq-answer">Actualmente solo se monitorean unos cuantos servicios, pero se espera expandirse mucho mas.</div>
    </div>

    <div class="faq-item">
        <div class="faq-question">❓ ¿Es gratis usar la plataforma?</div>
        <div class="faq-answer">Sí, cualquier usuario puede acceder sin costo.</div>
    </div>

    <div class="faq-item">
        <div class="faq-question">❓ ¿Necesito registrarme?</div>
        <div class="faq-answer">No es obligatorio, pero registrarte te permitirá acceder a más funciones en el futuro.</div>
    </div>

    <div class="faq-item">
        <div class="faq-question">❓ ¿Qué significa que un servicio esté “caído”?</div>
        <div class="faq-answer">Significa que la plataforma no está funcionando correctamente o no responde.</div>
    </div>

    <div class="faq-item">
        <div class="faq-question">❓ ¿Qué hago si un servicio aparece caído?</div>
        <div class="faq-answer">Puedes esperar unos minutos o verificar tu conexión a internet.</div>
    </div>

    <div class="faq-item">
        <div class="faq-question">❓ ¿Puedo reportar un servicio?</div>
        <div class="faq-answer">Sí, puedes hacerlo desde la sección de contacto.</div>
    </div>

    <div class="faq-item">
        <div class="faq-question">❓ ¿Puedo ser parte del equipo?</div>
        <div class="faq-answer">Sí, puedes aplicar en la sección “Equipo”.</div>
    </div>

</div>

</section>
<div class="review-wrapper">

    <button class="arrow left" onclick="prevReview()">❮</button>

    <div class="review-viewport">
        <div class="review-container" id="reviewContainer">

            <div class="review">"Muy útil para saber si una app está caída."<br><strong>- Carlos R.</strong></div>
            <div class="review">"Me ahorró tiempo cuando Nequi no funcionaba."<br><strong>- Laura M.</strong></div>
            <div class="review">"Interfaz clara y fácil de usar."<br><strong>- Andrés G.</strong></div>
            <div class="review">"Ahora sé cuando esperar y cuando cambiar de app."<br><strong>- Daniela P.</strong></div>
            <div class="review">"Excelente herramienta para el día a día."<br><strong>- Juan C.</strong></div>
            <div class="review">"Muy bien diseñada y fácil de entender."<br><strong>- Sofía L.</strong></div>
            <div class="review">"Me encanta la rapidez de la información."<br><strong>- Mateo G.</strong></div>
            <div class="review">"Antes perdía tiempo, ahora no."<br><strong>- Camila R.</strong></div>
            <div class="review">"Perfecta para verificar servicios financieros."<br><strong>- Luis F.</strong></div>
            <div class="review">"Diseño limpio y moderno."<br><strong>- Valentina M.</strong></div>

        </div>
    </div>

    <button class="arrow right" onclick="nextReview()">❯</button>

</div>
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

const elementos = document.querySelectorAll('.fade-in');

const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, index) => {

        if (entry.isIntersecting) {

            setTimeout(() => {
                entry.target.classList.add('show');
            }, index * 120); 

        }
    });
}, {
    threshold: 0.15
});

elementos.forEach(el => observer.observe(el));
</script>

<script>
const faqs = document.querySelectorAll('.faq-item');

faqs.forEach(item => {
    item.addEventListener('click', () => {

        faqs.forEach(el => {
            if(el !== item){
                el.classList.remove('active');
            }
        });

        item.classList.toggle('active');
    });
});
</script>

<script>
let index = 0;

function showReview(){
    const container = document.getElementById("reviewContainer");
    container.style.transform = "translateX(" + (-index * 100) + "%)";
}

function nextReview(){
    const total = document.querySelectorAll(".review").length;
    index = (index + 1) % total;
    showReview();
}

function prevReview(){
    const total = document.querySelectorAll(".review").length;
    index = (index - 1 + total) % total;
    showReview();
}
</script>
</body>
</html>