<?php

declare(strict_types=1);

namespace Archivo\Seguridad;

use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Vista;

final class Acceso
{
    public static function consultar(): bool
    {
        if (Sesion::rol() === null) {
            Vista::redirigir('/sesion.php');
            return false;
        }
        return true;
    }

    public static function gestionar(): bool
    {
        if (!self::consultar()) {
            return false;
        }

        if (Sesion::rol() !== Sesion::GESTOR) {
            Vista::error(403, 'Solo para usuarios gestores');
            return false;
        }

        return true;
    }
}
