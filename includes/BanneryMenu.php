<?php 

if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// 🔥 Cargar config correctamente
require_once(__DIR__ . "/../config/config.php");

?>

<link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/Stylebannerysimple.css">

<header class="banner">

    <div class="logo">
        <h1>Fock-y</h1>
        <p>🗣️ Diseñamos tus ideas, creamos felicidad 💫</p>
    </div>

    <nav class="menu-principal">

        <ul>

            <li>
                <a href="<?php echo BASE_URL;?>index.php">Inicio</a>
            </li>

            <li class="dropdown">
                <a href="#">Servicios ▾</a>

                <ul class="dropdown-menu">

                    <li>
                        <a href="<?php echo BASE_URL;?>aliados/webs.php">
                            🌐 Páginas Web aliadas
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo BASE_URL;?>aliados/apps.php">
                            📱 Aplicaciones aliadas
                        </a>
                    </li>

                    <li>
                        <a href="<?php echo BASE_URL;?>aliados/tiendas.php">
                            🛒 Tiendas Online aliadas
                        </a>
                    </li>

                </ul>
            </li>

            <li>
                <a href="<?php echo BASE_URL;?>equipo.php">Equipo</a>
            </li>

            <li>
                <a href="<?php echo BASE_URL;?>informacion.php">Información</a>
            </li>

            <li>
                <a href="<?php echo BASE_URL;?>contacto.php">Contacto</a>
            </li>

            <?php if(isset($_SESSION['id'])): ?>

                <li>
                    <a href="<?php echo BASE_URL;?>usuario/perfil_usu.php">
                        👤 Perfil
                    </a>
                </li>

                <li>
                    <a href="<?php echo BASE_URL;?>auth/logout.php">
                        🚪 Salir
                    </a>
                </li>

            <?php else: ?>

                <li>
                    <a href="<?php echo BASE_URL;?>auth/login.php">
                        🔑 Login
                    </a>
                </li>

            <?php endif; ?>

        </ul>

    </nav>

</header>