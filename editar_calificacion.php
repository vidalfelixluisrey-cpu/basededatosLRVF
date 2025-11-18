<?php
require 'conexion.php';
if (!isset($_GET['clave'])) die("Clave no especificada.");
$clave = $_GET['clave'];

// Procesar guardado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar'])) {
    $sql = "UPDATE `calificacion` SET
                `Fecha_Captura` = :fecha,
                `id_DNI` = :dni,
                `id_materia` = :materia,
                `id_Alumno` = :alumno,
                `Calificación` = :cal
            WHERE `clave_Calificacion` = :clave";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':fecha' => $_POST['Fecha_Captura'] ?: null,
        ':dni' => $_POST['id_DNI'],
        ':materia' => $_POST['id_materia'],
        ':alumno' => $_POST['id_Alumno'],
        ':cal' => $_POST['Calificación'],
        ':clave' => $clave
    ]);
    header("Location: calificacion.php");
    exit;
}

// Cargar datos
$stmt = $pdo->prepare("SELECT * FROM `calificacion` WHERE `clave_Calificacion` = :clave LIMIT 1");
$stmt->execute([':clave' => $clave]);
$cal = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$cal) die("Calificación no encontrada.");

// Listas para selects
$alumnos = $pdo->query("SELECT `id_Alumno`,`Nombre_Alumno`,`Apellido_Alumno` FROM `alumno` ORDER BY `Apellido_Alumno`")->fetchAll(PDO::FETCH_ASSOC);
$docentes = $pdo->query("SELECT `id_DNI`,`Nombre_Docente`,`Apellidos_Docente` FROM `docente` ORDER BY `Apellidos_Docente`")->fetchAll(PDO::FETCH_ASSOC);
$materias = $pdo->query("SELECT `id_materia`,`Nombre` FROM `materia` ORDER BY `Nombre`")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="utf-8"><title>Editar Calificación</title>
<style>body{font-family:Arial;padding:18px}.btn{padding:6px 10px;background:#2e7d32;color:#fff;border-radius:5px}</style>
</head>
<body>
<h1>✏️ Editar Calificación (<?php echo htmlspecialchars($cal['clave_Calificacion']); ?>)</h1>
<p><a href="calificacion.php" class="btn">⬅ Volver</a></p>

<form method="POST" style="max-width:900px;display:grid;grid-template-columns:repeat(2,1fr);gap:8px">
    <div><label>Clave</label><input value="<?php echo htmlspecialchars($cal['clave_Calificacion']); ?>" disabled></div>
    <div><label>Fecha</label><input type="date" name="Fecha_Captura" value="<?php echo htmlspecialchars($cal['Fecha_Captura']); ?>"></div>

    <div>
        <label>Docente</label>
        <select name="id_DNI" required>
            <?php foreach($docentes as $d): $val = $d['id_DNI']; ?>
                <option value="<?php echo $val; ?>" <?php if ($val == $cal['id_DNI']) echo 'selected'; ?>>
                    <?php echo $val . ' - ' . $d['Nombre_Docente'] . ' ' . $d['Apellidos_Docente']; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label>Materia</label>
        <select name="id_materia" required>
            <?php foreach($materias as $m): $val = $m['id_materia']; ?>
                <option value="<?php echo $val; ?>" <?php if ($val == $cal['id_materia']) echo 'selected'; ?>>
                    <?php echo $val . ' - ' . $m['Nombre']; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label>Alumno</label>
        <select name="id_Alumno" required>
            <?php foreach($alumnos as $al): $val = $al['id_Alumno']; ?>
                <option value="<?php echo $val; ?>" <?php if ($val == $cal['id_Alumno']) echo 'selected'; ?>>
                    <?php echo $val . ' - ' . $al['Nombre_Alumno'] . ' ' . $al['Apellido_Alumno']; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label>Calificación</label>
        <input type="number" name="Calificación" min="0" max="10" value="<?php echo htmlspecialchars($cal['Calificación']); ?>" required>
    </div>

    <div style="grid-column:1 / span 2;margin-top:10px">
        <button class="btn" name="guardar">Guardar Cambios</button>
    </div>
</form>
</body>
</html>
