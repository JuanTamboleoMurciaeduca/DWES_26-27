<?php

use function Archivo\Soporte\h;
use Archivo\Seguridad\Sesion;

$seccion = 'planetas';
require dirname(__DIR__) . '/cabecera.php';
?>

<section class="panel">
    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <p><a class="boton" href="/planetas.php?accion=nueva">Alta de planeta</a></p>
    <?php endif; ?>
    <?php if ($datos['planetas'] === []): ?>
        <p>No hay planetas registrados.</p>
    <?php else: ?>
        <ul class="lista-registros">
            <?php foreach ($datos['planetas'] as $planeta): ?>
                <li>
                    <a href="/planetas.php?id=<?= h($planeta['id']) ?>">
                        <?= h($planeta['nombre']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>