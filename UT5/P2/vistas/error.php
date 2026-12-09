<?php

use function Archivo\Soporte\h;

require __DIR__ . '/cabecera.php';
?>
<p class="error" role="alert"><?= h($datos['mensaje']) ?></p>
<?php require __DIR__ . '/pie.php'; ?>
