<?php

declare(strict_types=1);

use App\Repository\{ArchivoJson, Catalogo, JsonLibroRepository, JsonUsuarioRepository};

require dirname(__DIR__) . '/vendor/autoload.php';

\App\Soporte\iniciarSesion();

$catalogo = new Catalogo(new ArchivoJson(dirname(__DIR__) . '/var/libros.json'));

$usuarios = new JsonUsuarioRepository(new ArchivoJson(dirname(__DIR__) . '/var/usuarios.json'));
$libros = new JsonLibroRepository(new ArchivoJson(dirname(__DIR__) . '/var/libros.json'));

$usuarioId = $_SESSION['usuario_id'] ?? null;
$usuarioActual = is_int($usuarioId) ? $usuarios->buscarPorId($usuarioId) : null;

return compact('usuarios', 'libros', 'usuarioActual');
