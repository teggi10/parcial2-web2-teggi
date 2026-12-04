<?php
require_once __DIR__ . '/functions.php';

// Valores por defecto por si una pagina no los define
$titulo  = $titulo  ?? 'Guardianes de la Galaxia';
$activa  = $activa  ?? '';
$estilos = $estilos ?? ['estructura', 'componentes'];

// Menu de navegacion: archivo (sin extension) => etiqueta visible
$paginas = [
    'index'             => 'Inicio',
    'sobre-la-pelicula' => 'Sobre la Película',
    'reparto'           => 'Reparto',
    'produccion'        => 'Producción',
    'curiosidades'      => 'Curiosidades y Premios',
    'contacto'          => 'Contacto',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guardianes de la Galaxia - <?= e($titulo) ?></title>

    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🚀</text></svg>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Orbitron:wght@600;800&display=swap" rel="stylesheet">

<?php foreach ($estilos as $css): ?>
    <link rel="stylesheet" href="css/<?= $css ?>.css">
<?php endforeach; ?>
</head>
<body>

    <header>
        <h1>Guardianes de la Galaxia</h1>
    </header>

    <nav>
        <ul>
<?php foreach ($paginas as $archivo => $etiqueta): ?>
            <li><a href="<?= $archivo ?>.php"<?= $activa === $archivo ? ' class="activo"' : '' ?>><?= $etiqueta ?></a></li>
<?php endforeach; ?>
        </ul>
    </nav>
