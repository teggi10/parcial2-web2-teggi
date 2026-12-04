<?php
// ============================================================
// Conexión centralizada a la base de datos MySQL (MySQLi).
// Detecta el entorno: local (XAMPP) o nube (InfinityFree).
// La incluyen con require_once todas las páginas que usan la BD.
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
    // --- InfinityFree (completar con los datos del panel "MySQL Databases") ---
    $db_host   = 'sqlXXX.infinityfree.com';
    $db_user   = 'if0_XXXXXXXX';
    $db_pass   = 'TU_PASSWORD_INFINITYFREE';
    $db_nombre = 'if0_XXXXXXXX_guardianes';
}

$conexion = mysqli_connect($db_host, $db_user, $db_pass, $db_nombre);

// Control de errores: si la conexión falla, corta la ejecución con un mensaje claro.
if (!$conexion) {
    die('Error al conectar con la base de datos: ' . mysqli_connect_error());
}

// UTF-8 para acentos y caracteres especiales.
mysqli_set_charset($conexion, 'utf8mb4');
