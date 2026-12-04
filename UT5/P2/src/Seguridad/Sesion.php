<?php

declare(strict_types=1);

namespace Archivo\Seguridad;

final class Sesion
{
    public const LECTOR = 'lector';
    public const GESTOR = 'gestor';

    public static function iniciar(): void
    {
        session_start([
            'name' => 'ARCHIVOEXPEDICIONES',
            'use_strict_mode' => 1,
            'cookie_httponly' => true,
            'cookie_samesite' => 'Lax',
        ]);
    }

    public static function entrar(string $usuario, string $rol): void
    {
        session_regenerate_id(true);
        $_SESSION = ['usuario' => $usuario, 'rol' => $rol];
    }

    public static function salir(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public static function usuario(): ?string
    {
        return $_SESSION['usuario'] ?? null;
    }

    public static function rol(): ?string
    {
        return $_SESSION['rol'] ?? null;
    }

    public static function avisar(string $mensaje): void
    {
        $_SESSION['aviso'] = $mensaje;
    }

    public static function consumirAviso(): ?string
    {
        $mensaje = $_SESSION['aviso'] ?? null;
        unset($_SESSION['aviso']);

        return $mensaje;
    }
}
