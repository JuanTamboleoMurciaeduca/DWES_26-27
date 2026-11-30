<?php

declare(strict_types=1);

namespace App\Service;

use App\Repository\LibroRepository;
use App\Model\Libro;

final class LibrosService
{
    public function __construct(private LibroRepository $libros) {}

    public function registrar(string $titulo): Libro
    {
        $titulo = trim($titulo);
        if ($titulo === '' || strlen($titulo) > 300)
            throw new \DomainException('Introduce un título de 1 a 300 caracteres.');
        return $this->libros->crear($titulo);
    }
}
