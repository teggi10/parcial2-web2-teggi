<?php
session_start();

// Errores y datos previos que confirmacion.php pudo dejar tras una validacion fallida.
$errores = $_SESSION['errores'] ?? [];
$old     = $_SESSION['old'] ?? [];
unset($_SESSION['errores'], $_SESSION['old']);

$titulo  = "Contacto";
$activa  = "contacto";
$estilos = ['estructura','componentes','formulario'];
require_once __DIR__ . '/components/header.php';
?>
    <main>

        <!-- Formulario de contacto.
             method="POST" -> los datos viajan en el cuerpo de la peticion.
             action="confirmacion.php" -> PHP valida y procesa del lado del servidor.
             Las validaciones HTML (required, type) son la primera barrera;
             la validacion real y segura ocurre en el servidor. -->
        <section>
            <h2>Contactanos</h2>
            <p>¿Tenés algo para decir sobre la peli? Mandanos tu mensaje.</p>

<?php if (!empty($errores)): ?>
            <ul class="lista-errores">
<?php foreach ($errores as $error): ?>
                <li><?= e($error) ?></li>
<?php endforeach; ?>
            </ul>
<?php endif; ?>

            <form class="formulario" action="confirmacion.php" method="POST">
                <div class="campo">
                    <label for="nombre">Nombre</label>
                    <input type="text" id="nombre" name="nombre" required placeholder="Tu nombre" value="<?= e($old['nombre'] ?? '') ?>">
                </div>

                <div class="campo">
                    <label for="apellido">Apellido</label>
                    <input type="text" id="apellido" name="apellido" required placeholder="Tu apellido" value="<?= e($old['apellido'] ?? '') ?>">
                </div>

                <div class="campo">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" required placeholder="tucorreo@ejemplo.com" value="<?= e($old['email'] ?? '') ?>">
                </div>

                <div class="campo">
                    <label for="motivo">Motivo de contacto</label>
                    <select id="motivo" name="motivo" required>
                        <option value="">Elegí un motivo...</option>
                        <option value="general"    <?= ($old['motivo'] ?? '') === 'general'    ? 'selected' : '' ?>>Consulta general</option>
                        <option value="sugerencia" <?= ($old['motivo'] ?? '') === 'sugerencia' ? 'selected' : '' ?>>Sugerencia</option>
                        <option value="error"      <?= ($old['motivo'] ?? '') === 'error'      ? 'selected' : '' ?>>Reporte de error</option>
                        <option value="otro"       <?= ($old['motivo'] ?? '') === 'otro'       ? 'selected' : '' ?>>Otro</option>
                    </select>
                </div>

                <div class="campo">
                    <label for="mensaje">Mensaje</label>
                    <textarea id="mensaje" name="mensaje" rows="5" required minlength="10" placeholder="Escribí tu mensaje..."><?= e($old['mensaje'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="boton-enviar">Enviar mensaje</button>
            </form>
        </section>

        <section>
            <h2>Redes Sociales Oficiales</h2>
            <p>
                Seguí las cuentas oficiales de Marvel y Guardianes de la Galaxia para
                estar al tanto de todas las novedades de la franquicia:
            </p>

            <div class="redes">
                <a href="https://www.instagram.com/marvel/" target="_blank">Marvel en Instagram</a>
                <a href="https://x.com/Marvel" target="_blank">Marvel en X (Twitter)</a>
                <a href="https://www.facebook.com/Marvel" target="_blank">Marvel en Facebook</a>
                <a href="https://www.youtube.com/@Marvel" target="_blank">Marvel en YouTube</a>
                <a href="https://www.tiktok.com/@marvel" target="_blank">Marvel en TikTok</a>
            </div>
        </section>

        <section>
            <h2>¿Dónde ver la película?</h2>
            <p>
                Guardianes de la Galaxia está disponible en las siguientes plataformas
                de streaming:
            </p>

            <table>
                <thead>
                    <tr>
                        <th>Plataforma</th>
                        <th>Disponibilidad</th>
                        <th>Detalle</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Disney+</td>
                        <td>Disponible</td>
                        <td>Incluida con la suscripción. Disponible en HD y 4K.</td>
                    </tr>
                    <tr>
                        <td>Star+</td>
                        <td>Disponible</td>
                        <td>Incluida en el catálogo de Marvel para Latinoamérica.</td>
                    </tr>
                    <tr>
                        <td>Amazon Prime Video</td>
                        <td>Alquiler / Compra</td>
                        <td>Disponible para alquilar o comprar digitalmente.</td>
                    </tr>
                    <tr>
                        <td>Apple TV</td>
                        <td>Alquiler / Compra</td>
                        <td>Disponible en iTunes / Apple TV para alquiler o compra.</td>
                    </tr>
                </tbody>
            </table>
        </section>

    </main>

<?php require_once __DIR__ . '/components/footer.php'; ?>
