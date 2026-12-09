<?php

declare(strict_types=1);

namespace Archivo\Repositorio;

use PDO;

final class PlanetaRepositorio
{
    public function __construct(private readonly PDO $pdo) {}

    public function listar(): array
    {
        return $this->pdo->query('SELECT id, nombre FROM planetas ORDER BY nombre, id')->fetchAll();
    }

    public function buscar(int $id): ?array
    {
        $consulta = $this->pdo->prepare('SELECT id, nombre FROM planetas WHERE id = :id');
        $consulta->execute(['id' => $id]);
        $fila = $consulta->fetch();
        return $fila === false ? null : $fila;
    }

    public function crear(array $datos): int
    {
        $consulta = $this->pdo->prepare(
            'INSERT INTO planetas (nombre) VALUES (:nombre) RETURNING id'
        );
        $consulta->execute(['nombre' => $datos['nombre']]);
        return (int) $consulta->fetchColumn();
    }

    public function borrar(int $id): bool
    {
        $consulta = $this->pdo->prepare('DELETE FROM planetas WHERE id = :id');
        $consulta->execute(['id' => $id]);
        return $consulta->rowCount() === 1;
    }

    public function actualizar(int $id, array $datos): bool
    {
        $consulta = $this->pdo->prepare(
            'UPDATE planetas SET nombre = :nombre WHERE id = :id'
        );
        $consulta->execute(['nombre' => $datos['nombre'], 'id' => $id]);

        return $consulta->rowCount() === 1;
    }
}
