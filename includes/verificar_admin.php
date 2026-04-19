<?php

if(session_status() == PHP_SESSION_NONE){

    session_start();

}

require_once(__DIR__ . "/../config/config.php");

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != "admin"){

    header("Location: " . BASE_URL . "index.php");

    exit();

}

?>