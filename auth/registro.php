<?php 
require("../config/config.php");
include("../includes/BanneryMenu.php");
include("../config/db.php");

if($_POST){

    $tipo = $_POST['tipo'] ?? 'usuario';
    $usuario = trim($_POST['usuario']);
    $correo = trim($_POST['correo']);

    if(empty($usuario) || empty($correo) || empty($_POST['password']) || empty($_POST['confirmar'])){
        echo "<script>alert('Todos los campos son obligatorios');</script>";
    } else {

        if($_POST['password'] !== $_POST['confirmar']){
            echo "<script>alert('Las contraseñas no coinciden');</script>";
        } else {

            $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);


            if($tipo === "usuario"){

                $stmt = $conn->prepare("
                    INSERT INTO usuarios(usuario, contrasena, correo, rol) 
                    VALUES (?,?,?, 'usuario')
                ");

                $stmt->bind_param("sss", $usuario, $pass, $correo);

                if($stmt->execute()){
                    echo "<script>alert('Usuario registrado correctamente'); window.location='login.php';</script>";
                } else {
                    echo "<script>alert('Error al registrar usuario');</script>";
                }

                exit;
            }

        
            if($tipo === "aliado"){

                $mensaje = "Solicitud de aliado desde registro";

                $rol = "aliado";

                $stmt = $conn->prepare("
                    INSERT INTO contactos(nombre, email, mensaje, rol) 
                    VALUES (?,?,?,?)
                ");

                $stmt->bind_param("ssss",
                    $usuario,
                    $correo,
                    $mensaje,
                    $rol
                );

                if($stmt->execute()){
                    echo "<script>alert('Solicitud de aliado enviada'); window.location='../contacto.php';</script>";
                } else {
                    echo "<script>alert('Error al enviar solicitud');</script>";
                }

                exit;
            }

        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registro</title>

<link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/Stylebannerysimple.css">
<link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/auth.css">

</head>

<body>

<div class="container">

<h2>Crear Cuenta 🚀</h2>

<form method="POST">

<input name="usuario" placeholder="Usuario" required>

<input type="email" name="correo" placeholder="Correo" required>

<input type="password" name="password" placeholder="Contraseña">

<input type="password" name="confirmar" placeholder="Confirmar contraseña">

<div class="tipo-box">

<p class="tipo-titulo">Selecciona tu tipo de cuenta</p>

<div class="tipo-cuenta">

<label class="opcion">
    <input type="radio" name="tipo" value="usuario" required>
    <span>👤 Usuario</span>
</label>

<label class="opcion">
    <input type="radio" name="tipo" value="aliado">
    <span>🤝 Aliado</span>
</label>

</div>

</div>

<button>Registrarse</button>

<br><br>

<a href="login.php">¿Ya tienes cuenta? Inicia sesión</a>

</form>

</div>

</body>
</html>