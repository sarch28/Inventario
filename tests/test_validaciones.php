<?php

require_once __DIR__ . '/../src/validaciones.php';

$casos = [
    ["Teclado", true],
    ["", false],
    ["  ", false],
    ["Mouse", true],
];

$casosCantidad = [
    [10, true],
    [0, true],
    [-5, false],
    ["abc", false],
];

$casosPrecio = [
    ["35.50", true],
    ["100", true],
    ["0", false],
    ["-10", false],
    ["abc", false],
    ["15.999", false],
];

$fallos = 0;

echo "--- Validacion de Nombre ---\n";

foreach ($casos as [$entrada, $esperado]) {
    $obtenido = validarNombreProducto($entrada);

    if ($obtenido === $esperado) {
        echo "APROBADO: " . var_export($entrada, true) . "\n";
    } else {
        echo "FALLIDO: " . var_export($entrada, true) . "\n";
        $fallos++;
    }
}

echo "\n--- Validacion de Cantidad ---\n";

foreach ($casosCantidad as [$entrada, $esperado]) {
    $obtenido = validarCantidadProducto($entrada);

    if ($obtenido === $esperado) {
        echo "APROBADO: " . var_export($entrada, true) . "\n";
    } else {
        echo "FALLIDO: " . var_export($entrada, true) . "\n";
        $fallos++;
    }
}

echo "\n--- Validacion de Precio ---\n";

foreach ($casosPrecio as [$entrada, $esperado]) {
    $obtenido = validarPrecioProducto($entrada);

    if ($obtenido === $esperado) {
        echo "APROBADO: " . var_export($entrada, true) . "\n";
    } else {
        echo "FALLIDO: " . var_export($entrada, true) . "\n";
        $fallos++;
    }
}

$total = count($casos)
    + count($casosCantidad)
    + count($casosPrecio);

$aprobadas = $total - $fallos;

echo "\n--- RESUMEN DE PRUEBAS ---\n";
echo "Pruebas realizadas: $total\n";
echo "Aprobadas: $aprobadas\n";
echo "Fallidas: $fallos\n";

if ($fallos > 0) {
    exit(1);
}

exit(0);