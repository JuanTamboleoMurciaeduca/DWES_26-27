<?php

use function Archivo\Soporte\h;

$seccion = 'sesion';
require __DIR__ . '/cabecera.php';
?>
<section class="acceso" aria-labelledby="titulo-acceso">
    <div class="acceso-ilustracion">
        <img src="/img/grogu.jpg" width="960" height="540" alt="Grogu (Baby Yoda) en la cabina de una nave">
    </div>
    <div class="acceso-contenido">
        <h1 class="titulo-pagina" id="titulo-acceso"><?= h($titulo) ?></h1>
        <?php if (isset($datos['error'])): ?>
            <p class="error bloque-separado" role="alert"><?= h($datos['error']) ?></p>
        <?php endif; ?>
        <form action="/sesion.php" method="post" class="campos">
            <label>Usuario <input type="text" name="usuario" autocomplete="username" required></label>
            <label>Contraseña <input type="password" name="contrasena" autocomplete="current-password" required></label>
            <button type="submit">Entrar</button>
        </form>
    </div>
</section>
<?php require __DIR__ . '/pie.php'; ?>
