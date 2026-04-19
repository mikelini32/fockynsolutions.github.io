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
            $msg = "❌ Solo imágenes válidas";
        } else {

            $extension = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
            $nombreFinal = uniqid("web_", true) . "." . $extension;

            $rutaFinal = $carpeta . $nombreFinal;

            if(move_uploaded_file($_FILES['logo']['tmp_name'], $rutaFinal)){

                $url = filter_var($_POST['url'], FILTER_VALIDATE_URL);

                if(!$url){
                    $msg = "❌ URL inválida";
                } else {

                    $stmt = $conn->prepare("
                        INSERT INTO paginas_web(nombre,descripcion,url,logo,estado)
                        VALUES(?,?,?,?,?)
                    ");

                    $stmt->bind_param(
                        "sssss",
                        $_POST['nombre'],
                        $_POST['descripcion'],
                        $url,
                        $nombreFinal,
                        $_POST['estado']
                    );

                    if($stmt->execute()){
                        $msg = "✅ Web aliada agregada correctamente";
                    } else {
                        $msg = "❌ Error en base de datos";
                    }

                    $stmt->close();
                }

            } else {
                $msg = "❌ Error al subir la imagen";
            }
        }

    } else {
        $msg = "❌ Debes subir un logo";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Webs Aliadas</title>

<style>
body{
    margin:0;
    font-family: Arial;
    background: radial-gradient(circle at top, #2a1a5e, #120a2e);
    color:white;
}

.container{
    width:400px;
    margin:80px auto;
    background:linear-gradient(145deg,#1a0f3c,#24125a);
    padding:30px;
    border-radius:20px;
}

h2{text-align:center;}

input,textarea,select{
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
    border:none;
    border-radius:10px;
    color:white;
    cursor:pointer;
}

.msg{
    background:#00c896;
    padding:10px;
    border-radius:10px;
    text-align:center;
    margin-bottom:15px;
}
</style>
</head>
<body>

<div class="container">

<h2>🌐 Web Aliada</h2>

<?php if($msg): ?>
<div class="msg"><?php echo $msg; ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<input name="nombre" placeholder="Nombre web" required>

<input name="url" placeholder="https://ejemplo.com" required>

<textarea name="descripcion" placeholder="Descripción"></textarea>

<input type="file" name="logo" accept="image/*" required>

<select name="estado">
    <option value="activo">Activo</option>
    <option value="inactivo">Inactivo</option>
</select>

<button>Guardar</button>

</form>

</div>

</body>
</html>