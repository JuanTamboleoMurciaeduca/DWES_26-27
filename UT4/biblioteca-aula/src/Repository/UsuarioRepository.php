<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Usuario;

interface UsuarioRepository
{
    public function buscarPorId(int $id): ?Usuario;
    public function buscarPorCorreo(string $email): ?Usuario;
    public function crear(string $nombre, string $email, string $passwordHash, string $rol): Usuario;
}
