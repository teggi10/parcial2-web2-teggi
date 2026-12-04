<?php
$titulo  = "Producción";
$activa  = "produccion";
$estilos = ['estructura','componentes'];
require_once __DIR__ . '/components/header.php';
?>
    <main>

        <section>
            <h2>El Estudio: Marvel Studios</h2>
            <div class="contenido-con-aside">
                <div class="texto-principal">
                    <p>
                        <strong>Marvel Studios</strong>, fundado en 1996 y subsidiario de
                        The Walt Disney Company desde 2009, fue el responsable de llevar
                        Guardianes de la Galaxia a la pantalla grande. Con sede en Burbank,
                        California, el estudio es conocido por crear el <em>Universo
                        Cinematográfico de Marvel (UCM)</em>, la franquicia cinematográfica
                        más taquillera de la historia.
                    </p>
                    <p>
                        La película fue producida bajo la supervisión de <strong>Kevin Feige</strong>,
                        presidente de Marvel Studios y productor ejecutivo del UCM. Feige apostó
                        personalmente por el proyecto cuando muchos dentro de la industria
                        consideraban que era demasiado arriesgado llevar a personajes tan
                        poco conocidos al cine.
                    </p>
                    <p>
                        La distribución mundial estuvo a cargo de <strong>Walt Disney Pictures</strong>,
                        garantizando un alcance global masivo y el respaldo de la mayor
                        empresa de entretenimiento del mundo.
                    </p>
                </div>
                <aside class="panel">
                    <h3>Equipo creativo</h3>
                    <ul>
                        <li>
                            <strong>Director</strong>
                            James Gunn
                        </li>
                        <li>
                            <strong>Productores</strong>
                            Kevin Feige, Jeremy Latcham
                        </li>
                        <li>
                            <strong>Guionistas</strong>
                            James Gunn, Nicole Perlman
                        </li>
                        <li>
                            <strong>Música original</strong>
                            Tyler Bates
                        </li>
                        <li>
                            <strong>Fotografía</strong>
                            Ben Davis
                        </li>
                        <li>
                            <strong>Edición</strong>
                            Fred Raskin, Craig Wood, Hughes Winborne
                        </li>
                        <li>
                            <strong>Diseño de producción</strong>
                            Charles Wood
                        </li>
                    </ul>
                </aside>
            </div>
        </section>

        <section>
            <h2>James Gunn: El Director</h2>
            <img src="img/james-gunn.jpg" alt="James Gunn, director de la película" style="max-width:350px; width:100%; border-radius:8px; margin-bottom:20px; border:1px solid #3a1a6e;">
            <p>
                <strong>James Gunn</strong> (n. 1966, St. Louis, Missouri) es un director,
                guionista y productor estadounidense. Antes de dirigir Guardianes de la
                Galaxia, era conocido por películas de culto como <em>Slither</em> (2006)
                y <em>Super</em> (2010).
            </p>
            <p>
                Gunn fue elegido por Kevin Feige precisamente por su capacidad de mezclar
                géneros y su voz creativa particular. Reescribió casi por completo el
                guion original de Nicole Perlman, agregando el tono cómico y los elementos
                personales —especialmente la relación emocional de Peter Quill con su madre
                y su Walkman— que definen la identidad del film.
            </p>
            <p>
                James Gunn también dirigió <em>Guardianes de la Galaxia Vol. 2</em> (2017)
                y <em>Guardianes de la Galaxia Vol. 3</em> (2023), completando la trilogía
                y convirtiéndose en uno de los directores más queridos del UCM.
                Actualmente dirige el nuevo <em>DC Universe</em> para Warner Bros.
            </p>
        </section>

    </main>

<?php require_once __DIR__ . '/components/footer.php'; ?>
