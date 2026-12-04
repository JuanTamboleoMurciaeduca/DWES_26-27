<?php

declare(strict_types=1);

use Archivo\Controlador\InicioControlador;

require dirname(__DIR__) . '/config/arranque.php';

(new InicioControlador())->mostrar();
