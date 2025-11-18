<?php
require 'conexion.php';

$mensaje = '';
$busqueda = trim($_GET['buscar'] ?? '');

// --- Eliminar ---
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM `alumno` WHERE `id_Alumno` = :id");
    $stmt->execute([':id' => $id]);
    header("Location: alumno.php");
    exit;
}

// --- Agregar ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar'])) {
    $sql = "INSERT INTO `alumno` (`id_Alumno`,`Nombre_Alumno`,`Apellido_Alumno`,`Fecha_Nacimento`,`Dirección`,`Teléfono`,`Correo_Electronico`,`sexo`)
            VALUES (:id,:nombre,:apellido,:fecha,:direccion,:telefono,:correo,:sexo)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $_POST['id_Alumno'],
        ':nombre' => $_POST['Nombre_Alumno'],
        ':apellido' => $_POST['Apellido_Alumno'],
        ':fecha' => $_POST['Fecha_Nacimento'] ?: null,
        ':direccion' => $_POST['Dirección'] ?: null,
        ':telefono' => $_POST['Teléfono'] ?: null,
        ':correo' => $_POST['Correo_Electronico'] ?: null,
        ':sexo' => $_POST['sexo'] ?: null
    ]);
    header("Location: alumno.php");
    exit;
}

// --- Consultar (buscar o listar todo) ---
if ($busqueda !== '') {
    $stmt = $pdo->prepare("SELECT * FROM `alumno` WHERE `id_Alumno` LIKE :b OR `Nombre_Alumno` LIKE :b OR `Apellido_Alumno` LIKE :b ORDER BY `Apellido_Alumno`, `Nombre_Alumno`");
    $stmt->execute([':b' => "%$busqueda%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM `alumno` ORDER BY `Apellido_Alumno`, `Nombre_Alumno`");
}
$alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Alumnos</title>
<style>
body{font-family:Arial;padding:18px}
table{width:100%;border-collapse:collapse;margin-top:12px}
th,td{border:1px solid #ddd;padding:8px;text-align:left}
th{background:#f4f4f4}
.form-row{display:grid;grid-template-columns: repeat(2,1fr);gap:8px}
.btn{padding:6px 10px;border-radius:5px;background:#1976d2;color:#fff;text-decoration:none}
.small{font-size:13px;color:#555}
</style>
</head>
<body>
<h1>👨‍🎓 Gestión de Alumnos</h1>
<p><a href="index.html" class="btn">⬅ Volver</a></p>

<!-- Buscador -->
<form method="GET" style="margin-top:10px;">
    <input type="text" name="buscar" placeholder="Buscar por matrícula, nombre o apellido..." value="<?php echo htmlspecialchars($busqueda); ?>" style="width:360px;padding:6px;">
    <button type="submit" class="btn">Buscar</button>
    <a href="alumno.php" style="margin-left:8px;">Mostrar todo</a>
</form>

<!-- Form Agregar -->
<h2 style="margin-top:18px">➕ Añadir Nuevo Alumno</h2>
<form method="POST">
    <div class="form-row">
        <div>
            <label>Matrícula (ID)</label>
            <input type="number" name="id_Alumno" required>
        </div>
        <div>
            <label>Sexo</label>
            <select name="sexo" required>
                <option value="">--</option>
                <option value="H">H</option>
                <option value="F">F</option>
            </select>
        </div>

        <div>
            <label>Nombre(s)</label>
            <input type="text" name="Nombre_Alumno" required>
        </div>
        <div>
            <label>Apellidos</label>
            <input type="text" name="Apellido_Alumno" required>
        </div>

        <div>
            <label>Fecha de Nacimiento</label>
            <input type="date" name="Fecha_Nacimento">
        </div>
        <div>
            <label>Teléfono</label>
            <input type="text" name="Teléfono">
        </div>

        <div>
            <label>Dirección</label>
            <input type="text" name="Dirección">
        </div>
        <div>
            <label>Correo Electrónico</label>
            <input type="email" name="Correo_Electronico">
        </div>
    </div>

    <div style="margin-top:8px;">
        <button type="submit" name="agregar" class="btn">Guardar Nuevo Alumno</button>
    </div>
</form>

<hr>

<h2>Lista de Alumnos (<?php echo count($alumnos); ?>)</h2>
<?php if (count($alumnos) === 0): ?>
    <p class="small">No hay alumnos registrados.</p>
<?php else: ?>
    <div style="overflow-x:auto">
    <table>
        <thead>
            <tr>
                <th>Matrícula</th>
                <th>Nombre Completo</th>
                <th>F. Nac.</th>
                <th>Dirección</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Sexo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($alumnos as $a): ?>
            <tr>
                <td><?php echo htmlspecialchars($a['id_Alumno']); ?></td>
                <td><?php echo htmlspecialchars($a['Nombre_Alumno'].' '.$a['Apellido_Alumno']); ?></td>
                <td><?php echo htmlspecialchars($a['Fecha_Nacimento']); ?></td>
                <td><?php echo htmlspecialchars($a['Dirección']); ?></td>
                <td><?php echo htmlspecialchars($a['Teléfono']); ?></td>
                <td><?php echo htmlspecialchars($a['Correo_Electronico']); ?></td>
                <td><?php echo htmlspecialchars($a['sexo']); ?></td>
                <td>
                    <a class="btn" href="editar_alumno.php?id=<?php echo urlencode($a['id_Alumno']); ?>">Editar</a>
                    <a class="btn" href="alumno.php?eliminar=<?php echo urlencode($a['id_Alumno']); ?>"
                       onclick="return confirm('¿Confirmar eliminación del alumno <?php echo htmlspecialchars($a['Nombre_Alumno'].' '.$a['Apellido_Alumno']); ?>?')"
                       style="background:#d32f2f;margin-left:6px">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>

</body>
</html>
