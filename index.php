<?php
$titulo  = "Inicio";
$activa  = "index";
$estilos = ['estructura','componentes'];
require_once __DIR__ . '/components/header.php';
?>
    <main>

        <section class="hero">
            <img src="img/poster.jpg" alt="Poster oficial de Guardianes de la Galaxia">
            <div class="hero-texto">
                <h2>Una aventura galáctica sin igual</h2>
                <p>
                    En el vasto universo, un grupo de inadaptados se une para salvar a la galaxia
                    de una amenaza devastadora. Acción, humor y corazón en una de las películas
                    más originales del Universo Cinematográfico de Marvel.
                </p>
            </div>
        </section>

        <section>
            <h2>Bienvenidos al sitio</h2>
            <p>
                <strong>Guardianes de la Galaxia</strong> (2014), dirigida por James Gunn,
                revolucionó el género de los superhéroes al presentar un equipo de antihéroes
                caóticos, divertidos y profundamente humanos —aunque ninguno de ellos lo sea del todo—
                en un contexto de ciencia ficción espacial.
            </p>
            <p>
                La película combina el <strong>humor irreverente</strong>, la acción
                espectacular y una banda sonora icónica de los años 70 y 80 para crear
                una experiencia cinematográfica única dentro del Universo Marvel.
            </p>
            <p>
                En este sitio encontrarás todo sobre la película: su historia, su reparto,
                el proceso de producción, curiosidades del rodaje y los premios que cosechó.
            </p>
        </section>

        <section>
            <h2>Ficha técnica</h2>
            <div class="contenido-con-aside">
                <div class="texto-principal">
                    <h3>Trama</h3>
                    <p>
                        Peter Quill, un aventurero espacial conocido como Star-Lord, se convierte
                        en el objetivo de una implacable caza de recompensas tras robar un misterioso
                        artefacto. Para sobrevivir, se alía con cuatro inadaptados: Gamora, Drax el
                        Destructor, Rocket (un mapache modificado genéticamente) y Groot (un árbol humanoide).
                        Juntos forman los <em>Guardianes de la Galaxia</em>.
                    </p>
                    <h3>Género</h3>
                    <p>
                        Superhéroes / Ciencia ficción / Acción / Comedia. La película destaca por
                        mezclar el tono épico del espacio con un humor inesperado y personajes
                        profundamente trabajados emocionalmente.
                    </p>
                </div>
                <aside class="panel">
                    <h3>Datos rápidos</h3>
                    <ul>
                        <li>
                            <strong>Director</strong>
                            James Gunn
                        </li>
                        <li>
                            <strong>Año</strong>
                            2014
                        </li>
                        <li>
                            <strong>Duración</strong>
                            121 minutos
                        </li>
                        <li>
                            <strong>Género</strong>
                            Acción / Comedia / Sci-Fi
                        </li>
                        <li>
                            <strong>Clasificación</strong>
                            PG-13
                        </li>
                        <li>
                            <strong>Recaudación</strong>
                            $773 millones
                        </li>
                        <li>
                            <strong>Estudio</strong>
                            Marvel Studios
                        </li>
                        <li>
                            <strong>Distribución</strong>
                            Walt Disney Pictures
                        </li>
                    </ul>
                </aside>
            </div>
        </section>

    </main>

<?php require_once __DIR__ . '/components/footer.php'; ?>
