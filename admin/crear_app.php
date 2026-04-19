<?php
session_start();

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

require("../config/db.php");

$msg = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    if(isset($_FILES['logo']) && $_FILES['logo']['error'] === 0){

        $carpeta = __DIR__ . "/../assets/img/";

        $permitidos = ['image/jpeg','image/png','image/webp','image/jpg'];

        if(!in_array($_FILES['logo']['type'], $permitidos)){
            $msg = "❌ Solo se permiten imágenes";
        } else {

            $nombreFinal = uniqid("app_", true) . "." . pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);

            $rutaFinal = $carpeta . $nombreFinal;

            if(move_uploaded_file($_FILES['logo']['tmp_name'], $rutaFinal)){

                $logo = $nombreFinal;

                $stmt = $conn->prepare("INSERT INTO apps(nombre,descripcion,logo,estado) VALUES(?,?,?,?)");

                $stmt->bind_param(
                    "ssss",
                    $_POST['nombre'],
                    $_POST['descripcion'],
                    $logo,
                    $_POST['estado']
                );

                if($stmt->execute()){
                    $msg = "✅ App agregada correctamente";
                } else {
                    $msg = "❌ Error al guardar en base de datos";
                }

            } else {
                $msg = "❌ Error al subir la imagen";
            }
        }

    } else {
        $msg = "❌ Debes subir un logo válido";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Crear App</title>

<style>
body{
    margin:0;
    font-family: Arial;
    background: radial-gradient(circle at top, #2a1a5e, #120a2e);
    color:white;
}

.container{
    width: 400px;
    margin: 80px auto;
    background: linear-gradient(145deg, #1a0f3c, #24125a);
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.6);
}

h2{
    text-align:center;
    margin-bottom:20px;
}

input, textarea, select{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:10px;
    background:#120a2e;
    color:white;
    outline:none;
}

input[type="file"]{
    padding:10px;
    background:#1a0f3c;
}

button{
    width:100%;
    padding:12px;
    background:#7b4fff;
    border:none;
    border-radius:10px;
    color:white;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#9a6bff;
}

.msg{
    background:#00c896;
    padding:10px;
    border-radius:10px;
    text-align:center;
    margin-bottom:15px;
}

.back{
    margin-top:20px;
    text-align:center;
}

.back a{
    display:inline-block;
    padding:10px 15px;
    border-radius:10px;
    background:#1a0f3c;
    color:white;
    text-decoration:none;
}

.back a:hover{
    background:#7b4fff;
}
</style>

</head>
<body>

<div class="container">

    <h2>➕ Crear App</h2>

    <?php if($msg): ?>
        <div class="msg"><?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <input name="nombre" placeholder="Nombre de la app" required>

        <textarea name="descripcion" placeholder="Descripción"></textarea>

        <input type="file" name="logo" accept="image/*" required>

        <select name="estado">
            <option value="activo">Activo</option>
            <option value="inactivo">Caído</option>
        </select>

        <button>Guardar</button>

    </form>

    <div class="back">
        <a href="../admin/dashboard.php">🏠 Volver al panel</a>
    </div>

</div>

</body>
</html>