<?php

include("../includes/verificar_admin.php");
include("../config/db.php");
require("../config/config.php");

$mensaje = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $usuario = trim($_POST['usuario']);
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];
    $rol = $_POST['rol'];

    if(empty($usuario) || empty($correo) || empty($password)){
        $mensaje = "❌ Todos los campos son obligatorios";
    }
    elseif(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
        $mensaje = "❌ Correo inválido";
    }
    else {

        $check = $conn->prepare("SELECT id FROM usuarios WHERE usuario=? OR correo=?");
        $check->bind_param("ss", $usuario, $correo);
        $check->execute();
        $res = $check->get_result();

        if($res->num_rows > 0){
            $mensaje = "❌ Usuario o correo ya existe";
        } else {

            $pass = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO usuarios(usuario,contrasena,correo,rol)
                VALUES(?,?,?,?)
            ");

            $stmt->bind_param("ssss", $usuario, $pass, $correo, $rol);

            if($stmt->execute()){
                $mensaje = "✅ Usuario creado correctamente";
            } else {
                $mensaje = "❌ Error al crear usuario";
            }

            $stmt->close();
        }

        $check->close();
    }
}

include("../includes/BanneryMenu.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Crear Usuario</title>

<link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/styles.css">
<link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/styleCrud.css">

<style>

body{
    background: linear-gradient(180deg,#0f0825,#1a0f3c);
    font-family: Arial, sans-serif;
    color:white;
}

.container{
    max-width:400px;
    margin:80px auto;
    background:#1a0f3c;
    padding:30px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 0 25px rgba(123,79,255,0.3);
}

input, select{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:10px;
    border:none;
    background:rgba(255,255,255,0.1);
    color:white;
}

button{
    width:100%;
    padding:12px;
    background:#7b4fff;
    color:white;
    border:none;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#5a35cc;
    transform:scale(1.05);
}

.msg{
    margin:10px 0;
    font-weight:bold;
}

.success{
    color:#00ffae;
}

.error{
    color:#ff4f6d;
}

a{
    color:#bfa8ff;
    text-decoration:none;
}

</style>

</head>

<body>

<div class="container">

<h2>Crear Usuario 👨‍💻</h2>

<?php if($mensaje): ?>
    <p class="msg <?php echo (strpos($mensaje,'✅') !== false) ? 'success' : 'error'; ?>">
        <?php echo $mensaje; ?>
    </p>
<?php endif; ?>

<form method="POST">

<input name="usuario" placeholder="Usuario" required>

<input name="correo" type="email" placeholder="Correo" required>

<input type="password" name="password" placeholder="Contraseña" required>

<select name="rol">
    <option value="usuario">Usuario</option>
    <option value="admin">Admin</option>
</select>

<button>Crear Usuario</button>

</form>

<br>

<a href="dashboard.php">⬅ Regresar</a>

</div>

</body>
</html>