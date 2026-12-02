<?php

declare(strict_types=1);

$id = filter_var($argv[1] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 2147483647],
]);
if ($id === false) {
    fwrite(STDERR, "Uso: php bin/consultar.php <id positivo>\n");
    exit(1);
}

$pdo = require dirname(__DIR__) . '/config/pdo.php';
$sql = 'SELECT id, titulo FROM catalogo_aula WHERE id = :id';
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$fila = $stmt->fetch();

var_export($fila);
echo PHP_EOL;
