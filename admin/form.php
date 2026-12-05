<?php
require_once __DIR__ . '/../includes/auth.php';
requerir_admin();
require_once __DIR__ . '/../includes/conexion.php';

$id        = (int) ($_GET['id'] ?? 0);
$esEdicion = $id > 0;
$errores   = [];

// Valores por defecto (alta).
$actor = ['nombre' => '', 'personaje' => '', 'descripcion' => '', 'imagen' => '', 'tipo' => 'principal', 'destacado' => 0];

// En edicion (al abrir, no al postear): cargar el actor con consulta preparada.
if ($esEdicion && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $stmt = mysqli_prepare($conexion, "SELECT * FROM actores WHERE id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $fila = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$fila) {
        set_flash('error', 'El actor solicitado no existe.');
        header('Location: index.php');
        exit;
    }
    $actor = $fila;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificar_csrf();   // el POST debe traer el token valido de la sesion

    // Saneamiento + recoleccion
    $actor['nombre']      = trim($_POST['nombre'] ?? '');
    $actor['personaje']   = trim($_POST['personaje'] ?? '');
    $actor['descripcion'] = trim($_POST['descripcion'] ?? '');
    $actor['imagen']      = trim($_POST['imagen'] ?? '');
    $actor['tipo']        = ($_POST['tipo'] ?? 'principal') === 'secundario' ? 'secundario' : 'principal';
    $actor['destacado']   = isset($_POST['destacado']) ? 1 : 0;

    // Validaciones en el servidor
    if (empty($actor['nombre']))      { $errores[] = 'El nombre es obligatorio.'; }
    elseif (strlen($actor['nombre']) < 2) { $errores[] = 'El nombre debe tener al menos 2 caracteres.'; }
    if (empty($actor['personaje']))   { $errores[] = 'El personaje es obligatorio.'; }
    if (empty($actor['descripcion'])) { $errores[] = 'La descripción es obligatoria.'; }
    if (empty($actor['imagen']))      { $actor['imagen'] = 'img/poster.jpg'; }   // imagen por defecto

    if (empty($errores)) {
        if ($esEdicion) {
            $sql  = "UPDATE actores SET nombre=?, personaje=?, descripcion=?, imagen=?, tipo=?, destacado=? WHERE id=?";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, 'sssssii', $actor['nombre'], $actor['personaje'], $actor['descripcion'], $actor['imagen'], $actor['tipo'], $actor['destacado'], $id);
            mysqli_stmt_execute($stmt);
            set_flash('exito', 'Actor actualizado correctamente.');
        } else {
            $sql  = "INSERT INTO actores (nombre, personaje, descripcion, imagen, tipo, destacado) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conexion, $sql);
            mysqli_stmt_bind_param($stmt, 'sssssi', $actor['nombre'], $actor['personaje'], $actor['descripcion'], $actor['imagen'], $actor['tipo'], $actor['destacado']);
            mysqli_stmt_execute($stmt);
            set_flash('exito', 'Actor agregado correctamente.');
        }
        header('Location: index.php');
        exit;
    }
}

$titulo  = $esEdicion ? "Editar actor" : "Agregar actor";
$activa  = "admin";
$estilos = ['estructura', 'componentes', 'formulario'];
$base    = '../';
require_once __DIR__ . '/../components/header.php';
?>
    <main>

        <section>
            <h2><?= $esEdicion ? 'Editar actor' : 'Agregar actor' ?></h2>
<?php if (!empty($errores)): ?>
            <ul class="lista-errores">
<?php foreach ($errores as $err): ?>
                <li><?= e($err) ?></li>
<?php endforeach; ?>
            </ul>
<?php endif; ?>
            <form class="formulario" method="POST" action="form.php<?= $esEdicion ? '?id=' . $id : '' ?>">
                <?= csrf_field() ?>
                <div class="campo">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" required value="<?= e($actor['nombre']) ?>">
                </div>
                <div class="campo">
                    <label for="personaje">Personaje</label>
                    <input type="text" id="personaje" name="personaje" required value="<?= e($actor['personaje']) ?>">
                </div>
                <div class="campo">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion" rows="4" required><?= e($actor['descripcion']) ?></textarea>
                </div>
                <div class="campo">
                    <label for="imagen">Ruta de imagen</label>
                    <input type="text" id="imagen" name="imagen" placeholder="img/archivo.jpg" value="<?= e($actor['imagen']) ?>">
                </div>
                <div class="campo">
                    <label for="tipo">Tipo</label>
                    <select id="tipo" name="tipo">
                        <option value="principal"  <?= $actor['tipo'] === 'principal'  ? 'selected' : '' ?>>Principal</option>
                        <option value="secundario" <?= $actor['tipo'] === 'secundario' ? 'selected' : '' ?>>Secundario</option>
                    </select>
                </div>
                <div class="campo campo-check">
                    <label>
                        <input type="checkbox" name="destacado" value="1" <?= $actor['destacado'] ? 'checked' : '' ?>>
                        Destacar como protagonista
                    </label>
                </div>
                <button type="submit" class="boton-enviar"><?= $esEdicion ? 'Guardar cambios' : 'Agregar actor' ?></button>
                <a href="index.php" class="boton-enviar">Cancelar</a>
            </form>
        </section>

    </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
