<?php

declare(strict_types=1);

namespace App\Controlador;

use function App\Soporte\redirigir;
use function App\Soporte\soloMetodos;

final class FavoritosControlador extends Controlador
{
    public function cambiar(): void
    {
        soloMetodos(['POST']);

        $entrada = $_POST['id'] ?? null;
        // Validar la entrada
        $id = is_string($entrada) ?
            filter_var($entrada, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            : false;
        if ($id === false) {
            http_response_code(400);
            exit;
        }

        if ($this->app['libros']->buscarPorId($id) === null) {
            http_response_code(404);
            exit;
        }

        $favoritos = $_SESSION['favoritos'] ?? [];
        $posicion = array_search($id, $favoritos, true);
        if ($posicion === false) {
            $favoritos[] = $id;
            $_SESSION['flash'] = 'Libro añadido a favoritos';
        } else {
            unset($favoritos[$posicion]);
        }

        $_SESSION['favoritos'] = $favoritos;
        redirigir('index.php');
    }
}
