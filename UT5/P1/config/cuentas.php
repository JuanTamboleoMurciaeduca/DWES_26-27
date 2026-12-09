<?php

declare(strict_types=1);

use Inventario\Seguridad\Sesion;

return [
    'personal' => [
        'hash' => '$2y$12$uttDG1QxsB9c9SWWLL5i3.gnXLAvqLcmTzBg4oxPdDJqf9WugkHNu',
        'rol' => Sesion::PERSONAL,
    ],
    'tecnico' => [
        'hash' => '$2y$12$uttDG1QxsB9c9SWWLL5i3.gnXLAvqLcmTzBg4oxPdDJqf9WugkHNu',
        'rol' => Sesion::TECNICO,
    ],
];
