<?php
require 'conexion.php';

if (!isset($_GET['id'])) die("Falta ID");
$id = $_GET['id'];

$mensaje = '';

$stmt = $pdo->prepare("SELECT * FROM tabla WHERE id_Alumno = :id LIMIT 1");
$stmt->execute([':id'=>$id]);
$reg = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$reg) die("Alumno no encontrado.");

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['actualizar'])) {
    $nombre = $_POST['Nombre_Alumno'];
    $fecha = $_POST['Fecha_Nacimento'];
    $tel = $_POST['Teléfono'];

    if (empty($nombre) || empty($fecha) || empty($tel)) {
        $mensaje = "⚠️ Todos los campos son obligatorios";
    } else {
        $u = $pdo->prepare("UPDATE tabla SET Nombre_Alumno=:n, Fecha_Nacimento=:f, Teléfono=:t WHERE id_Alumno=:id");
        $u->execute([':n'=>$nombre,':f'=>$fecha,':t'=>$tel,':id'=>$id]);
        header("Location: tabla.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Editar Alumno</title>
<style>
body{font-family:Arial;padding:16px}
.btn{padding:6px 10px;background:#1976d2;color:white;text-decoration:none;border-radius:4px}
</style>
</head>
<body>

<h1>✏️ Editar Alumno</h1>
<a class="btn" href="tabla.php">Volver</a>

<?php if($mensaje): ?><p style="color:#b71c1c"><?= $mensaje ?></p><?php endif; ?>

<form method="POST" style="margin-top:16px;display:flex;gap:8px;flex-wrap:wrap">
    <input type="text" name="Nombre_Alumno" value="<?= htmlspecialchars($reg['Nombre_Alumno']) ?>" required>
    <input type="date" name="Fecha_Nacimento" value="<?= $reg['Fecha_Nacimento'] ?>" required>
    <input type="text" name="Teléfono" value="<?= $reg['Teléfono'] ?>" required>
    <button class="btn" type="submit" name="actualizar">Guardar cambios</button>
</form>

</body>
</html>
