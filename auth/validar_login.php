<?php
session_start();

require("../config/config.php");
require("../config/db.php");

$error = "";

if($_POST){

    $usuario = trim($_POST['usuario']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if($resultado->num_rows > 0){

        $fila = $resultado->fetch_assoc();

        if(password_verify($password, $fila['contrasena'])){

            session_regenerate_id(true);

            $_SESSION['usuario'] = $fila['usuario'];
            $_SESSION['rol'] = $fila['rol'];
            $_SESSION['id'] = $fila['id'];

            header("Location: " . BASE_URL . "usuario/perfil_usu.php");
            exit();
        } else {
            $error = "❌ Contraseña incorrecta";
        }

    } else {
        $error = "❌ Usuario no encontrado";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>

<link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/estilos.css">

<style>
body{
    background: linear-gradient(180deg,#0f0825,#1a0f3c);
    font-family: Arial;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

.login-box{
    background:#1a0f3c;
    padding:40px;
    border-radius:20px;
    width:350px;
    text-align:center;
    box-shadow:0 0 25px rgba(123,79,255,0.4);
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:10px;
    background:#120a2e;
    color:white;
}

button{
    width:100%;
    padding:12px;
    background:#7b4fff;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-weight:bold;
}

button:hover{
    background:#9a6bff;
}

.error{
    background:#ff4f6d;
    padding:10px;
    border-radius:10px;
    margin-bottom:10px;
}

a{
    display:block;
    margin-top:10px;
    color:#bfa8ff;
    text-decoration:none;
}

a:hover{
    text-decoration:underline;
}
</style>

</head>

<body>

<div class="login-box">

    <h2>Iniciar Sesión 🔐</h2>

    <?php if($error): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="usuario" placeholder="Usuario" required>

        <input type="password" name="password" placeholder="Contraseña" required>

        <button type="submit">Entrar</button>

    </form>

    <a href="registro.php">¿No tienes cuenta? Regístrate</a>

</div>

</body>
</html>