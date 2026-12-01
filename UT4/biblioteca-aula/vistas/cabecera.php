<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Biblioteca de aula</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body class="<?= $tema ?> <?= $densidad ?>">
    <header>
        <h1>Biblioteca de aula</h1>
        <nav>
            <a href="index.php">Catálogo</a>
            <?php if ($usuarioActual === null): ?>
                <a href="registro.php">Crear cuenta</a>
                <a href="login.php">Iniciar sesión</a>
            <?php else: ?>
                <a href="cuenta.php">Mi cuenta</a>
                <form method="post" action="logout.php">
                    <button>Cerrar sesión</button>
                </form>
                <?php $permisos = new \App\Service\AuthorizationService(); ?>
                <?php if ($permisos->puedeGestionarLibros($usuarioActual)): ?>
                    <a href="edicion.php">Gestión</a>
                <?php endif; ?>
            <?php endif; ?>
            <a href="libros.php">Creación de libros</a>
        </nav>
    </header>
    <?php if ($aviso !== null): ?>
        <p class="aviso"><?= \App\Soporte\e($aviso) ?></p>
    <?php endif; ?>
    <main>