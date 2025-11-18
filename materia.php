<?php
require 'conexion.php';

// BORRAR
if (isset($_GET['borrar'])) {
    $id = $_GET['borrar'];
    $pdo->prepare("DELETE FROM materia WHERE id_materia = ?")->execute([$id]);
    header("Location: materia.php");
    exit;
}

// COPIAR
if (isset($_GET['copiar'])) {
    $id = $_GET['copiar'];

    $stmt = $pdo->prepare("SELECT * FROM materia WHERE id_materia = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();

    if ($data) {
        $pdo->prepare("INSERT INTO materia (Nombre, Creditos, Horas_Semana, Descripción)
                       VALUES (?, ?, ?, ?)")
            ->execute([
                $data['Nombre'],
                $data['Creditos'],
                $data['Horas_Semana'],
                $data['Descripción']
            ]);
    }

    header("Location: materia.php");
    exit;
}

// CONSULTA PRINCIPAL
$stmt = $pdo->query("SELECT * FROM materia ORDER BY id_materia ASC");
$materias = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Materias</title>
</head>
<body>
    <h1>📘 Lista de Materias</h1>

    <a href="editar_materia.php">➕ Añadir Nueva Materia</a> |
    <a href="index.html">🏠 Regresar al inicio</a>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID Materia</th>
            <th>Nombre</th>
            <th>Créditos</th>
            <th>Horas/Semana</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($materias as $m): ?>
            <tr>
                <td><?= $m['id_materia'] ?></td>
                <td><?= $m['Nombre'] ?></td>
                <td><?= $m['Creditos'] ?></td>
                <td><?= $m['Horas_Semana'] ?></td>
                <td><?= $m['Descripción'] ?></td>

                <td>
                    <a href="editar_materia.php?id=<?= $m['id_materia'] ?>">✏ Editar</a> |
                    <a href="materia.php?copiar=<?= $m['id_materia'] ?>">📄 Copiar</a> |
                    <a href="materia.php?borrar=<?= $m['id_materia'] ?>" onclick="return confirm('¿Seguro?')">🗑 Borrar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
