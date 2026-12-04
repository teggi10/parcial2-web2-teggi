<?php
$titulo  = "Reparto";
$activa  = "reparto";
$estilos = ['estructura','componentes'];

// Coleccion de actores principales. Se renderiza con foreach mas abajo.
// 'destacado' controla la etiqueta "Protagonista" via condicional.
$actores = [
    [
        'img'         => 'img/chris-pratt.jpg',
        'alt'         => 'Chris Pratt como Star-Lord',
        'nombre'      => 'Chris Pratt',
        'personaje'   => 'Peter Quill / Star-Lord',
        'descripcion' => 'Conocido por su rol cómico en <em>Parks and Recreation</em>, Pratt transformó su físico completamente para dar vida a Star-Lord. Su carisma y timing cómico fueron clave para el éxito de la película. El personaje es un terrícola criado en el espacio que lidera al grupo con improvisación y mucha suerte.',
        'destacado'   => true,
    ],
    [
        'img'         => 'img/zoe-saldana.jpg',
        'alt'         => 'Zoe Saldana como Gamora',
        'nombre'      => 'Zoe Saldana',
        'personaje'   => 'Gamora',
        'descripcion' => 'Veterana de las grandes producciones de ciencia ficción (<em>Avatar</em>, <em>Star Trek</em>), Saldana interpreta a Gamora, hija adoptiva de Thanos y la mujer más peligrosa de la galaxia. Su arco de redención es uno de los más emotivos de la historia.',
        'destacado'   => false,
    ],
    [
        'img'         => 'img/dave-bautista.jpg',
        'alt'         => 'Dave Bautista como Drax',
        'nombre'      => 'Dave Bautista',
        'personaje'   => 'Drax el Destructor',
        'descripcion' => 'Ex luchador de la WWE, Bautista sorprendió a críticos y audiencias con una actuación llena de matices. Drax es un guerrero que tomó todo de forma literal, lo que genera una de las fuentes de humor más originales del film. Su motivación personal de vengar a su familia lo hace entrañable.',
        'destacado'   => false,
    ],
    [
        'img'         => 'img/vin-diesel.jpg',
        'alt'         => 'Vin Diesel como Groot',
        'nombre'      => 'Vin Diesel',
        'personaje'   => 'Groot',
        'descripcion' => 'Con tan solo tres palabras —"Soy Groot"— Vin Diesel logró crear uno de los personajes más queridos del UCM. Groot es un árbol humanoide de enorme corazón, capaz de comunicar todo tipo de emociones con esa única frase. Diesel grabó el diálogo en más de 15 idiomas para las versiones localizadas.',
        'destacado'   => false,
    ],
    [
        'img'         => 'img/bradley-cooper.jpg',
        'alt'         => 'Bradley Cooper como Rocket',
        'nombre'      => 'Bradley Cooper',
        'personaje'   => 'Rocket Raccoon',
        'descripcion' => 'Cooper prestó su voz al sarcástico e ingenioso Rocket, un mapache modificado genéticamente que es el mejor tirador del grupo. Pese a su aparente frialdad, Rocket esconde un profundo dolor por los experimentos que lo crearon. Cooper se negó a ver al personaje como un animal; lo trató como a una persona.',
        'destacado'   => false,
    ],
];

require_once __DIR__ . '/components/header.php';
?>
    <main>

        <section>
            <h2>Actores Principales</h2>
            <p>
                El elenco de Guardianes de la Galaxia reúne a un grupo de actores
                provenientes de géneros muy distintos, lo que le dio a la película
                una energía y química únicas en pantalla.
            </p>

            <div class="tarjetas">
<?php foreach ($actores as $actor): ?>
                <article class="tarjeta panel">
                    <img src="<?= $actor['img'] ?>" alt="<?= e($actor['alt']) ?>">
                    <h3><?= e($actor['nombre']) ?><?= $actor['destacado'] ? ' <span class="tag">Protagonista</span>' : '' ?></h3>
                    <p class="personaje"><?= e($actor['personaje']) ?></p>
                    <p><?= $actor['descripcion'] ?></p>
                </article>
<?php endforeach; ?>
            </div>
        </section>

        <section>
            <h2>Reparto Secundario Destacado</h2>

            <table>
                <thead>
                    <tr>
                        <th>Actor / Actriz</th>
                        <th>Personaje</th>
                        <th>Rol en la trama</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Lee Pace</td>
                        <td>Ronan el Acusador</td>
                        <td>Villano principal. Fanático Kree que busca destruir Xandar.</td>
                    </tr>
                    <tr>
                        <td>Michael Rooker</td>
                        <td>Yondu Udonta</td>
                        <td>Líder de los Ravagers y figura paterna de Peter Quill.</td>
                    </tr>
                    <tr>
                        <td>Karen Gillan</td>
                        <td>Nebula</td>
                        <td>Hermana adoptiva de Gamora e hija de Thanos. Antagonista secundaria.</td>
                    </tr>
                    <tr>
                        <td>Djimon Hounsou</td>
                        <td>Korath</td>
                        <td>Secuaz de Ronan. Aparece en la famosa escena de "¿Quién?" al inicio.</td>
                    </tr>
                    <tr>
                        <td>John C. Reilly</td>
                        <td>Rhomann Dey</td>
                        <td>Oficial del Cuerpo Nova que arresta a los Guardianes.</td>
                    </tr>
                    <tr>
                        <td>Glenn Close</td>
                        <td>Nova Prime Irani Rael</td>
                        <td>Líder del Cuerpo Nova y defensora de Xandar.</td>
                    </tr>
                    <tr>
                        <td>Benicio del Toro</td>
                        <td>El Coleccionista (Taneleer Tivan)</td>
                        <td>Excéntrico coleccionista de artefactos raros. Custodia el Orbe.</td>
                    </tr>
                    <tr>
                        <td>Josh Brolin</td>
                        <td>Thanos</td>
                        <td>Aparición breve como el gran villano del UCM. Padre adoptivo de Gamora.</td>
                    </tr>
                </tbody>
            </table>
        </section>

    </main>

<?php require_once __DIR__ . '/components/footer.php'; ?>
