<?php

declare(strict_types=1);

use Inventario\Controlador\FichaControlador;

require dirname(__DIR__) . '/config/arranque.php';
$repositorio = require dirname(__DIR__) . '/config/repositorio.php';

(new FichaControlador($repositorio))->mostrar($_GET);
