<?php

use Inventario\Seguridad\Sesion;
use Inventario\Soporte\Vista;

$titulo = 'Material por categoría';
require __DIR__ . '/encabezado.php';

?>
<form method="get" action="/index.php">
    <label for="categoria">Categoría</label>
    <select name="categoria" id="categoria">
        <?php foreach ($datos['categorias'] as $clave => $etiqueta): ?>
            <option value="<?= Vista::escapar($clave) ?>"<?= $clave === $datos['categoria'] ? ' selected' : '' ?>>
                <?= Vista::escapar($etiqueta) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Consultar</button>
</form>

<?php if ($datos['equipos'] === []): ?>
    <p>No hay equipos en esta categoría.</p>
<?php else: ?>
    <ul>
        <?php foreach ($datos['equipos'] as $equipo): ?>
            <li>
                <?= Vista::escapar($equipo['nombre']) ?>
                <?php if (Sesion::rolActual() === Sesion::TECNICO): ?>
                    <a href="/ficha.php?id=<?= (int) $equipo['id'] ?>">Ver ficha técnica</a>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php require __DIR__ . '/pie.php'; ?>
