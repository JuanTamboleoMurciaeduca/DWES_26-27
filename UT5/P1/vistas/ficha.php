<?php

use Inventario\Soporte\Vista;

$equipo = $datos['equipo'];
$titulo = $equipo->nombre;
require __DIR__ . '/encabezado.php';

?>
<dl>
    <dt>Identificador</dt>
    <dd><?= $equipo->id ?></dd>
    <dt>Categoría</dt>
    <dd><?= Vista::escapar($equipo->nombreCategoria) ?></dd>
    <dt>Ubicación</dt>
    <dd><?= Vista::escapar($equipo->ubicacion) ?></dd>
    <dt>Observaciones de mantenimiento</dt>
    <dd><?= Vista::escapar($equipo->observaciones) ?></dd>
</dl>
<p><a href="/index.php?categoria=<?= Vista::escapar($equipo->codigoCategoria) ?>">Volver a la categoría</a></p>
<?php require __DIR__ . '/pie.php'; ?>
