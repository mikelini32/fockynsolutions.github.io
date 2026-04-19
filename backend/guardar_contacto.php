<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
require '../PHPMailer/src/Exception.php';

include("../config/db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['email']);
    $mensaje = trim($_POST['mensaje']);

    if (empty($nombre) || empty($correo) || empty($mensaje)) {
        die("❌ Todos los campos son obligatorios");
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        die("❌ Correo inválido");
    }

    $nombreSafe = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
    $correoSafe = htmlspecialchars($correo, ENT_QUOTES, 'UTF-8');
    $mensajeSafe = htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8');

    $stmt = $conn->prepare("INSERT INTO contactos (nombre, email, mensaje) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombreSafe, $correoSafe, $mensajeSafe);

    if (!$stmt->execute()) {
        die("❌ Error al guardar en base de datos");
    }

    $mail = new PHPMailer(true);

    try {


        $mail->SMTPDebug = 0;

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'Fokysolutions@gmail.com';

        $mail->Password = 'symxwilkczalkrsy';

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->CharSet = 'UTF-8';

        $mail->setFrom('Fokysolutions@gmail.com', 'Focky Web');

        $mail->addAddress('Fokysolutions@gmail.com');

        $mail->isHTML(true);
        $mail->Subject = 'Nuevo mensaje de contacto';

        $mail->Body = "
            <h2>📩 Nuevo mensaje desde Focky</h2>
            <p><b>Nombre:</b> {$nombreSafe}</p>
            <p><b>Correo:</b> {$correoSafe}</p>
            <p><b>Mensaje:</b><br>{$mensajeSafe}</p>
        ";

        $mail->send();

        echo "<script>
            alert('✅ Mensaje enviado correctamente');
            window.location='../contacto.php';
        </script>";

    } catch (Exception $e) {

        echo "<script>
            alert('❌ Error al enviar correo: {$mail->ErrorInfo}');
            window.location='../contacto.php';
        </script>";
    }
}
?>