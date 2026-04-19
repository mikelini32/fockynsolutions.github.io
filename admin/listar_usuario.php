<?php
session_start();

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

require_once("../config/config.php");
require_once("../config/db.php");
include("../includes/BanneryMenu.php");

if(isset($_GET['eliminar'])){

    $id = intval($_GET['eliminar']);

    if($id != $_SESSION['id']){

        $stmt = $conn->prepare("DELETE FROM usuarios WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    header("Location: listar_usuario.php");
    exit;
}

$result = $conn->query("SELECT id, usuario, correo, rol FROM usuarios");

if(!$result){
    die("Error en consulta");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Usuarios</title>

<style>
body{
    background: linear-gradient(180deg,#0f0825,#1a0f3c);
    font-family: Arial;
    color:white;
    margin:0;
}

.container{
    max-width:900px;
    margin:60px auto;
}

h1{
    text-align:center;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse: collapse;
    background:#1a0f3c;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.4);
}

th{
    background:#7b4fff;
    padding:12px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

tr:nth-child(even){
    background:rgba(255,255,255,0.03);
}

.btn-delete{
    background:#ff4f6d;
    color:white;
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
    display:inline-block;
    transition:0.3s;
}

.btn-delete:hover{
    background:#cc3c55;
    transform:scale(1.05);
}

.me{
    color:#00c896;
    font-weight:bold;
}
</style>

</head>

<body>

<div class="container">

<h1>👥 Usuarios Registrados</h1>

<table>

<tr>
    <th>ID</th>
    <th>Usuario</th>
    <th>Correo</th>
    <th>Rol</th>
    <th>Acción</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo htmlspecialchars($row['usuario']); ?></td>
    <td><?php echo htmlspecialchars($row['correo']); ?></td>
    <td><?php echo strtoupper($row['rol']); ?></td>

    <td>
        <?php if($row['id'] != $_SESSION['id']): ?>
            <a href="?eliminar=<?php echo $row['id']; ?>" 
               class="btn-delete"
               onclick="return confirm('¿Seguro que quieres eliminar este usuario?');">
               Eliminar
            </a>
        <?php else: ?>
            <span class="me">Tú 👤</span>
        <?php endif; ?>
    </td>
</tr>

<?php endwhile; ?>

</table>

<br>

<div style="text-align:center;">
    <a href="dashboard.php" style="color:#bfa8ff;">⬅ Volver al panel</a>
</div>

</div>

</body>
</html>