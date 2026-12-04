<?php
session_start();

$titulo  = "Confirmación";
$estilos = ['estructura', 'formulario'];

// ¿La peticion llego por POST? (si entran directo por URL es GET -> acceso indebido)
$esPost = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';

$errores = [];
$datos   = [];

// Motivos validos + etiqueta legible y texto contextual de respuesta.
$motivos = [
    'general'    => ['label' => 'Consulta general', 'texto' => 'Vamos a responder tu consulta a la brevedad.'],
    'sugerencia' => ['label' => 'Sugerencia',        'texto' => '¡Gracias por tu sugerencia! La tendremos en cuenta.'],
    'error'      => ['label' => 'Reporte de error',  'texto' => 'Registramos tu reporte y lo vamos a revisar.'],
    'otro'       => ['label' => 'Otro',              'texto' => 'Recibimos tu mensaje y te contactaremos pronto.'],
];

if ($esPost) {
    // 1) Saneamiento: trim quita espacios accidentales al inicio y al final.
    $nombre   = trim($_POST['nombre']   ?? '');
    $apellido = trim($_POST['apellido'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $motivo   = trim($_POST['motivo']   ?? '');
    $mensaje  = trim($_POST['mensaje']  ?? '');

    // 2) Validaciones del lado del servidor.
    if ($nombre === '' || $apellido === '' || $email === '' || $mensaje === '') {
        $errores[] = 'Todos los campos obligatorios deben estar completos.';
    }
    if (strlen($nombre) < 2) {
        $errores[] = 'El nombre debe tener al menos 2 caracteres.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El correo electrónico no tiene un formato válido.';
    }
    if (!array_key_exists($motivo, $motivos)) {
        $errores[] = 'Seleccioná un motivo de contacto válido.';
    }

    // 3a) Si hubo errores, volvemos al formulario mostrando los mensajes y
    //     conservando lo que el usuario ya escribio (patron Post/Redirect/Get).
    if (!empty($errores)) {
        $_SESSION['errores'] = $errores;
        $_SESSION['old'] = [
            'nombre'   => $nombre,
            'apellido' => $apellido,
            'email'    => $email,
            'motivo'   => $motivo,
            'mensaje'  => $mensaje,
        ];
        header('Location: contacto.php');
        exit;
    }

    // 3b) Paso todo: guardamos los datos saneados para mostrar el resumen.
    //     htmlspecialchars se aplica al imprimir, para prevenir inyeccion de HTML/JS.
    $datos = [
        'nombre'   => $nombre,
        'apellido' => $apellido,
        'email'    => $email,
        'motivo'   => $motivo,
        'mensaje'  => $mensaje,
    ];
}

require_once __DIR__ . '/components/header.php';
?>
    <main>

        <section class="mensaje-centrado">
<?php if (!$esPost): ?>

            <p class="codigo-error">:(</p>
            <h2>Acceso no válido</h2>
            <p>
                Entraste directo a esta página, pero acá solo se llega enviando el
                formulario de contacto. No hay ningún mensaje para confirmar.
            </p>
            <a href="contacto.php" class="boton-enviar">Ir a contacto</a>

<?php else: ?>

            <h2>¡Gracias, <?= e($datos['nombre']) ?> <?= e($datos['apellido']) ?>!</h2>
            <p>
                Registramos tu consulta y te vamos a responder al correo
                <strong><?= e($datos['email']) ?></strong>.
                <?= e($motivos[$datos['motivo']]['texto']) ?>
            </p>

            <div class="resumen">
                <h3>Resumen de tu mensaje</h3>
                <p><strong>Nombre:</strong> <?= e($datos['nombre']) ?> <?= e($datos['apellido']) ?></p>
                <p><strong>Correo:</strong> <?= e($datos['email']) ?></p>
                <p><strong>Motivo:</strong> <?= e($motivos[$datos['motivo']]['label']) ?></p>
                <p><strong>Mensaje:</strong> <?= e($datos['mensaje']) ?></p>
            </div>

            <a href="index.php" class="boton-enviar">Volver al inicio</a>

<?php endif; ?>
        </section>

    </main>

<?php require_once __DIR__ . '/components/footer.php'; ?>
