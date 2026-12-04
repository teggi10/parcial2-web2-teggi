<?php
// ============================================================
// Conexión centralizada a la base de datos MySQL (MySQLi).
// La incluyen con require_once todas las páginas que usan la BD.
// ============================================================

$db_host   = 'localhost';
$db_user   = 'root';
$db_pass   = '';            // XAMPP: root sin contraseña por defecto
$db_nombre = 'guardianes_db';

$conexion = mysqli_connect($db_host, $db_user, $db_pass, $db_nombre);

// Control de errores: si la conexión falla, corta la ejecución con un mensaje claro.
if (!$conexion) {
    die('Error al conectar con la base de datos: ' . mysqli_connect_error());
}

// UTF-8 para acentos y caracteres especiales.
mysqli_set_charset($conexion, 'utf8mb4');
