<?php

require __DIR__ . '/../vendor/autoload.php';

use SendGrid\Mail\Mail;

function enviarCorreo($destino, $asunto, $mensaje){

    $email = new Mail();

    $email->setFrom("Fokysolutions@gmail.com", "Sistema Admin");

    $email->setSubject($asunto);
    $email->addTo($destino);
    $email->addContent("text/html", $mensaje);

    $sendgrid = new \SendGrid("TU_API_KEY_REAL");

    try {
        $response = $sendgrid->send($email);

        // opcional para ver si envía bien
        // error_log($response->statusCode());

    } catch (Exception $e) {
        error_log($e->getMessage());
    }
}