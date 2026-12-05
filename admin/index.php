<?php
require_once __DIR__ . '/../includes/auth.php';
requerir_admin();                               // solo admin logueado
require_once __DIR__ . '/../includes/conexion.php';

$flash     = get_flash();
$resultado = mysqli_query($conexion, "SELECT * FROM actores ORDER BY id");

$titulo  = "Panel Admin";
$activa  = "admin";
$estilos = ['estructura', 'componentes', 'formulario'];
$base    = '../';
require_once __DIR__ . '/../components/header.php';
?>
    <main>

        <section>
            <h2>Panel de administración — Actores</h2>
<?php if ($flash): ?>
            <p class="flash flash-<?= e($flash['tipo']) ?>"><?= e($flash['texto']) ?></p>
<?php endif; ?>

            <p><a href="form.php" class="boton-enviar">+ Agregar actor</a></p>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Personaje</th>
                        <th>Tipo</th>
                        <th>Destacado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
<?php while ($a = mysqli_fetch_assoc($resultado)): ?>
                    <tr>
                        <td><?= (int) $a['id'] ?></td>
                        <td><?= e($a['nombre']) ?></td>
                        <td><?= e($a['personaje']) ?></td>
                        <td><?= e($a['tipo']) ?></td>
                        <td><?= $a['destacado'] ? 'Sí' : 'No' ?></td>
                        <td>
                            <a href="form.php?id=<?= (int) $a['id'] ?>">Editar</a>
                            <form method="POST" action="eliminar.php" style="display:inline"
                                  onsubmit="return confirm(<?= e(json_encode('¿Eliminar a ' . $a['nombre'] . '?', JSON_UNESCAPED_UNICODE)) ?>);">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                                <button type="submit" class="link-peligro">Eliminar</button>
                            </form>
                        </td>
                    </tr>
<?php endwhile; ?>
                </tbody>
            </table>
        </section>

    </main>

<?php require_once __DIR__ . '/../components/footer.php'; ?>
