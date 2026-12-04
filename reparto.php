<?php
$titulo  = "Reparto";
$activa  = "reparto";
$estilos = ['estructura', 'componentes', 'formulario'];

require_once __DIR__ . '/includes/conexion.php';

// Filtro de busqueda por nombre (parametro GET) con CONSULTA PREPARADA.
$buscar = trim($_GET['buscar'] ?? '');

// Cookie: recordar el ultimo filtro consultado (preferencia del cliente, 30 dias).
if (isset($_GET['buscar'])) {
    if ($buscar !== '') {
        setcookie('ultimo_filtro', $buscar, time() + 60 * 60 * 24 * 30, '/');
    } else {
        setcookie('ultimo_filtro', '', time() - 3600, '/');   // "Limpiar" borra la cookie
    }
} elseif (!empty($_COOKIE['ultimo_filtro'])) {
    $buscar = trim($_COOKIE['ultimo_filtro']);                 // recupera el ultimo filtro
}

if ($buscar !== '') {
    $sql  = "SELECT * FROM actores WHERE nombre LIKE ? ORDER BY tipo, nombre";
    $stmt = mysqli_prepare($conexion, $sql);
    $patron = '%' . $buscar . '%';
    mysqli_stmt_bind_param($stmt, 's', $patron);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);
} else {
    $resultado = mysqli_query($conexion, "SELECT * FROM actores ORDER BY tipo, nombre");
}

require_once __DIR__ . '/components/header.php';
?>
    <main>

        <section>
            <h2>Actores Principales</h2>
            <p>
                El elenco de Guardianes de la Galaxia reúne a un grupo de actores
                provenientes de géneros muy distintos. Usá el buscador para filtrar.
            </p>

            <form class="buscador" method="GET" action="reparto.php">
                <input type="text" name="buscar" placeholder="Buscar actor..." value="<?= e($buscar) ?>">
                <button type="submit" class="boton-enviar">Buscar</button>
<?php if ($buscar !== ''): ?>
                <a href="reparto.php?buscar=" class="boton-enviar">Limpiar</a>
<?php endif; ?>
            </form>

            <div class="tarjetas">
<?php while ($actor = mysqli_fetch_assoc($resultado)): ?>
                <article class="tarjeta panel">
                    <img src="<?= e($actor['imagen']) ?>" alt="<?= e($actor['nombre']) ?>">
                    <h3><?= e($actor['nombre']) ?><?= $actor['destacado'] ? ' <span class="tag">Protagonista</span>' : '' ?></h3>
                    <p class="personaje"><?= e($actor['personaje']) ?></p>
                    <p><?= e($actor['descripcion']) ?></p>
                </article>
<?php endwhile; ?>
            </div>

<?php if (mysqli_num_rows($resultado) === 0): ?>
            <p>No se encontraron actores para "<?= e($buscar) ?>".</p>
<?php endif; ?>
        </section>

    </main>

<?php require_once __DIR__ . '/components/footer.php'; ?>
