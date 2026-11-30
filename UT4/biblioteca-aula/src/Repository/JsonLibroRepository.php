<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Libro;
use DomainException;
use Override;

final class JsonLibroRepository implements LibroRepository
{
    public function __construct(private ArchivoJson $archivo) {}

    private function filaValida(array $fila): bool
    {
        $id = $fila['id'] ?? null;
        if (!is_int($id) || $id <= 0) {
            return false;
        }

        if (array_key_exists('eliminado', $fila)) {
            return $fila['eliminado'] === true;
        }

        $titulo = $fila['titulo'] ?? null;
        return is_string($titulo) && trim($titulo) !== '';
    }

    private function leerFilas(): array
    {
        $filas = $this->archivo->leer();

        $ids = [];
        $titulos = [];

        foreach ($filas as $fila) {
            if (!is_array($fila) || !$this->filaValida($fila) || isset($ids[$fila['id']])) {
                throw new \RuntimeException('Libro JSON no válido o ID repetido');
            }

            $ids[$fila['id']] = true;

            if ($fila['eliminado'] ?? false) {
                continue;
            }

            if (isset($titulos[$fila['titulo']])) {
                throw new \RuntimeException('Título repetido');
            }

            $titulos[$fila['titulo']] = true;
        }
        return $filas;
    }

    private function hidratar(array $fila): Libro
    {
        return new Libro(
            id: $fila['id'],
            titulo: $fila['titulo']
        );
    }
    public function buscarPorId(int $id): ?Libro
    {
        foreach ($this->leerFilas() as $fila) {
            if ($fila['id'] === $id) {
                return $this->hidratar($fila);
            }
        }

        return null;
    }
    public function crear(string $titulo): Libro
    {
        $filas = $this->leerFilas();
        $idMaximo = 0;

        foreach ($filas as $fila) {
            if ($fila['titulo'] === $titulo) {
                throw new DomainException('Ese libro ya existe');
            }

            $idMaximo = max($idMaximo, $fila['id']);
        }

        $nueva = ['id' => $idMaximo + 1, 'titulo' => $titulo];
        $filas[] = $nueva;
        $this->archivo->escribir($filas);

        return $this->hidratar($nueva);
    }

    public function todos(): array
    {
        $libros = [];

        foreach ($this->leerFilas() as $fila) {
            if (!($fila['eliminado'] ?? false)) {
                $libros[] = $this->hidratar($fila);
            }
        }

        return $libros;
    }

    public function eliminar(int $id): bool
    {
        $filas = $this->leerFilas();

        foreach ($filas as $posicion => $fila) {
            if ($fila['id'] === $id && !($fila['eliminado'] ?? false)) {
                $filas[$posicion] = ['id' => $id, 'eliminado' => true];
                $this->archivo->escribir($filas);
                return true;
            }
        }

        return false;
    }
}
