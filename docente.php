<?php
require 'conexion.php';

$buscar = trim($_GET['buscar'] ?? '');

// Eliminar
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $stmt = $pdo->prepare("DELETE FROM `docente` WHERE `id_DNI` = :id");
    $stmt->execute([':id' => $id]);
    header("Location: docente.php");
    exit;
}

// Agregar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar'])) {
    $sql = "INSERT INTO `docente` (`id_DNI`,`Nombre_Docente`,`Apellidos_Docente`,`Fecha_Nacimiento`,`Dirección`,`Teléfono`,`Correo_Electronico`,`Fecha_Ingreso`,`especialidad`)
            VALUES (:id,:nombre,:apellidos,:fn,:direccion,:telefono,:correo,:fi,:esp)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $_POST['id_DNI'],
        ':nombre' => $_POST['Nombre_Docente'],
        ':apellidos' => $_POST['Apellidos_Docente'],
        ':fn' => $_POST['Fecha_Nacimiento'] ?: null,
        ':direccion' => $_POST['Dirección'] ?: null,
        ':telefono' => $_POST['Teléfono'] ?: null,
        ':correo' => $_POST['Correo_Electronico'] ?: null,
        ':fi' => $_POST['Fecha_Ingreso'] ?: null,
        ':esp' => $_POST['especialidad'] ?: null
    ]);
    header("Location: docente.php");
    exit;
}

// Buscar / Listar
if ($buscar !== '') {
    $stmt = $pdo->prepare("SELECT * FROM `docente` WHERE `id_DNI` LIKE :b OR `Nombre_Docente` LIKE :b OR `Apellidos_Docente` LIKE :b ORDER BY `Apellidos_Docente`, `Nombre_Docente`");
    $stmt->execute([':b' => "%$buscar%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM `docente` ORDER BY `Apellidos_Docente`, `Nombre_Docente`");
}
$docentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Docentes</title>
<style>body{font-family:Arial;padding:18px}.btn{padding:6px 10px;background:#1976d2;color:#fff;text-decoration:none;border-radius:5px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ddd;padding:8px}</style>
</head>
<body>
<h1>👨‍🏫 Gestión de Docentes</h1>
<p><a href="index.html" class="btn">⬅ Volver</a></p>

<form method="GET" style="margin-top:10px;">
    <input type="text" name="buscar" placeholder="Buscar por DNI, nombre o apellido..." value="<?php echo htmlspecialchars($buscar); ?>">
    <button class="btn">Buscar</button>
    <a href="docente.php" style="margin-left:8px">Mostrar todo</a>
</form>

<h2 style="margin-top:14px">➕ Añadir Docente</h2>
<form method="POST" style="max-width:860px">
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:8px">
        <div><label>ID DNI</label><input name="id_DNI" required></div>
        <div><label>Fecha Ingreso</label><input type="date" name="Fecha_Ingreso"></div>
        <div><label>Nombre</label><input name="Nombre_Docente" required></div>
        <div><label>Especialidad</label><input name="especialidad"></div>
        <div><label>Apellidos</label><input name="Apellidos_Docente" required></div>
        <div><label>Teléfono</label><input name="Teléfono"></div>
        <div><label>Fecha Nacimiento</label><input type="date" name="Fecha_Nacimiento"></div>
        <div><label>Correo</label><input type="email" name="Correo_Electronico"></div>
        <div style="grid-column:1 / span 2"><button type="submit" name="agregar" class="btn">Guardar Docente</button></div>
    </div>
</form>

<hr>

<h2>Lista de Docentes (<?php echo count($docentes); ?>)</h2>
<table>
    <thead>
        <tr><th>DNI</th><th>Nombre</th><th>Apellidos</th><th>Especialidad</th><th>Teléfono</th><th>Correo</th><th>Acciones</th></tr>
    </thead>
    <tbody>
    <?php foreach ($docentes as $d): ?>
        <tr>
            <td><?php echo htmlspecialchars($d['id_DNI']); ?></td>
            <td><?php echo htmlspecialchars($d['Nombre_Docente']); ?></td>
            <td><?php echo htmlspecialchars($d['Apellidos_Docente']); ?></td>
            <td><?php echo htmlspecialchars($d['especialidad']); ?></td>
            <td><?php echo htmlspecialchars($d['Teléfono']); ?></td>
            <td><?php echo htmlspecialchars($d['Correo_Electronico']); ?></td>
            <td>
                <a class="btn" href="editar_docente.php?id=<?php echo urlencode($d['id_DNI']); ?>">Editar</a>
                <a class="btn" href="docente.php?eliminar=<?php echo urlencode($d['id_DNI']); ?>" style="background:#d32f2f;margin-left:6px"
                   onclick="return confirm('¿Eliminar docente?')">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</body>
</html>
