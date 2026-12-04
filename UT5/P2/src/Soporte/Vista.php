<?php

declare(strict_types=1);

namespace Archivo\Soporte;

final class Vista
{
    public static function mostrar(string $plantilla, array $datos = [], int $estado = 200): void
    {
        http_response_code($estado);
        require dirname(__DIR__, 2) . '/vistas/' . $plantilla . '.php';
    }

    public static function error(int $estado, string $mensaje): void
    {
        self::mostrar('error', ['titulo' => 'No se pudo completar la petición', 'mensaje' => $mensaje], $estado);
    }

    public static function redirigir(string $ruta): void
    {
        header('Location: ' . $ruta, true, 303);
    }
}
