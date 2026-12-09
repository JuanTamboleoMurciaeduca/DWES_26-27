<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Seguridad\Sesion;
use Archivo\Soporte\Vista;

final class SesionControlador
{
    public function __construct(private readonly array $cuentas)
    {
    }

    public function gestionar(string $metodo, array $entrada): void
    {
        if ($metodo === 'GET') {
            Vista::mostrar('sesion', ['titulo' => 'Iniciar sesión']);
            return;
        }

        if ($metodo !== 'POST') {
            header('Allow: GET, POST');
            Vista::error(405, 'La petición debe ser GET o POST.');
            return;
        }

        if (($entrada['accion'] ?? null) === 'salir') {
            Sesion::salir();
            Vista::redirigir('/sesion.php');
            return;
        }

        $usuario = $entrada['usuario'] ?? null;
        $contrasena = $entrada['contrasena'] ?? null;
        $cuenta = is_string($usuario) ? ($this->cuentas[$usuario] ?? null) : null;

        if ($cuenta === null || !is_string($contrasena) || !password_verify($contrasena, $cuenta['hash'])) {
            Vista::mostrar('sesion', [
                'titulo' => 'Iniciar sesión',
                'error' => 'Comprueba el usuario y la contraseña.',
            ], 422);
            return;
        }

        Sesion::entrar($usuario, $cuenta['rol']);
        Vista::redirigir('/index.php');
    }
}
