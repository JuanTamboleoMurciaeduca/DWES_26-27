<?php

declare(strict_types=1);

namespace Inventario\Seguridad;

final class Sesion
{
    public const PERSONAL = 'personal';
    public const TECNICO = 'tecnico';

    public static function iniciar(): void
    {
        session_name('DWES_INVENTARIO');
        session_start([
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
            'use_strict_mode' => true,
        ]);
    }

    public static function rolActual(): ?string
    {
        return $_SESSION['rol'] ?? null;
    }

    public static function identificar(string $rol): void
    {
        session_regenerate_id(true);
        $_SESSION = ['rol' => $rol];
    }

    public static function salir(): void
    {
        session_regenerate_id(true);
        $_SESSION = [];
    }

    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function tokenValido(mixed $token): bool
    {
        return is_string($token)
            && isset($_SESSION['csrf'])
            && hash_equals($_SESSION['csrf'], $token);
    }
}
