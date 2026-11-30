<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Libro;

interface LibroRepository
{
    public function todos(): array;
    public function buscarPorId(int $id): ?Libro;
    public function crear(string $titulo): Libro;

    public function eliminar(int $id): bool;
}
