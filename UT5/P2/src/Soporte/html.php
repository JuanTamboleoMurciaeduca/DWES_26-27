<?php

declare(strict_types=1);

namespace Archivo\Soporte;

function h(string|int $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
