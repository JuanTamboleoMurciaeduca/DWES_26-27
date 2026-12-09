<?php

declare(strict_types=1);

use Inventario\Controlador\ListadoControlador;

require dirname(__DIR__) . '/config/arranque.php';
$repositorio = require dirname(__DIR__) . '/config/repositorio.php';

(new ListadoControlador($repositorio))->mostrar($_GET);
