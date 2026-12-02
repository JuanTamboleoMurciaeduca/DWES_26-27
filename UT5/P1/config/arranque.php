<?php

declare(strict_types=1);

use Dotenv\Dotenv;
use Inventario\Seguridad\Sesion;

$raiz = dirname(__DIR__);
require_once $raiz . '/vendor/autoload.php';

Dotenv::createImmutable($raiz)->load();
Sesion::iniciar();
