<?php
// editar_docente_materia.php
require 'conexion.php';
if (!isset($_GET['id_DNI']) || !isset($_GET['id_materia'])) {
    die("Faltan parámetros.");
}
$old_dni = $_GET['id_DNI'];
$old_mat = $_GET['id_materia'];

$mensaje = '';

// Obtener lista para selects
$docentes = $pdo->query("SELECT id_DNI, Nombre_Docente, Apellidos_Docente FROM docente ORDER BY Apellidos_Docente")->fetchAll(PDO::FETCH_ASSOC);
$materias = $pdo->query("SELECT id_materia, Nombre FROM materia ORDER BY Nombre")->fetchAll(PDO::FETCH_ASSOC);

// Cargar registro actual
$stmt = $pdo->prepare("SELECT * FROM docente_materia WHERE id_DNI = :dni AND id_materia = :mat LIMIT 1");
$stmt->execute([':dni' => $old_dni, ':mat' => $old_mat]);
$reg = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$reg) die("Asignación no encontrada.");

// Procesar actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['actualizar'])) {
    $new_dni = $_POST['id_DNI'];
    $new_mat = $_POST['id_materia'];
    $fecha = $_POST['fecha_asignacion'];

    // Validar existencia de docente y materia
    $v1 = $pdo->prepare("SELECT 1 FROM docente WHERE id_DNI = :dni LIMIT 1"); $v1->execute([':dni'=>$new_dni]);
    $v2 = $pdo->prepare("SELECT 1 FROM materia WHERE id_materia = :mat LIMIT 1"); $v2->execute([':mat'=>$new_mat]);

    if ($v1->fetchColumn() === false) {
        $mensaje = "❌ Docente no existe.";
    } elseif ($v2->fetchColumn() === false) {
        $mensaje = "❌ Materia no existe.";
    } else {
        // Si cambiaste la pareja y ya existe la nueva, evitar duplicado
        $check = $pdo->prepare("SELECT 1 FROM docente_materia WHERE id_DNI = :dni AND id_materia = :mat LIMIT 1");
        $check->execute([':dni'=>$new_dni, ':mat'=>$new_mat]);
        if ($check->fetchColumn() !== false && !($new_dni == $old_dni && $new_mat == $old_mat)) {
            $mensaje = "⚠️ Ya existe esa asignación.";
        } else {
            $u = $pdo->prepare("UPDATE docente_materia
                                SET id_DNI = :newdni, id_materia = :newmat, fecha_asignacion = :fecha
                                WHERE id_DNI = :olddni AND id_materia = :oldmat");
            $u->execute([
                ':newdni'=>$new_dni, ':newmat'=>$new_mat, ':fecha'=>$fecha,
                ':olddni'=>$old_dni, ':oldmat'=>$old_mat
            ]);
            header("Location: docente_materia.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Editar Asignación</title>
<style>body{font-family:Arial;padding:16px}.btn{padding:6px 10px;background:#1976d2;color:#fff;border-radius:4px;text-decoration:none}</style>
</head>
<body>
<h1>✏️ Editar Asignación</h1>
<p><a href="docente_materia.php" class="btn">⬅ Volver</a></p>
<?php if ($mensaje): ?><p style="color:#b71c1c"><?php echo htmlspecialchars($mensaje); ?></p><?php endif; ?>

<form method="POST" style="max-width:800px;display:grid;grid-template-columns:1fr 1fr 220px;gap:8px;align-items:end">
    <div>
        <label>Docente</label>
        <select name="id_DNI" required>
            <?php foreach($docentes as $d): $val = $d['id_DNI']; $txt = $d['id_DNI'].' - '.$d['Nombre_Docente'].' '.$d['Apellidos_Docente']; ?>
                <option value="<?php echo $val; ?>" <?php if ($val == $reg['id_DNI']) echo 'selected'; ?>><?php echo htmlspecialchars($txt); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label>Materia</label>
        <select name="id_materia" required>
            <?php foreach($materias as $m): $val = $m['id_materia']; $txt = $m['id_materia'].' - '.$m['Nombre']; ?>
                <option value="<?php echo $val; ?>" <?php if ($val == $reg['id_materia']) echo 'selected'; ?>><?php echo htmlspecialchars($txt); ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label>Fecha asignación</label>
        <input type="date" name="fecha_asignacion" value="<?php echo htmlspecialchars($reg['fecha_asignacion']); ?>" required>
    </div>

    <div style="grid-column:1 / span 3">
        <button type="submit" name="actualizar" class="btn">Guardar cambios</button>
    </div>
</form>
</body>
</html>
