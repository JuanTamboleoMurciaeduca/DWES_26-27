<?php

declare(strict_types=1);

use Archivo\Seguridad\Sesion;
use Dotenv\Dotenv;

$raiz = dirname(__DIR__);
require_once $raiz . '/vendor/autoload.php';

$dotenv = Dotenv::createImmutable($raiz);
$dotenv->load();
$dotenv->required(['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'])->notEmpty();

Sesion::iniciar();
