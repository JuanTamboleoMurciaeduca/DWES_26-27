<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Soporte\Vista;

final class InicioControlador
{
    public function mostrar(): void
    {
        Vista::mostrar('inicio', ['titulo' => 'Archivo de Expediciones de Star Wars']);
    }
}
