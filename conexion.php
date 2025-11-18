<?php
// conexion.php
// Crea $pdo (PDO) y $conexion (mysqli) para compatibilidad con ambos estilos.

// Configuración (ajusta si tu MySQL usa otro user/password)
$DB_HOST = 'localhost';
$DB_NAME = 'alumnos';    // tu base de datos
$DB_USER = 'root';
$DB_PASS = '';           // deja '' si no tienes contraseña
$DB_CHARSET = 'utf8mb4';

// --- PDO (usado por archivos que usan prepared statements PDO) ---
$pdo = null;
try {
    $dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset={$DB_CHARSET}";
    $pdoOptions = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, $pdoOptions);
} catch (PDOException $e) {
    // No detener el script aquí; mostramos mensaje minimal y seguimos intentando mysqli
    // Si quieres ver el error durante depuración, descomenta la línea siguiente:
    // die("Error PDO conexión: " . $e->getMessage());
    $pdo = null;
}

// --- mysqli (usado por archivos que usan mysqli procedural) ---
$conexion = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conexion) {
    // conexión fallida en mysqli
    // Para depuración descomenta:
    // die("Error MySQLi conexión: " . mysqli_connect_error());
}

// --- UTF-8 para mysqli ---
if ($conexion) {
    mysqli_set_charset($conexion, 'utf8mb4');
}

// --- Útil: verificar que al menos una conexión esté disponible ---
if ($pdo === null && $conexion === false) {
    // Si ambos fallaron, mostrar mensaje claro
    die("❌ Error: no fue posible conectar a la base de datos. Revisa credenciales y que MySQL esté corriendo.");
}

// Ahora tienes:
// - $pdo  : objeto PDO (si se pudo crear)
// - $conexion : recurso mysqli (si se pudo crear)

?>
