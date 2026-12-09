<?php

declare(strict_types=1);

use Inventario\Controlador\SesionControlador;

require dirname(__DIR__) . '/config/arranque.php';
$cuentas = require dirname(__DIR__) . '/config/cuentas.php';

(new SesionControlador($cuentas))->gestionar($_SERVER['REQUEST_METHOD'], $_POST);
