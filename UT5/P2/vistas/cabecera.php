<?php

use Archivo\Seguridad\Sesion;
use function Archivo\Soporte\h;

$usuario = Sesion::usuario();
$rol = Sesion::rol();
$aviso = Sesion::consumirAviso();
$titulo = $datos['titulo'] ?? 'Archivo de Expediciones';
$seccion = $seccion ?? '';
$enlacesArchivo = [
    'planetas' => 'Planetas',
    // Añade las secciones cuando hayas creado sus entradas en public.
];
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($titulo) ?></title>
    <link rel="stylesheet" href="/css/archivo.css">
</head>

<body>
    <a class="saltar" href="#contenido">Saltar al contenido</a>
    <header class="barra">
        <nav class="navegacion marco" aria-label="Navegación principal">
            <a class="marca" href="/index.php">
                <span class="marca-orbita" aria-hidden="true"></span>
                <span>Archivo de Expediciones</span>
            </a>
            <?php if ($usuario === null): ?>
                <a class="boton secundario" href="/sesion.php">Iniciar sesión</a>
            <?php else: ?>
                <?php if ($enlacesArchivo !== []): ?>
                    <div class="menu">
                        <?php foreach ($enlacesArchivo as $ruta => $texto): ?>
                            <a href="/<?= h($ruta) ?>.php" <?= $ruta === $seccion ? 'aria-current="page"' : '' ?>><?= h($texto) ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <div class="sesion-menu">
                    <span><?= h($usuario) ?><?php if ($rol !== null && $rol !== $usuario): ?> · <?= h($rol) ?><?php endif; ?></span>
                    <form action="/sesion.php" method="post">
                        <button class="secundario" type="submit" name="accion" value="salir">Cerrar sesión</button>
                    </form>
                </div>
            <?php endif; ?>
        </nav>
    </header>
    <main id="contenido" class="contenido marco">
        <?php if ($seccion !== 'inicio' && $seccion !== 'sesion'): ?>
            <div class="encabezado-pagina" data-seccion="<?= h($seccion) ?>">
                <h1 class="titulo-pagina"><?= h($titulo) ?></h1>
            </div>
        <?php endif; ?>
        <?php if ($aviso !== null): ?>
            <p class="aviso" role="status"><?= h($aviso) ?></p>
        <?php endif; ?>