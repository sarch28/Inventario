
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

$fallos = 0;

echo "--- Validación de Nombre ---\n";

foreach ($casos as [$entrada, $esperado]) {
    $obtenido = validarNombreProducto($entrada);

    if ($obtenido === $esperado) {
        echo "La prueba paso: " . var_export($entrada, true) . "\n";
    } else {
        echo "FAIL: el resultado no fue el esperado.\n";
        $fallos++;
    }
}

echo "\n--- Validación de Cantidad ---\n";

foreach ($casosCantidad as [$entrada, $esperado]) {
    $obtenido = validarCantidadProducto($entrada);

    if ($obtenido === $esperado) {
        echo "La prueba paso: " . var_export($entrada, true) . "\n";
    } else {
        echo "FAIL: el resultado no fue el esperado.\n";
        $fallos++;
    }
}

$total = count($casos) + count($casosCantidad);
$aprobadas = $total - $fallos;

echo "\nPruebas realizadas: $total";
echo "\nAprobadas: $aprobadas";
echo "\nFallidas: $fallos\n";

if ($fallos > 0) {
    exit(1);
}
