<?php
require 'conexion.php';

$buscar = trim($_GET['buscar'] ?? '');

// Eliminar
if (isset($_GET['eliminar'])) {
    $clave = $_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM `calificacion` WHERE `clave_Calificacion` = :clave");
    $stmt->execute([':clave' => $clave]);
    header("Location: calificacion.php");
    exit;
}

// Agregar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar'])) {
    $sql = "INSERT INTO `calificacion` (`clave_Calificacion`,`Fecha_Captura`,`id_DNI`,`id_materia`,`id_Alumno`,`Calificación`)
            VALUES (:clave,:fecha,:dni,:materia,:alumno,:cal)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':clave' => $_POST['clave_Calificacion'],
        ':fecha' => $_POST['Fecha_Captura'] ?: null,
        ':dni' => $_POST['id_DNI'],
        ':materia' => $_POST['id_materia'],
        ':alumno' => $_POST['id_Alumno'],
        ':cal' => $_POST['Calificación']
    ]);
    header("Location: calificacion.php");
    exit;
}

// Obtener listas para selects (alumnos, docentes, materias)
$alumnosStmt = $pdo->query("SELECT `id_Alumno`,`Nombre_Alumno`,`Apellido_Alumno` FROM `alumno` ORDER BY `Apellido_Alumno`");
$alumnosList = $alumnosStmt->fetchAll(PDO::FETCH_ASSOC);

$docentesStmt = $pdo->query("SELECT `id_DNI`,`Nombre_Docente`,`Apellidos_Docente` FROM `docente` ORDER BY `Apellidos_Docente`");
$docentesList = $docentesStmt->fetchAll(PDO::FETCH_ASSOC);

$materiasStmt = $pdo->query("SELECT `id_materia`,`Nombre` FROM `materia` ORDER BY `Nombre`");
$materiasList = $materiasStmt->fetchAll(PDO::FETCH_ASSOC);

// Consultar calificaciones con JOINs
$sqlBase = "SELECT c.*, a.Nombre_Alumno AS AlumnoNom, a.Apellido_Alumno AS AlumnoApe, m.Nombre AS MateriaNom, d.Nombre_Docente AS DocNom, d.Apellidos_Docente AS DocApe
            FROM `calificacion` c
            LEFT JOIN `alumno` a ON c.id_Alumno = a.id_Alumno
            LEFT JOIN `materia` m ON c.id_materia = m.id_materia
            LEFT JOIN `docente` d ON c.id_DNI = d.id_DNI";

if ($buscar !== '') {
    $sql = $sqlBase . " WHERE c.clave_Calificacion LIKE :b OR a.Nombre_Alumno LIKE :b OR a.Apellido_Alumno LIKE :b OR m.Nombre LIKE :b OR d.Nombre_Docente LIKE :b ORDER BY c.Fecha_Captura DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':b' => "%$buscar%"]);
} else {
    $sql = $sqlBase . " ORDER BY c.Fecha_Captura DESC";
    $stmt = $pdo->query($sql);
}
$lista = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Calificaciones</title>
<style>body{font-family:Arial;padding:18px}.btn{padding:6px 10px;background:#2e7d32;color:#fff;text-decoration:none;border-radius:5px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ddd;padding:8px;text-align:left}</style>
</head>
<body>
<h1>💯 Gestión de Calificaciones</h1>
<p><a href="index.html" class="btn">⬅ Volver</a></p>

<form method="GET" style="margin-top:8px">
    <input type="text" name="buscar" placeholder="Buscar por clave, alumno, materia o docente..." value="<?php echo htmlspecialchars($buscar); ?>">
    <button class="btn">Buscar</button>
    <a href="calificacion.php" style="margin-left:8px">Mostrar todo</a>
</form>

<h2 style="margin-top:12px">➕ Agregar Calificación</h2>
<form method="POST" style="display:grid;grid-template-columns:repeat(6,1fr);gap:8px;align-items:end">
    <div>
        <label>Clave</label>
        <input name="clave_Calificacion" required>
    </div>
    <div>
        <label>Fecha</label>
        <input type="date" name="Fecha_Captura">
    </div>
    <div>
        <label>Docente</label>
        <select name="id_DNI" required>
            <option value="">-- Seleccionar --</option>
            <?php foreach($docentesList as $doc): ?>
                <option value="<?php echo $doc['id_DNI']; ?>"><?php echo $doc['id_DNI'] . ' - ' . $doc['Nombre_Docente'] . ' ' . $doc['Apellidos_Docente']; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label>Materia</label>
        <select name="id_materia" required>
            <option value="">-- Seleccionar --</option>
            <?php foreach($materiasList as $m): ?>
                <option value="<?php echo $m['id_materia']; ?>"><?php echo $m['id_materia'] . ' - ' . $m['Nombre']; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label>Alumno</label>
        <select name="id_Alumno" required>
            <option value="">-- Seleccionar --</option>
            <?php foreach($alumnosList as $al): ?>
                <option value="<?php echo $al['id_Alumno']; ?>"><?php echo $al['id_Alumno'] . ' - ' . $al['Nombre_Alumno'] . ' ' . $al['Apellido_Alumno']; ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label>Calificación</label>
        <input type="number" name="Calificación" min="0" max="10" required>
    </div>
    <div style="grid-column:1 / span 6">
        <button class="btn" name="agregar">Agregar</button>
    </div>
</form>

<hr>

<h2>Lista de Calificaciones (<?php echo count($lista); ?>)</h2>
<div style="overflow:auto">
<table>
    <thead>
        <tr><th>Clave</th><th>Fecha</th><th>Alumno</th><th>Materia</th><th>Docente</th><th>Calificación</th><th>Acciones</th></tr>
    </thead>
    <tbody>
    <?php foreach($lista as $c): ?>
        <tr>
            <td><?php echo htmlspecialchars($c['clave_Calificacion']); ?></td>
            <td><?php echo htmlspecialchars($c['Fecha_Captura']); ?></td>
            <td><?php echo htmlspecialchars(($c['AlumnoNom'] ?? '') . ' ' . ($c['AlumnoApe'] ?? '')); ?></td>
            <td><?php echo htmlspecialchars($c['MateriaNom']); ?></td>
            <td><?php echo htmlspecialchars(($c['DocNom'] ?? '') . ' ' . ($c['DocApe'] ?? '')); ?></td>
            <td><?php echo htmlspecialchars($c['Calificación']); ?></td>
            <td>
                <a class="btn" href="editar_calificacion.php?clave=<?php echo urlencode($c['clave_Calificacion']); ?>">Editar</a>
                <a class="btn" href="calificacion.php?eliminar=<?php echo urlencode($c['clave_Calificacion']); ?>"
                   style="background:#d32f2f;margin-left:6px" onclick="return confirm('¿Eliminar calificación?')">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
</body>
</html>
