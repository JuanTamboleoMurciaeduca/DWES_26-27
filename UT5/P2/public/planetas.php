<?php
// public/planetas.php

declare(strict_types=1);

use Archivo\Controlador\PlanetasControlador;

require dirname(__DIR__) . '/config/arranque.php';
$factoria = require dirname(__DIR__) . '/config/factoria.php';

$controlador = new PlanetasControlador($factoria);
$controlador->mostrar($_SERVER['REQUEST_METHOD'], $_GET, $_POST);
