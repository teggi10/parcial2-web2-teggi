<?php
$titulo  = "Sobre la Película";
$activa  = "sobre-la-pelicula";
$estilos = ['estructura','componentes'];
require_once __DIR__ . '/components/header.php';
?>
    <main>

        <section>
            <h2>Sinopsis</h2>
            <div class="contenido-con-aside">
                <div class="texto-principal">
                    <p>
                        La historia comienza en 1988, cuando Peter Quill es abducido del planeta Tierra
                        siendo apenas un niño, momentos después de presenciar la muerte de su madre.
                        Veintiseis años más tarde, Quill es un cazarrecompensas independiente que opera
                        bajo el alias <strong>"Star-Lord"</strong> en los rincones más alejados del cosmos.
                    </p>
                    <p>
                        Tras robar una misteriosa esfera —conocida como el Orbe—, Quill se convierte
                        en el blanco del fanático Kree, <strong>Ronan el Acusador</strong>, quien desea
                        usar el artefacto para destruir el planeta Xandar. En su huida, Quill se
                        encuentra con Gamora (hija adoptiva de Thanos), Rocket (un mapache modificado),
                        Groot (su compañero árbol) y Drax el Destructor.
                    </p>
                    <p>
                        Lo que comienza como una alianza de conveniencia entre criminales y fugitivos
                        se convierte, poco a poco, en una verdadera familia. Los Guardianes deberán
                        superar sus diferencias para enfrentar una amenaza capaz de destruir galaxias enteras.
                    </p>

                    <h3>Impacto en el cine</h3>
                    <p>
                        Guardianes de la Galaxia demostró que el Universo Cinematográfico de Marvel
                        podía expandirse mucho más allá de la Tierra y los superhéroes conocidos por
                        el público general. Fue un enorme riesgo comercial —personajes casi desconocidos
                        para el público masivo— que se convirtió en un rotundo éxito.
                    </p>
                    <p>
                        La película redefinió el concepto de "película de superhéroes" al incorporar
                        elementos de comedia espacial, drama emocional y una banda sonora retro que
                        se volvió parte fundamental de la identidad del film.
                    </p>
                </div>

                <aside class="panel">
                    <h3>Información clave</h3>
                    <ul>
                        <li>
                            <strong>Estreno mundial</strong>
                            1 de agosto de 2014
                        </li>
                        <li>
                            <strong>Estreno en Argentina</strong>
                            7 de agosto de 2014
                        </li>
                        <li>
                            <strong>Presupuesto</strong>
                            $170 millones USD
                        </li>
                        <li>
                            <strong>Taquilla mundial</strong>
                            $773,3 millones USD
                        </li>
                        <li>
                            <strong>Idioma original</strong>
                            Inglés
                        </li>
                        <li>
                            <strong>País</strong>
                            Estados Unidos
                        </li>
                        <li>
                            <strong>Basada en</strong>
                            Cómics de Marvel (Dan Abnett y Andy Lanning)
                        </li>
                    </ul>
                </aside>
            </div>
        </section>

        <section>
            <h2>Locaciones y Rodaje</h2>
            <p>
                A diferencia de muchas películas del UCM, <strong>Guardianes de la Galaxia</strong>
                fue rodada casi en su totalidad en estudios, dado que la mayor parte de la
                acción transcurre en entornos alienígenas completamente ficticios.
            </p>

            <h3>Estudios Shepperton y Longcross — Reino Unido</h3>
            <p>
                Los estudios Shepperton, ubicados en Surrey, Inglaterra, fueron el hogar
                principal de la producción. Allí se construyeron los sets de la prisión
                espacial Kyln, los interiores de la nave Milano y los paisajes del planeta Knowhere.
                También se utilizaron las instalaciones de Longcross Studios para escenas de acción.
            </p>

            <h3>Efectos visuales y entornos digitales</h3>
            <p>
                Ciudades como <strong>Xandar</strong> (la capital del Imperio Nova) y
                <strong>Knowhere</strong> (la ciudad construida dentro del cráneo de un
                Celestial) fueron creadas íntegramente por computadora por el equipo de
                efectos visuales de Industrial Light &amp; Magic (ILM) y otros estudios de VFX.
            </p>

            <h3>La banda sonora como "locación emocional"</h3>
            <p>
                Un elemento único de la película es el uso del "<em>Awesome Mix Vol. 1</em>",
                una cassette con canciones de los años 70 y 80 que Peter Quill lleva consigo
                desde la Tierra. Canciones como <em>Hooked on a Feeling</em> de Blue Swede,
                <em>Come and Get Your Love</em> de Redbone y <em>Go All the Way</em> de
                Raspberries definen el tono emocional de la película.
            </p>

            <p>¡Dale play al Awesome Mix Vol. 1, el cassette de Star-Lord!</p>

            <!-- Reproductor embebido (iframe) del soundtrack oficial en Spotify.
                 Trae sus propios controles y es legal: embebemos contenido oficial,
                 no subimos un mp3 con copyright al proyecto. -->
            <div class="reproductor">
                <iframe src="https://open.spotify.com/embed/album/1TjTnGb9hUp1czJ80FyKHU"
                        width="100%" height="352"
                        style="border: 0;"
                        allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
                        loading="lazy"
                        title="Awesome Mix Vol. 1 - Soundtrack oficial en Spotify"></iframe>
            </div>

            <h3>Producción</h3>
            <p>
                La película fue producida por <strong>Kevin Feige</strong> bajo el sello
                de <strong>Marvel Studios</strong> y distribuida mundialmente por
                <strong>Walt Disney Pictures</strong>. El guion fue escrito por
                James Gunn y Nicole Perlman, basándose en los personajes creados por
                Arnold Drake y Gene Colan en 1969, aunque la versión moderna del equipo
                fue creada por Dan Abnett y Andy Lanning.
            </p>
        </section>

    </main>

<?php require_once __DIR__ . '/components/footer.php'; ?>
