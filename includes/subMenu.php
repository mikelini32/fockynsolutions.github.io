<nav class="menu-principal">

<ul>

    <li>
  
    <a href="<?php echo BASE_URL;?>index.php">Inicio</a>
  
</li>

    <li class="dropdown">

    <a href="#">Servicios ▾</a>

        <ul class="dropdown-menu">

        <li><a href="#">Desarrollo Web</a></li>

        <li><a href="#">Aplicaciones</a></li>

    </ul>
    
</li>

    <li>
    
    <a href="<?php echo BASE_URL;?>informacion.php">Información</a>
   
</li>

    <li>
   
    <a href="<?php echo BASE_URL;?>equipo.php">Se nuestro aliado</a>
   
</li>

    <li>

    <a href="<?php echo BASE_URL;?>contacto.php">Contacto</a>

</li>

    <?php if(isset($_SESSION['id'])): ?>

        <li>

        <a href="<?php echo BASE_URL;?>usuario/perfil_usu.php">Perfil</a>

    </li>

        <li>

        <a href="<?php echo BASE_URL;?>auth/logout.php">Cerrar sesión</a>

    </li>

    <?php else: ?>

        <li>

        <a href="<?php echo BASE_URL;?>auth/login.php">Login</a>

    </li>

    <?php endif; ?>

</ul>

</nav>