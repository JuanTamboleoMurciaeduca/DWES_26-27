<?php

use Inventario\Soporte\Vista;

$titulo = 'Estado ' . $datos['codigo'];
require __DIR__ . '/encabezado.php';

?>
<p><?= Vista::escapar($datos['mensaje']) ?></p>
<p><a href="/sesion.php">Ir a la sesión</a></p>
<?php require __DIR__ . '/pie.php'; ?>
