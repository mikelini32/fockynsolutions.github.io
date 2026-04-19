<?php

session_start();

ob_start();

require("../config/db.php");

require("../config/sendgrid.php");

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != "admin"){

http_response_code(403);

echo "error";
    exit;

    }

if(!isset($_POST['id'])){

echo "error";

exit;

}

$id = intval($_POST['id']);

$stmt = $conn->prepare("SELECT nombre, estado FROM apps WHERE id=?");

$stmt->bind_param("i", $id);

$stmt->execute();

$res = $stmt->get_result();

$data = $res->fetch_assoc();

if(!$data){

echo "error";

exit;

}

$nuevo = ($data['estado'] === "activo") ? "inactivo" : "activo";

$up = $conn->prepare("UPDATE apps SET estado=? WHERE id=?");

$up->bind_param("si", $nuevo, $id);

if(!$up->execute()){

echo "error";

exit;

}

$stmt->close();

$up->close();

$nombreApp = htmlspecialchars($data['nombre']);

$mensaje = "

<h2>📱 Actualización de aplicación</h2>

<p>La aplicación <b>{$nombreApp}</b> ahora está <b>{$nuevo}</b>.</p>


<p>Gracias por usar nuestra plataforma.</p>

";

echo $nuevo;

if (function_exists('fastcgi_finish_request')) {

fastcgi_finish_request();

} else {

flush();

}

$usuarios = $conn->query("SELECT correo FROM usuarios");

set_time_limit(15);

if($usuarios){

while($u = $usuarios->fetch_assoc()){

$correo = trim($u['correo']);

        if(empty($correo)) continue;

        if(!filter_var($correo, FILTER_VALIDATE_EMAIL)) continue;

        try {

        $ok = enviarCorreo($correo, "Actualización de apps", $mensaje);

            if(!$ok){

            error_log("Error enviando a: $correo");

            }

        } catch (Exception $e) {

        error_log("Excepción correo ($correo): " . $e->getMessage());

        }

        }

        }

exit;

?>