<?php

declare(strict_types=1);

namespace Archivo\Soporte;

final class Entrada
{
    public static function id(mixed $valor): ?int
    {
        if (!is_string($valor) && !is_int($valor)) {
            return null;
        }
        $id = filter_var($valor, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 2147483647],
        ]);
        return $id === false ? null : $id;
    }

    public static function texto(mixed $valor): ?string
    {
        if (!is_string($valor) || !mb_check_encoding($valor, 'UTF-8') || str_contains(
            $valor,
            "\0"
        )) {
            return null;
        }
        $texto = trim($valor);
        return $texto !== '' && mb_strlen($texto, 'UTF-8') <= 80 ? $texto : null;
    }

    public static function fecha(mixed $valor): ?string
    {
        if (!is_string($valor) || preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2}\z/', $valor) !== 1) {
            return null;
        }
        [$anio, $mes, $dia] = explode('-', $valor);
        return checkdate((int) $mes, (int) $dia, (int) $anio) ? $valor : null;
    }
}
