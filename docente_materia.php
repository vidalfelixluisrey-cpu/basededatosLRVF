<?php
// docente_materia.php
require 'conexion.php'; // debe definir $pdo (PDO)

$mensaje = '';

// ----------------- PARAMS (busqueda / orden) -----------------
$buscar = trim($_GET['buscar'] ?? '');
$orden = $_GET['orden'] ?? 'docente_asc'; // docente_asc, docente_desc, materia_asc, materia_desc, fecha_asc, fecha_desc

// ----------------- BORRAR -----------------
if (isset($_GET['borrar_dni']) && isset($_GET['borrar_mat'])) {
    $b_dni = $_GET['borrar_dni'];
    $b_mat = $_GET['borrar_mat'];

    $del = $pdo->prepare("DELETE FROM docente_materia WHERE id_DNI = :dni AND id_materia = :mat");
    $del->execute([':dni' => $b_dni, ':mat' => $b_mat]);

    header("Location: docente_materia.php");
    exit;
}

// ----------------- AGREGAR -----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar'])) {
    $id_DNI = $_POST['id_DNI'] ?? '';
    $id_materia = $_POST['id_materia'] ?? '';
    $fecha_asignacion = $_POST['fecha_asignacion'] ?? null;

    // Validaciones básicas
    if (empty($id_DNI) || empty($id_materia) || empty($fecha_asignacion)) {
        $mensaje = "⚠️ Todos los campos son obligatorios.";
    } else {
        // 1) existe docente?
        $s = $pdo->prepare("SELECT 1 FROM docente WHERE id_DNI = :dni LIMIT 1");
        $s->execute([':dni' => $id_DNI]);
        if ($s->fetchColumn() === false) {
            $mensaje = "❌ El docente (ID $id_DNI) no existe.";
        } else {
            // 2) existe materia?
            $s = $pdo->prepare("SELECT 1 FROM materia WHERE id_materia = :mat LIMIT 1");
            $s->execute([':mat' => $id_materia]);
            if ($s->fetchColumn() === false) {
                $mensaje = "❌ La materia (ID $id_materia) no existe.";
            } else {
                // 3) no esté duplicada
                $s = $pdo->prepare("SELECT 1 FROM docente_materia WHERE id_DNI = :dni AND id_materia = :mat LIMIT 1");
                $s->execute([':dni' => $id_DNI, ':mat' => $id_materia]);
                if ($s->fetchColumn() !== false) {
                    $mensaje = "⚠️ Esa asignación ya existe.";
                } else {
                    // Insertar
                    $ins = $pdo->prepare("INSERT INTO docente_materia (id_DNI, id_materia, fecha_asignacion)
                                          VALUES (:dni, :mat, :fecha)");
                    $ins->execute([':dni' => $id_DNI, ':mat' => $id_materia, ':fecha' => $fecha_asignacion]);
                    header("Location: docente_materia.php");
                    exit;
                }
            }
        }
    }
}

// ----------------- Consulta para selects (docentes y materias) -----------------
$docentesStmt = $pdo->query("SELECT id_DNI, Nombre_Docente, Apellidos_Docente FROM docente ORDER BY Apellidos_Docente, Nombre_Docente");
$docentes = $docentesStmt->fetchAll(PDO::FETCH_ASSOC);

$materiasStmt = $pdo->query("SELECT id_materia, Nombre FROM materia ORDER BY Nombre");
$materias = $materiasStmt->fetchAll(PDO::FETCH_ASSOC);

// ----------------- Construir consulta principal con JOINs, búsqueda y orden -----------------
$sqlBase = "SELECT dm.id_DNI, dm.id_materia, dm.fecha_asignacion,
                   d.Nombre_Docente, d.Apellidos_Docente,
                   m.Nombre AS Nombre_Materia
            FROM docente_materia dm
            LEFT JOIN docente d ON dm.id_DNI = d.id_DNI
            LEFT JOIN materia m ON dm.id_materia = m.id_materia";

$where = "";
$params = [];
if ($buscar !== '') {
    $where = " WHERE (d.Nombre_Docente LIKE :b OR d.Apellidos_Docente LIKE :b OR m.Nombre LIKE :b OR dm.id_DNI LIKE :b OR dm.id_materia LIKE :b)";
    $params[':b'] = "%$buscar%";
}

// orden
$orderBy = " ORDER BY d.Apellidos_Docente ASC, d.Nombre_Docente ASC";
switch ($orden) {
    case 'docente_desc': $orderBy = " ORDER BY d.Apellidos_Docente DESC, d.Nombre_Docente DESC"; break;
    case 'materia_asc':  $orderBy = " ORDER BY m.Nombre ASC"; break;
    case 'materia_desc': $orderBy = " ORDER BY m.Nombre DESC"; break;
    case 'fecha_asc':    $orderBy = " ORDER BY dm.fecha_asignacion ASC"; break;
    case 'fecha_desc':   $orderBy = " ORDER BY dm.fecha_asignacion DESC"; break;
}

// preparar y ejecutar
$stmt = $pdo->prepare($sqlBase . $where . $orderBy);
$stmt->execute($params);
$asignaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Docente - Materia</title>
<style>
body{font-family:Arial;padding:16px}
label{display:block;margin-top:8px}
input,select{padding:6px;margin-top:4px}
.table{border-collapse:collapse;width:100%;margin-top:12px}
.table th,.table td{border:1px solid #ddd;padding:8px;text-align:left}
.btn{display:inline-block;padding:6px 10px;background:#1976d2;color:#fff;border-radius:4px;text-decoration:none}
.warn{color:#b71c1c}
.small{font-size:0.9rem;color:#555}
.controls{display:flex;gap:8px;align-items:center;margin-top:8px}
</style>
</head>
<body>

<h1>📚 Asignaciones Docente ↔ Materia</h1>
<p><a class="btn" href="index.html">🏠 Volver</a></p>

<?php if ($mensaje): ?><p class="warn"><?php echo htmlspecialchars($mensaje); ?></p><?php endif; ?>

<!-- FORMULARIO AGREGAR -->
<h3>➕ Agregar asignación</h3>
<form method="POST" style="max-width:900px">
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <div style="flex:1">
            <label>Docente</label>
            <select name="id_DNI" required>
                <option value="">-- Seleccionar docente --</option>
                <?php foreach($docentes as $d): 
                    $text = $d['id_DNI'] . ' - ' . $d['Nombre_Docente'] . ' ' . $d['Apellidos_Docente'];
                ?>
                    <option value="<?php echo $d['id_DNI']; ?>"><?php echo htmlspecialchars($text); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="flex:1">
            <label>Materia</label>
            <select name="id_materia" required>
                <option value="">-- Seleccionar materia --</option>
                <?php foreach($materias as $m): ?>
                    <option value="<?php echo $m['id_materia']; ?>"><?php echo htmlspecialchars($m['id_materia'] . ' - ' . $m['Nombre']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div style="width:220px">
            <label>Fecha asignación</label>
            <input type="date" name="fecha_asignacion" required>
        </div>

        <div style="align-self:end">
            <button type="submit" name="agregar" class="btn">Agregar</button>
        </div>
    </div>
</form>

<hr>

<!-- BUSCADOR + ORDEN -->
<div class="controls">
    <form method="GET" style="display:flex;gap:8px;align-items:center">
        <input type="text" name="buscar" placeholder="Buscar docente, materia o ID..." value="<?php echo htmlspecialchars($buscar); ?>">
        <select name="orden">
            <option value="docente_asc" <?php if($orden=='docente_asc') echo 'selected'; ?>>Docente ↑</option>
            <option value="docente_desc" <?php if($orden=='docente_desc') echo 'selected'; ?>>Docente ↓</option>
            <option value="materia_asc" <?php if($orden=='materia_asc') echo 'selected'; ?>>Materia ↑</option>
            <option value="materia_desc" <?php if($orden=='materia_desc') echo 'selected'; ?>>Materia ↓</option>
            <option value="fecha_asc" <?php if($orden=='fecha_asc') echo 'selected'; ?>>Fecha ↑</option>
            <option value="fecha_desc" <?php if($orden=='fecha_desc') echo 'selected'; ?>>Fecha ↓</option>
        </select>
        <button class="btn" type="submit">Aplicar</button>
        <a href="docente_materia.php" class="small" style="margin-left:8px">Limpiar</a>
    </form>
</div>

<!-- TABLA -->
<h3 style="margin-top:12px">Listado (<?php echo count($asignaciones); ?>)</h3>
<div style="overflow:auto">
<table class="table">
    <thead>
        <tr>
            <th>Docente</th>
            <th>Materia</th>
            <th>Fecha asignación</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($asignaciones) === 0): ?>
            <tr><td colspan="4" class="small">No se encontraron registros.</td></tr>
        <?php else: ?>
            <?php foreach($asignaciones as $r): ?>
                <tr>
                    <td><?php echo htmlspecialchars($r['Nombre_Docente'] . ' ' . $r['Apellidos_Docente'] . " ({$r['id_DNI']})"); ?></td>
                    <td><?php echo htmlspecialchars($r['Nombre_Materia'] . " ({$r['id_materia']})"); ?></td>
                    <td><?php echo htmlspecialchars($r['fecha_asignacion']); ?></td>
                    <td>
                        <a class="btn" href="editar_docente_materia.php?id_DNI=<?php echo urlencode($r['id_DNI']); ?>&id_materia=<?php echo urlencode($r['id_materia']); ?>">Editar</a>
                        <a class="btn" style="background:#d32f2f;margin-left:6px"
                           href="docente_materia.php?borrar_dni=<?php echo urlencode($r['id_DNI']); ?>&borrar_mat=<?php echo urlencode($r['id_materia']); ?>"
                           onclick="return confirm('¿Eliminar asignación?')">Borrar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
</div>

</body>
</html>
