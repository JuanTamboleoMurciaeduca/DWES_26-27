<?php

use Inventario\Seguridad\Sesion;
use Inventario\Soporte\Vista;

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Vista::escapar($titulo) ?> | Inventario del centro</title>
    <link rel="stylesheet" href="/estilos.css">
</head>
<body>
<header>
    <nav aria-label="Navegación principal">
        <a href="/index.php">Inventario del centro</a>
        <a href="/sesion.php"><?= Sesion::rolActual() === null ? 'Iniciar sesión' : 'Mi sesión' ?></a>
    </nav>
</header>
<main>
<h1><?= Vista::escapar($titulo) ?></h1>
