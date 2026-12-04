<?php

declare(strict_types=1);

use Archivo\Seguridad\Sesion;

// Cuentas ficticias para el servidor local de aula.
return [
    'lector' => [
        'rol' => Sesion::LECTOR,
        'hash' => '$2y$12$jpC2ZmrztSCPsVWtmKFo1eBBa4A7k1FYC0NorVZ/MZJAE8uPfP0F6',
    ],
    'gestor' => [
        'rol' => Sesion::GESTOR,
        'hash' => '$2y$12$jpC2ZmrztSCPsVWtmKFo1eBBa4A7k1FYC0NorVZ/MZJAE8uPfP0F6',
    ],
];
