<?php
require 'conexion.php';

$id = $_GET['id'] ?? null;
$data = [
    'Nombre' => '',
    'Creditos' => '',
    'Horas_Semana' => '',
    'Descripción' => ''
];

// SI ES EDICIÓN: CARGAR DATOS
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM materia WHERE id_materia = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();
}

// GUARDAR
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $Nombre = $_POST['Nombre'];
    $Creditos = $_POST['Creditos'];
    $Horas = $_POST['Horas_Semana'];
    $Descripcion = $_POST['Descripción'];

    if ($id) {
        // ACTUALIZAR
        $pdo->prepare("UPDATE materia
                       SET Nombre=?, Creditos=?, Horas_Semana=?, Descripción=?
                       WHERE id_materia=?")
            ->execute([$Nombre, $Creditos, $Horas, $Descripcion, $id]);
    } else {
        // INSERTAR
        $pdo->prepare("INSERT INTO materia (Nombre, Creditos, Horas_Semana, Descripción)
                       VALUES (?, ?, ?, ?)")
            ->execute([$Nombre, $Creditos, $Horas, $Descripcion]);
    }

    header("Location: materia.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= $id ? 'Editar Materia' : 'Nueva Materia' ?></title>
</head>
<body>

<h1><?= $id ? '✏ Editar Materia' : '➕ Nueva Materia' ?></h1>

<form method="POST">

    <label>Nombre:</label><br>
    <input type="text" name="Nombre" required value="<?= $data['Nombre'] ?>"><br><br>

    <label>Créditos:</label><br>
    <input type="number" name="Creditos" required value="<?= $data['Creditos'] ?>"><br><br>

    <label>Horas por semana:</label><br>
    <input type="number" name="Horas_Semana" required value="<?= $data['Horas_Semana'] ?>"><br><br>

    <label>Descripción:</label><br>
    <input type="text" name="Descripción" required value="<?= $data['Descripción'] ?>"><br><br>

    <button type="submit">💾 Guardar</button>
</form>

<br>
<a href="materia.php">⬅ Regresar</a>

</body>
</html>
