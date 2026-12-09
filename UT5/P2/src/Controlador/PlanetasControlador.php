<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Repositorio\{PlanetaRepositorio};
use Archivo\Seguridad\{Acceso, Sesion};
use Archivo\Soporte\{Vista, Entrada};
use PDO;
use PDOException;

final class PlanetasControlador
{
    public function __construct(private readonly FactoriaPDO $factoria) {}

    public function mostrar(string $metodo, array $consulta, array $post): void
    {
        if (!Acceso::consultar()) {
            return;
        }

        if ($metodo === 'POST') {
            if (!Acceso::gestionar()) {
                return;
            }

            $accion = $post['accion'] ?? null;
            if ($accion === 'crear') {
                $this->crear($post);
            } elseif ($accion === 'borrar') {
                $this->borrar($post['id'] ?? null);
            } elseif ($accion === 'editar') {
                $this->actualizar($post);
            } else {
                Vista::error(400, 'La acción solicitada no es válida');
            }

            return;
        }

        if ($metodo !== 'GET') {
            Vista::error(405, 'La petición debe ser Get');
            return;
        }

        if (($consulta['accion'] ?? null) === 'editar') {
            if (Acceso::gestionar()) {
                $this->mostrarEdicion($consulta['id'] ?? null);
            }
            return;
        }

        if (($consulta['accion'] ?? null) === 'nueva') {
            if (!Acceso::gestionar()) {
                return;
            }

            Vista::mostrar('planetas/formulario', [
                'titulo' => 'Alta de planeta',
                'error' => null,
            ]);
            return;
        }

        $pdo = $this->factoria->crear();
        $planetas = new PlanetaRepositorio($pdo);

        if (!isset($consulta['id'])) {
            Vista::mostrar('planetas/listado', [
                'titulo' => 'Planetas',
                'planetas' => $planetas->listar(),
            ]);
            return;
        }

        $id = Entrada::id($consulta['id']);

        if ($id === null) {
            Vista::error(400, 'El identificador debe ser entero positivo');
            return;
        }

        $planeta = $planetas->buscar($id);
        if ($planeta === null) {
            Vista::error(404, 'El planeta indicado no existe.');
            return;
        }

        Vista::mostrar('planetas/ficha', [
            'titulo' => $planeta['nombre'],
            'planeta' => $planeta
        ]);
    }

    private function crear(array $post): void
    {
        if (($post['accion'] ?? null) !== 'crear') {
            Vista::error(400, 'La acción solicitada no es válida.');
            return;
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar('planetas/formulario', [
                'titulo' => 'Alta de planeta',
                'error' => 'Escribe un nombre de 1 a 80 caracteres.',
            ], 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $planetas = new PlanetaRepositorio($pdo);
        $id = $planetas->crear(['nombre' => $nombre]);

        Sesion::avisar('Planeta creado.');
        Vista::redirigir('/planetas.php?id=' . $id);
    }

    private function borrar(mixed $valorId): void
    {
        $id = Entrada::id($valorId);
        if ($id === null) {
            Vista::error(400, 'El identificador debe ser un entero positivo.');
            return;
        }

        $pdo = $this->factoria->crear();
        $planetas = new PlanetaRepositorio($pdo);

        try {
            $borrado = $planetas->borrar($id);
        } catch (PDOException $error) {
            if ($error->getCode() !== '23503') {
                throw $error;
            }

            Vista::error(409, 'El planeta no se puede borrar porque tiene bases asociadas.');
            return;
        }

        if (!$borrado) {
            Vista::error(404, 'El planeta indicado no existe.');
            return;
        }

        Sesion::avisar('Planeta borrado.');
        Vista::redirigir('/planetas.php');
    }

    private function mostrarEdicion(mixed $valorId, ?string $error = null): void
    {
        $id = Entrada::id($valorId);
        if ($id === null) {
            Vista::error(400, 'El identificador debe ser un entero positivo.');
            return;
        }

        $planetas = new PlanetaRepositorio($this->factoria->crear());
        $planeta = $planetas->buscar($id);
        if ($planeta === null) {
            Vista::error(404, 'El planeta indicado no existe.');
            return;
        }

        Vista::mostrar('planetas/formulario', [
            'titulo' => 'Editar planeta',
            'planeta' => $planeta,
            'error' => $error,
        ], $error === null ? 200 : 422);
    }

    private function actualizar(array $post): void
    {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador debe ser un entero positivo.');
            return;
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            $this->mostrarEdicion($id, 'Escribe un nombre de 1 a 80 caracteres.');
            return;
        }

        $planetas = new PlanetaRepositorio($this->factoria->crear());
        if (!$planetas->actualizar($id, ['nombre' => $nombre])) {
            Vista::error(404, 'El planeta indicado no existe.');
            return;
        }

        Sesion::avisar('Planeta actualizado.');
        Vista::redirigir('/planetas.php?id=' . $id);
    }
}
