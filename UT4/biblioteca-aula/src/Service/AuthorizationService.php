<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Usuario;

final class AuthorizationService
{
    public function puedeGestionarLibros(Usuario $user): bool
    {
        return in_array($user->rol, ['ROLE_LIBRARIAN', 'ROLE_ADMIN'], true);
    }
}
