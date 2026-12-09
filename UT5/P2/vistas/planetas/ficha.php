<?php

use function Archivo\Soporte\h;
use Archivo\Seguridad\Sesion;

$seccion = 'planetas';
require dirname(__DIR__) . '/cabecera.php';
?>

<section class="panel">

    <p>
        Planeta <?= h($datos['planeta']['nombre']) ?> con id <?= h($datos['planeta']['id']) ?>
    </p>

    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <form action="/planetas.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($datos['planeta']['id']) ?>">
            <button type="submit" class="peligro">Borrar</button>
        </form>

        <a class="boton"
            href="/planetas.php?accion=editar&amp;id=<?= h($datos['planeta']['id']) ?>">
            Editar
        </a>
    <?php endif; ?>

</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>