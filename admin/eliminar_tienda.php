<?php
session_start();

require("../config/db.php");

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != "admin"){
    http_response_code(403);
    echo "error";
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo "error";
    exit;
}
if(!isset($_POST['id'])){
    echo "error";
    exit;
}

$id = intval($_POST['id']);

$stmt = $conn->prepare("DELETE FROM tiendas WHERE id=?");
$stmt->bind_param("i", $id);

if($stmt->execute()){
    echo "ok";
} else {
    echo "error";
}

$stmt->close();
?>