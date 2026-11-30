<?php

declare(strict_types=1);

namespace App\Controlador;

use function App\Soporte\soloMetodos;

final class CatalogoControlador extends Controlador
{
    public function mostrar(): void
    {
        soloMetodos(['GET']);
        $entrada = $_GET['q'] ?? '';
        $q = is_string($entrada) ? trim($entrada) : '';
        $libros = $this->app['libros']->todos();
        if ($q !== '') {
            $libros = array_filter(
                $libros,
                static fn($libro) => mb_stripos($libro->titulo, $q, 0, 'UTF-8') !== false
            );
        }
        $favoritos = $_SESSION['favoritos'] ?? [];
        $this->vista('catalogo', compact('libros', 'q', 'favoritos'));
    }
}
