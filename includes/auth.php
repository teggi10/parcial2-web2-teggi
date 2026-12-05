<?php
// ============================================================
// Autenticacion del panel de administracion (por sesion) +
// helpers de mensajes flash y de proteccion CSRF.
//
// Las credenciales NO viven en el codigo: se validan contra la
// tabla `usuarios`, que guarda la contrasena hasheada con bcrypt
// (password_hash) y se verifica con password_verify().
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ------------------------------------------------------------
// Login / sesion
// ------------------------------------------------------------

// Valida usuario + contrasena contra la tabla `usuarios`.
// Devuelve true si las credenciales son correctas.
function validar_login(mysqli $conexion, string $usuario, string $clave): bool
{
    $stmt = mysqli_prepare($conexion, "SELECT password FROM usuarios WHERE usuario = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 's', $usuario);
    mysqli_stmt_execute($stmt);
    $fila = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    // password_verify compara la clave en texto plano contra el hash guardado.
    return $fila !== null && password_verify($clave, $fila['password']);
}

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

// ------------------------------------------------------------
// Proteccion CSRF (Cross-Site Request Forgery)
// ------------------------------------------------------------

// Devuelve el token CSRF de la sesion (lo crea la primera vez).
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Campo oculto listo para pegar dentro de un <form>. El token es
// hexadecimal (sin caracteres especiales), asi que es seguro imprimirlo.
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

// Corta la ejecucion si el token del POST no coincide con el de la sesion.
// hash_equals compara en tiempo constante (evita ataques de temporizado).
function verificar_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Acción no autorizada: token de seguridad inválido.');
    }
}

// ------------------------------------------------------------
// Mensajes flash (se muestran una sola vez en la proxima pagina)
// ------------------------------------------------------------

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
