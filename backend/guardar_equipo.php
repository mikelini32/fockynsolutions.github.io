<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';
require '../PHPMailer/src/Exception.php';

include("../config/db.php");

if($_POST){

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $mensaje = $_POST['mensaje'];

    $stmt = $conn->prepare("INSERT INTO equipo(nombre,correo,mensaje) VALUES (?,?,?)");
    $stmt->bind_param("sss", $nombre, $correo, $mensaje);
    $stmt->execute();

    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'Fokysolutions@gmail.com';
        $mail->Password = 'symxwilkczalkrsy';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('Fokysolutions@gmail.com', 'Focky Web');
        $mail->addAddress('Fokysolutions@gmail.com');

        $mail->addReplyTo($correo, $nombre);

        $mail->isHTML(true);
        $mail->Subject = 'Nueva solicitud de equipo';

        $mail->Body = "
            <h2>Nuevo candidato 🚀</h2>
            <p><b>Nombre:</b> $nombre</p>
            <p><b>Correo:</b> $correo</p>
            <p><b>Mensaje:</b><br>$mensaje</p>
        ";

        $mail->send();

        echo "<script>
            alert('Solicitud enviada correctamente 🚀');
            window.location='../equipo.php';
        </script>";

    } catch (Exception $e) {
        echo "Guardado en BD ✔ pero error al enviar correo: {$mail->ErrorInfo}";
    }
}
?>