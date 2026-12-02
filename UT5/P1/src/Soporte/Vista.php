<?php

declare(strict_types=1);

namespace Inventario\Soporte;

final class Vista
{
    /** @param array<string, mixed> $datos */
    public static function mostrar(string $pagina, array $datos = []): void
    {
        require dirname(__DIR__, 2) . '/vistas/' . $pagina . '.php';
    }

    public static function error(int $codigo, string $mensaje): void
    {
        http_response_code($codigo);
        self::mostrar('error', ['codigo' => $codigo, 'mensaje' => $mensaje]);
    }

    public static function escapar(string $valor): string
    {
        return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
