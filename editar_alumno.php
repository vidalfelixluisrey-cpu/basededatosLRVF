<?php
require 'conexion.php';

$mensaje = '';
if (!isset($_GET['id'])) {
    die("ID de alumno no especificado.");
}
$id = $_GET['id'];

// Procesar actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar_alumno'])) {
    $sql = "UPDATE `alumno` SET
                `Nombre_Alumno` = :nombre,
                `Apellido_Alumno` = :apellido,
                `Fecha_Nacimento` = :fecha,
                `Dirección` = :direccion,
                `Teléfono` = :telefono,
                `Correo_Electronico` = :correo,
                `sexo` = :sexo
            WHERE `id_Alumno` = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nombre' => $_POST['Nombre_Alumno'],
        ':apellido' => $_POST['Apellido_Alumno'],
        ':fecha' => $_POST['Fecha_Nacimento'] ?: null,
        ':direccion' => $_POST['Dirección'] ?: null,
        ':telefono' => $_POST['Teléfono'] ?: null,
        ':correo' => $_POST['Correo_Electronico'] ?: null,
        ':sexo' => $_POST['sexo'] ?: null,
        ':id' => $id
    ]);
    $mensaje = "✅ Alumno actualizado correctamente.";
    // recarga datos
    header("Location: editar_alumno.php?id=" . urlencode($id));
    exit;
}

// Cargar datos actuales
$stmt = $pdo->prepare("SELECT * FROM `alumno` WHERE `id_Alumno` = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$alumno = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$alumno) die("Alumno no encontrado.");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Editar Alumno</title>
<style>body{font-family:Arial;padding:18px}.btn{padding:6px 10px;background:#1976d2;color:#fff;text-decoration:none;border-radius:5px}</style>
</head>
<body>
<h1>✏️ Editar Alumno (<?php echo htmlspecialchars($alumno['id_Alumno']); ?>)</h1>
<p><a href="alumno.php" class="btn">⬅ Volver a lista</a></p>

<?php if ($mensaje): ?><p style="color:green"><?php echo htmlspecialchars($mensaje); ?></p><?php endif; ?>

<form method="POST" style="max-width:720px">
    <input type="hidden" name="actualizar_alumno" value="1">
    <label>Matrícula (ID)</label>
    <input type="text" value="<?php echo htmlspecialchars($alumno['id_Alumno']); ?>" disabled><br>

    <label>Nombre(s)</label>
    <input type="text" name="Nombre_Alumno" value="<?php echo htmlspecialchars($alumno['Nombre_Alumno']); ?>" required><br>

    <label>Apellidos</label>
    <input type="text" name="Apellido_Alumno" value="<?php echo htmlspecialchars($alumno['Apellido_Alumno']); ?>" required><br>

    <label>Fecha de Nacimiento</label>
    <input type="date" name="Fecha_Nacimento" value="<?php echo htmlspecialchars($alumno['Fecha_Nacimento']); ?>"><br>

    <label>Dirección</label>
    <input type="text" name="Dirección" value="<?php echo htmlspecialchars($alumno['Dirección']); ?>"><br>

    <label>Teléfono</label>
    <input type="text" name="Teléfono" value="<?php echo htmlspecialchars($alumno['Teléfono']); ?>"><br>

    <label>Correo Electrónico</label>
    <input type="email" name="Correo_Electronico" value="<?php echo htmlspecialchars($alumno['Correo_Electronico']); ?>"><br>

    <label>Sexo</label>
    <select name="sexo" required>
        <option value="H" <?php if ($alumno['sexo']=='H') echo 'selected'; ?>>H - Hombre</option>
        <option value="F" <?php if ($alumno['sexo']=='F') echo 'selected'; ?>>F - Mujer</option>
    </select><br><br>

    <button type="submit" class="btn">Guardar Cambios</button>
</form>
</body>
</html>
