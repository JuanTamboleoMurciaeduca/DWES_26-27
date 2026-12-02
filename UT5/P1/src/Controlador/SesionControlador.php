<?php

declare(strict_types=1);

namespace Inventario\Controlador;

use Inventario\Seguridad\Sesion;
use Inventario\Soporte\Vista;

final class SesionControlador
{
    /** @param array<string, array{hash: string, rol: string}> $cuentas */
    public function __construct(private readonly array $cuentas)
    {
    }

    /** @param array<string, mixed> $formulario */
    public function gestionar(string $metodoHttp, array $formulario): void
    {
        if ($metodoHttp === 'GET') {
            Vista::mostrar('sesion');
            return;
        }

        if ($metodoHttp !== 'POST') {
            header('Allow: GET, POST');
            Vista::error(405, 'El método HTTP no está disponible.');
            return;
        }

        if (!Sesion::tokenValido($formulario['csrf'] ?? null)) {
            Vista::error(403, 'Vuelve a abrir la página de sesión.');
            return;
        }

        if (($formulario['accion'] ?? null) === 'salir') {
            Sesion::salir();
            header('Location: /sesion.php', true, 303);
            return;
        }

        $usuario = $formulario['usuario'] ?? null;
        $contrasena = $formulario['contrasena'] ?? null;
        $cuenta = is_string($usuario) ? ($this->cuentas[$usuario] ?? null) : null;

        if ($cuenta === null || !is_string($contrasena) || !password_verify($contrasena, $cuenta['hash'])) {
            Vista::mostrar('sesion', ['error' => 'Revisa el usuario y la contraseña.']);
            return;
        }

        Sesion::identificar($cuenta['rol']);
        header('Location: /sesion.php', true, 303);
    }
}
