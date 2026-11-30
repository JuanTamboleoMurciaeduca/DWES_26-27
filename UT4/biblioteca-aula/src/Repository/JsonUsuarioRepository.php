<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Usuario;
use App\Repository\UsuarioRepository;
use DomainException;
use Override;

final class JsonUsuarioRepository implements UsuarioRepository
{
    public function __construct(private ArchivoJson $archivo) {}

    private function filaValida(array $f): bool
    {
        foreach (['nombre', 'email', 'passwordHash', 'rol'] as $clave) {
            if (!is_string($f[$clave] ?? null) || $f[$clave] === '') {
                return false;
            }
        }

        return is_int($f['id'] ?? null) && $f['id'] > 0
            && in_array($f['rol'], ['ROLE_USER', 'ROLE_LIBRARIAN', 'ROLE_ADMIN'], true)
            && filter_var($f['email'], FILTER_VALIDATE_EMAIL) !== false
            && $f['email'] === strtolower(trim($f['email']));
    }

    private function leerFilas(): array
    {
        $filas = $this->archivo->leer();

        $ids = [];
        $emails = [];

        foreach ($filas as $fila) {
            if (
                !is_array($fila) || !$this->filaValida($fila)
                || in_array($fila['id'], $ids, true)
                || in_array($fila['email'], $emails, true)
            ) {
                throw new \RuntimeException('Usuario JSON no válido o repetido');
            }
            $ids[] = $fila['id'];
            $emails[] = $fila['email'];
        }
        return $filas;
    }

    private function hidratar(array $fila): Usuario
    {
        return new Usuario(
            id: $fila['id'],
            nombre: $fila['nombre'],
            correo: $fila['email'],
            passwordHash: $fila['passwordHash'],
            rol: $fila['rol'],
        );
    }

    #[Override]
    public function buscarPorCorreo(string $email): ?Usuario
    {
        foreach ($this->leerFilas() as $fila) {
            if ($fila['email'] === $email) {
                return $this->hidratar($fila);
            }
        }
        return null;
    }

    #[Override]
    public function buscarPorId(int $id): ?Usuario
    {
        foreach ($this->leerFilas() as $fila) {
            if ($fila['id'] === $id) {
                return $this->hidratar($fila);
            }
        }
        return null;
    }

    public function crear(string $nombre, string $email, string $passwordHash, string $rol): Usuario
    {
        $filas = $this->leerFilas();
        $idMaximo = 0;

        foreach ($filas as $fila) {
            if ($fila['email'] === $email) {
                throw new DomainException('Ese correo ya existe');
            }

            $idMaximo = max($idMaximo, $fila['id']);
        }

        $nueva = [
            'id' => $idMaximo + 1,
            'nombre' => $nombre,
            'email' => $email,
            'passwordHash' => $passwordHash,
            'rol' => $rol,
        ];

        if (!$this->filaValida($nueva)) {
            throw new DomainException('Usuario no válido');
        }

        $filas[] = $nueva;
        $this->archivo->escribir($filas);

        return $this->hidratar($nueva);
    }
}
