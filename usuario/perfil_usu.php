<?php

session_start();

if(!isset($_SESSION['usuario']) || !isset($_SESSION['id'])){
    header("Location: " . BASE_URL . "auth/login.php");
    exit;
}

require("../config/config.php");
include("../config/db.php");
include("../includes/BanneryMenu.php");

$id = $_SESSION['id'];
$mensaje = "";

if($_POST){

    $stmt = $conn->prepare("UPDATE usuarios SET nombre=?, celular=?, direccion=?, correo=? WHERE id=?");

    $stmt->bind_param("ssssi",
        $_POST['nombre'],
        $_POST['celular'],
        $_POST['direccion'],
        $_POST['correo'],
        $id
    );

    if($stmt->execute()){
        $mensaje = "Datos actualizados correctamente ✅";
    } else {
        $mensaje = "Error al actualizar ❌";
    }
}

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mi Perfil</title>

<link rel="stylesheet" href="<?php echo BASE_URL;?>assets/css/estilos.css">

<style>

body{
    background: linear-gradient(180deg,#0f0825,#1a0f3c);
    font-family: Arial;
    color:white;
}

.container{
    max-width:400px;
    margin:80px auto;
    background:#1a0f3c;
    padding:30px;
    border-radius:20px;
    text-align:center;
}

input{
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
}

a{
    color:#bfa8ff;
}

</style>

</head>

<body>

<div class="container">

<h2>Mi Perfil 👤</h2>

<p>Usuario: <b><?php echo htmlspecialchars($_SESSION['usuario']); ?></b></p>

<?php if($mensaje): ?>
<p><?php echo $mensaje; ?></p>
<?php endif; ?>

<form method="POST">

<input name="nombre" placeholder="Nombre" value="<?php echo htmlspecialchars($user['nombre'] ?? ''); ?>">

<input name="celular" placeholder="Celular" value="<?php echo htmlspecialchars($user['celular'] ?? ''); ?>">

<input name="direccion" placeholder="Dirección" value="<?php echo htmlspecialchars($user['direccion'] ?? ''); ?>">

<input name="correo" placeholder="Correo" value="<?php echo htmlspecialchars($user['correo'] ?? ''); ?>" required>

<button>Guardar Cambios</button>

<br><br>

<a href="<?php echo BASE_URL;?>index.php">Volver al inicio</a>

</form>

</div>

</body>
</html>