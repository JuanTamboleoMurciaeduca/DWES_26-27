<?php

use function \App\Soporte\e; ?>

<h2>Crear Libros</h2>

<?php if ($error !== null): ?>
    <p><?= e($error) ?></p>
<?php endif; ?>

<form method="post">
    <label for="titulo">Título</label>
    <input id="titulo" name="titulo">
    <button>Crear libro</button>
</form>