<?php
require_once __DIR__ . '/../includes/auth.php';

// Si ya esta logueado, directo al panel.
if (admin_logueado()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave   = $_POST['password'] ?? '';

    if ($usuario === '' || $clave === '') {
        $error = 'Completá usuario y contraseña.';
    } elseif ($usuario === ADMIN_USER && $clave === ADMIN_PASS) {
        session_regenerate_id(true);   // previene fijacion de sesion
        $_SESSION['admin'] = true;
        set_flash('exito', 'Bienvenido al panel de administración.');
        header('Location: index.php');
        exit;
    } else {
        $error = 'Usuario o contraseña incorrectos.';
    }
}

$titulo  = "Login Admin";
$activa  = "admin";
$estilos = ['estructura', 'formulario'];
$base    = '../';
require_once __DIR__ . '/../components/header.php';
?>
    <main>

        <section>
            <h2>Acceso al panel</h2>
<?php if ($error !== ''): ?>
            <ul class="lista-errores">
                <li><?= e($error) ?></li>
            </ul>
<?php endif; ?>
            <form class="formulario" method="POST" action="login.php">
                <div class="campo">
                    <label for="usuario">Usuario</label>
                    <input type="text" id="usuario" name="usuario" required value="<?= e($_POST['usuario'] ?? '') ?>">
                </div>
                <div class="campo">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="boton-enviar">Ingresar</button>
            </form>
            <p style="margin-top:16px; color: var(--texto-suave); font-size: 0.85rem;">
                Usuario de prueba: <strong>admin</strong> / <strong>admin123</strong>
            </p>
        </section>

    </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
