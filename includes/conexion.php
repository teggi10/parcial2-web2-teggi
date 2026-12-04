<?php
// ============================================================
// Conexión centralizada a la base de datos MySQL (MySQLi).
// Detecta el entorno: local (XAMPP) o nube (InfinityFree).
// En la nube, las credenciales reales se cargan desde includes/config.php,
// que NO se versiona por seguridad (ver includes/config.example.php).
// ============================================================

$host_actual = $_SERVER['HTTP_HOST'] ?? '';
$en_local    = ($host_actual === 'localhost' || strpos($host_actual, '127.0.0.1') !== false);

if ($en_local) {
    // --- XAMPP local ---
    $db_host   = 'localhost';
    $db_user   = 'root';
    $db_pass   = '';
    $db_nombre = 'guardianes_db';
} else {
    // --- Nube: credenciales reales fuera del repositorio ---
    require __DIR__ . '/config.php';
}

$conexion = mysqli_connect($db_host, $db_user, $db_pass, $db_nombre);

// Control de errores: si la conexión falla, corta con un mensaje claro.
if (!$conexion) {
    die('Error al conectar con la base de datos: ' . mysqli_connect_error());
}

// UTF-8 para acentos y caracteres especiales.
mysqli_set_charset($conexion, 'utf8mb4');
