<?php
$titulo  = "Página no encontrada";
$activa  = "";
$estilos = ['estructura','formulario'];
require_once __DIR__ . '/components/header.php';
?>
    <main>

        <section class="mensaje-centrado">
            <p class="codigo-error">404</p>
            <h2>Te perdiste en el espacio</h2>
            <p>
                Esta página se fue con Yondu y nunca volvió. La ruta que buscás
                no existe... o Rocket la robó para venderla en Knowhere.
            </p>
            <a href="index.php" class="boton-enviar">Volver a la nave (inicio)</a>
        </section>

    </main>

<?php require_once __DIR__ . '/components/footer.php'; ?>
