<?php
require 'conexion.php';
if (!isset($_GET['id'])) die("ID de docente no especificado.");
$id = $_GET['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar'])) {
    $sql = "UPDATE `docente` SET
            `Nombre_Docente` = :nombre,
            `Apellidos_Docente` = :apellidos,
            `Fecha_Nacimiento` = :fn,
            `Dirección` = :direccion,
            `Teléfono` = :telefono,
            `Correo_Electronico` = :correo,
            `Fecha_Ingreso` = :fi,
            `especialidad` = :esp
        WHERE `id_DNI` = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre' => $_POST['Nombre_Docente'],
        ':apellidos' => $_POST['Apellidos_Docente'],
        ':fn' => $_POST['Fecha_Nacimiento'] ?: null,
        ':direccion' => $_POST['Dirección'] ?: null,
        ':telefono' => $_POST['Teléfono'] ?: null,
        ':correo' => $_POST['Correo_Electronico'] ?: null,
        ':fi' => $_POST['Fecha_Ingreso'] ?: null,
        ':esp' => $_POST['especialidad'] ?: null,
        ':id' => $id
    ]);
    header("Location: docente.php");
    exit;
}
$stmt = $pdo->prepare("SELECT * FROM `docente` WHERE `id_DNI` = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$d = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$d) die("Docente no encontrado.");
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Editar Docente</title><style>body{font-family:Arial;padding:18px}.btn{padding:6px 10px;background:#1976d2;color:#fff}</style></head>
<body>
<h1>✏️ Editar Docente (<?php echo htmlspecialchars($d['id_DNI']); ?>)</h1>
<p><a href="docente.php" class="btn">⬅ Volver</a></p>
<form method="POST" style="max-width:800px">
    <label>ID DNI</label><input value="<?php echo htmlspecialchars($d['id_DNI']); ?>" disabled><br>
    <label>Nombre</label><input name="Nombre_Docente" value="<?php echo htmlspecialchars($d['Nombre_Docente']); ?>" required><br>
    <label>Apellidos</label><input name="Apellidos_Docente" value="<?php echo htmlspecialchars($d['Apellidos_Docente']); ?>" required><br>
    <label>Fecha Nac</label><input type="date" name="Fecha_Nacimiento" value="<?php echo htmlspecialchars($d['Fecha_Nacimiento']); ?>"><br>
    <label>Dirección</label><input name="Dirección" value="<?php echo htmlspecialchars($d['Dirección']); ?>"><br>
    <label>Teléfono</label><input name="Teléfono" value="<?php echo htmlspecialchars($d['Teléfono']); ?>"><br>
    <label>Correo</label><input name="Correo_Electronico" value="<?php echo htmlspecialchars($d['Correo_Electronico']); ?>"><br>
    <label>Fecha Ingreso</label><input type="date" name="Fecha_Ingreso" value="<?php echo htmlspecialchars($d['Fecha_Ingreso']); ?>"><br>
    <label>Especialidad</label><input name="especialidad" value="<?php echo htmlspecialchars($d['especialidad']); ?>"><br><br>
    <button type="submit" name="actualizar" class="btn">Guardar Cambios</button>
</form>
</body>
</html>
