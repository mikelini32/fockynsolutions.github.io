<?php
session_start();

if(!isset($_SESSION['rol']) || $_SESSION['rol'] != "admin"){
    header("Location: ../auth/login.php");
    exit;
}

require("../config/db.php");

$result = $conn->query("SELECT * FROM paginas_web");

if(!$result){
    die("Error en la consulta");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestionar Tiendas</title>

<style>
body{
    background: radial-gradient(circle at top, #2a1a5e, #120a2e);
    color:white;
    font-family: Arial;
    margin:0;
}

h1{
    text-align:center;
    margin-top:30px;
}

table{
    width:80%;
    margin:40px auto;
    border-collapse: collapse;
    background:#1a0f3c;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
}

th, td{
    padding:12px;
    text-align:center;
}

th{
    background:#7b4fff;
}

tr:nth-child(even){
    background:rgba(255,255,255,0.03);
}

button{
    background:#7b4fff;
    border:none;
    padding:8px 12px;
    color:white;
    border-radius:6px;
    cursor:pointer;
    transition:0.3s;
    margin:2px;
}

button:hover{
    transform:scale(1.05);
}

.delete-btn{
    background:#ff4f6d;
}

.delete-btn:hover{
    background:#ff2e55;
}

.activo{
    background:#00c896;
    padding:6px 10px;
    border-radius:6px;
}

.inactivo{
    background:#ff4f6d;
    padding:6px 10px;
    border-radius:6px;
}

.card{
    width: 280px;
    margin: 40px auto;
    border-radius: 18px;
    background: linear-gradient(145deg, #1a0f3c, #24125a);
    box-shadow: 0 10px 25px rgba(0,0,0,0.6);
}

.card-link{
    display:flex;
    align-items:center;
    gap:15px;
    padding:25px;
    text-decoration:none;
    color:white;
}
</style>

</head>
<body>

<h1>🌐 Gestionar Paginas webs</h1>

<table>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Estado</th>
<th>Acción</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>
<td><?php echo $row['id']; ?></td>

<td>
<?php echo htmlspecialchars($row['nombre']); ?>
</td>

<td>
<span id="estado-<?php echo $row['id']; ?>" class="<?php echo $row['estado']; ?>">
<?php echo strtoupper($row['estado']); ?>
</span>
</td>

<td>
<button class="btn" data-id="<?php echo $row['id']; ?>">
Cambiar
</button>

<button class="delete-btn" data-id="<?php echo $row['id']; ?>">
Eliminar
</button>
</td>

</tr>

<?php endwhile; ?>

</table>

<div class="card">
    <a href="../admin/dashboard.php" class="card-link">
        🏠 Ir al panel
    </a>
</div>

<script src="../assets/js/webs.js"></script>

</body>
</html>
