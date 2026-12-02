<?php

use Inventario\Seguridad\Sesion;
use Inventario\Soporte\Vista;

$titulo = 'Sesión de aula';
require __DIR__ . '/encabezado.php';
$rol = Sesion::rolActual();

?>
<?php if (isset($datos['error'])): ?>
    <p role="alert"><?= Vista::escapar($datos['error']) ?></p>
<?php endif; ?>

<?php if ($rol === null): ?>
    <form method="post" action="/sesion.php">
        <input type="hidden" name="csrf" value="<?= Vista::escapar(Sesion::token()) ?>">
        <label for="usuario">Usuario</label>
        <input id="usuario" name="usuario" autocomplete="username" required>
        <label for="contrasena">Contraseña</label>
        <input id="contrasena" name="contrasena" type="password" autocomplete="current-password" required>
        <button type="submit">Entrar</button>
    </form>
<?php else: ?>
    <p>Sesión iniciada como <?= $rol === Sesion::TECNICO ? 'personal técnico' : 'personal del centro' ?>.</p>
    <p><a href="/index.php">Abrir el inventario</a></p>
    <form method="post" action="/sesion.php">
        <input type="hidden" name="csrf" value="<?= Vista::escapar(Sesion::token()) ?>">
        <button type="submit" name="accion" value="salir">Cerrar sesión</button>
    </form>
<?php endif; ?>
<?php require __DIR__ . '/pie.php'; ?>
