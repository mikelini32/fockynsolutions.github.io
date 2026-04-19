<?php 
require("../config/config.php");
include("../includes/BanneryMenu.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inicio de Sesión</title>

<link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/Stylebannerysimple.css">

<style>

body{
    margin:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(180deg,#0f0825,#1a0f3c);
    color:white;
}


.container{
    width:100%;
    min-height:80vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}


form{
    width:100%;
    max-width:380px;
    padding:35px;
    border-radius:25px;
    background: rgba(26, 15, 60, 0.7);
    backdrop-filter: blur(10px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.4);
    text-align:center;

   
    opacity:0;
    transform: translateY(40px) scale(0.95);
    animation: aparecer 0.8s ease forwards;
}

@keyframes aparecer{
    to{
        opacity:1;
        transform: translateY(0) scale(1);
    }
}

h2{
    margin-bottom:25px;
    font-size:24px;

    opacity:0;
    animation: fadeText 1s ease forwards;
    animation-delay:0.2s;
}

@keyframes fadeText{
    to{
        opacity:1;
    }
}

.input-box{
    position:relative;
    margin:15px 0;

    opacity:0;
    transform: translateY(20px);
    animation: slideUp 0.6s ease forwards;
}

.input-box:nth-child(2){ animation-delay:0.3s; }
.input-box:nth-child(3){ animation-delay:0.4s; }

@keyframes slideUp{
    to{
        opacity:1;
        transform: translateY(0);
    }
}

.input-box input{
    width:100%;
    padding:14px 15px;
    border:none;
    border-radius:50px;
    background: rgba(255,255,255,0.08);
    color:white;
    outline:none;
    transition:0.3s;
}

.input-box input:focus{
    background: rgba(255,255,255,0.15);
    box-shadow: 0 0 15px rgba(123,79,255,0.6);
}

button{
    width:100%;
    padding:14px;
    margin-top:10px;
    border:none;
    border-radius:50px;
    background: linear-gradient(90deg,#7b4fff,#9a6bff);
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;

    opacity:0;
    animation: fadeText 1s ease forwards;
    animation-delay:0.6s;
}

button:hover{
    transform:scale(1.05);
    box-shadow: 0 10px 25px rgba(123,79,255,0.4);
}

a{
    display:inline-block;
    margin-top:18px;
    color:#cbb6ff;
    text-decoration:none;
    font-size:14px;

    opacity:0;
    animation: fadeText 1s ease forwards;
    animation-delay:0.8s;
}

a:hover{
    text-decoration:underline;
}

</style>

</head>

<body>

<div class="container">

    <form method="POST" action="validar_login.php">

        <h2>Iniciar Sesión 🔐</h2>

        <div class="input-box">
            <input type="text" name="usuario" placeholder="Usuario" required>
        </div>

        <div class="input-box">
            <input type="password" name="password" placeholder="Contraseña" required>
        </div>

        <button type="submit">Ingresar</button>

        <a href="registro.php">¿No tienes cuenta? Regístrate</a>

    </form>

</div>

</body>
</html>