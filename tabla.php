<?php
require 'conexion.php'; // Debe definir $pdo

$mensaje = '';
$buscar = trim($_GET['buscar'] ?? '');
$orden = $_GET['orden'] ?? 'nombre_asc';

// ---------------- BORRAR ----------------
if (isset($_GET['borrar'])) {
    $id = $_GET['borrar'];
    $del = $pdo->prepare("DELETE FROM tabla WHERE id_Alumno = :id");
    $del->execute([':id' => $id]);
    header("Location: tabla.php");
    exit;
}

// ---------------- COPIAR ----------------
if (isset($_GET['copiar'])) {
    $id = $_GET['copiar'];

    $c = $pdo->prepare("SELECT * FROM tabla WHERE id_Alumno = :id LIMIT 1");
    $c->execute([':id' => $id]);
    $row = $c->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $ins = $pdo->prepare("INSERT INTO tabla (Nombre_Alumno, Fecha_Nacimento, Teléfono)
                              VALUES (:n, :f, :t)");
        $ins->execute([
            ':n' => $row['Nombre_Alumno'],
            ':f' => $row['Fecha_Nacimento'],
            ':t' => $row['Teléfono']
        ]);
        header("Location: tabla.php");
        exit;
    }
}

// ---------------- AGREGAR ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar'])) {
    $nombre = $_POST['Nombre_Alumno'];
    $fecha = $_POST['Fecha_Nacimento'];
    $tel = $_POST['Teléfono'];

    if (empty($nombre) || empty($fecha) || empty($tel)) {
        $mensaje = "⚠️ Todos los campos son obligatorios";
    } else {
        $ins = $pdo->prepare("INSERT INTO tabla (Nombre_Alumno, Fecha_Nacimento, Teléfono)
                              VALUES (:n, :f, :t)");
        $ins->execute([':n'=>$nombre, ':f'=>$fecha, ':t'=>$tel]);
        header("Location: tabla.php");
        exit;
    }
}

// ---------------- BUSCAR + ORDENAR ----------------
$sql = "SELECT * FROM tabla";
$params = [];

if ($buscar !== '') {
    $sql .= " WHERE (Nombre_Alumno LIKE :b OR Teléfono LIKE :b OR Fecha_Nacimento LIKE :b OR id_Alumno LIKE :b)";
    $params[':b'] = "%$buscar%";
}

switch ($orden) {
    case 'nombre_desc': $sql .= " ORDER BY Nombre_Alumno DESC"; break;
    case 'fecha_asc':   $sql .= " ORDER BY Fecha_Nacimento ASC"; break;
    case 'fecha_desc':  $sql .= " ORDER BY Fecha_Nacimento DESC"; break;
    default:            $sql .= " ORDER BY Nombre_Alumno ASC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$alumnos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Tabla de Alumnos</title>
<style>
body{font-family:Arial;padding:16px}
.table{border-collapse:collapse;width:100%;margin-top:12px}
.table th,.table td{border:1px solid #ddd;padding:8px}
.btn{padding:6px 10px;background:#1976d2;color:white;border-radius:4px;text-decoration:none}
.btn-red{background:#d32f2f}
input,select{padding:6px}
</style>
</head>
<body>

<h1>👥 Registro de Alumnos</h1>

<?php if ($mensaje): ?>
<p style="color:#b71c1c"><?php echo $mensaje; ?></p>
<?php endif; ?>

<!-- AGREGAR -->
<h3>➕ Agregar Alumno</h3>
<form method="POST" style="display:flex; gap:8px; flex-wrap:wrap">
    <input type="text" name="Nombre_Alumno" placeholder="Nombre completo" required>
    <input type="date" name="Fecha_Nacimento" required>
    <input type="text" name="Teléfono" placeholder="Teléfono" required>
    <button class="btn" type="submit" name="agregar">Agregar</button>
</form>

<hr>

<!-- BUSCAR / ORDEN -->
<form method="GET" style="display:flex; gap:8px; align-items:center;">
    <input type="text" name="buscar" placeholder="Buscar..." value="<?php echo $buscar; ?>">
    <select name="orden">
        <option value="nombre_asc"  <?php if($orden=='nombre_asc') echo 'selected'; ?>>Nombre ↑</option>
        <option value="nombre_desc" <?php if($orden=='nombre_desc') echo 'selected'; ?>>Nombre ↓</option>
        <option value="fecha_asc"   <?php if($orden=='fecha_asc') echo 'selected'; ?>>Fecha ↑</option>
        <option value="fecha_desc"  <?php if($orden=='fecha_desc') echo 'selected'; ?>>Fecha ↓</option>
    </select>
    <button class="btn" type="submit">Aplicar</button>
    <a href="tabla.php">Limpiar</a>
</form>

<!-- TABLA -->
<table class="table">
    <tr>
        <th>ID</th>
        <th>Alumno</th>
        <th>Fecha Nacimiento</th>
        <th>Teléfono</th>
        <th>Acciones</th>
    </tr>

    <?php if (count($alumnos)==0): ?>
        <tr><td colspan="5">Sin resultados</td></tr>
    <?php else: ?>
        <?php foreach ($alumnos as $a): ?>
        <tr>
            <td><?= $a['id_Alumno'] ?></td>
            <td><?= htmlspecialchars($a['Nombre_Alumno']) ?></td>
            <td><?= $a['Fecha_Nacimento'] ?></td>
            <td><?= $a['Teléfono'] ?></td>
            <td>
                <a class="btn" href="editar_tabla.php?id=<?= $a['id_Alumno'] ?>">Editar</a>
                <a class="btn" href="tabla.php?copiar=<?= $a['id_Alumno'] ?>">Copiar</a>
                <a class="btn btn-red"
                   onclick="return confirm('¿Eliminar alumno?')"
                   href="tabla.php?borrar=<?= $a['id_Alumno'] ?>">Borrar</a>
            </td>
        </tr>
        <?php endforeach; ?>
    <?php endif; ?>
</table>

</body>
</html>
