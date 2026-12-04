<?php
// ============================================================
// Autenticacion simple del panel de administracion (por sesion)
// y helpers de mensajes flash.
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Credenciales del administrador (porton simple para el panel).
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'admin123');

// ¿Hay una sesion de admin activa?
function admin_logueado(): bool
{
    return !empty($_SESSION['admin']);
}

// Protege una pagina del panel: si no hay sesion, redirige al login.
function requerir_admin(): void
{
    if (!admin_logueado()) {
        header('Location: login.php');
        exit;
    }
}

// Guarda un mensaje flash (se muestra una sola vez en la proxima pagina).
function set_flash(string $tipo, string $texto): void
{
    $_SESSION['flash'] = ['tipo' => $tipo, 'texto' => $texto];
}

// Devuelve y limpia el mensaje flash, o null si no hay.
function get_flash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}
