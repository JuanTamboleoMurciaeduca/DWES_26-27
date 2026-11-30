<?php

declare(strict_types=1);

namespace App\Model;

final class Usuario
{
    public function __construct(
        public readonly int $id,
        public readonly string $nombre,
        public readonly string $correo,
        public readonly string $passwordHash,
        public readonly string $rol,
    ) {}

    public function puedeGestionarLibros(): bool
    {
        return in_array($this->rol, ['ROLE_LIBRARIAN', 'ROLE_ADMIN'], true);
    }
}
