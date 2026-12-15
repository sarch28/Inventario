<?php

require_once __DIR__ . '/../src/validaciones.php';

$conexion = null;
$codigoSalida = 0;

$casosCantidad = [
    [10, true],
    [0, true],
    [-5, false],
    ['abc', false],
];

echo "--- Validacion de Cantidad ---" . PHP_EOL;

foreach ($casosCantidad as [$entrada, $esperado]) {
    $obtenido = validarCantidadProducto($entrada);

    if ($obtenido === $esperado) {
        echo "APROBADO: " . var_export($entrada, true) . PHP_EOL;
    } else {
        echo "FALLIDO: " . var_export($entrada, true) . PHP_EOL;
        $codigoSalida = 1;
    }
}

try {
    require __DIR__ . '/conexion_pruebas.php';

    echo "\n--- Prueba de integracion ---" . PHP_EOL;
    echo "CORRECTO: Conexion a la base de datos de pruebas." . PHP_EOL;

    $conexion->beginTransaction();

    $nombre = 'Cuaderno profesional';
    $cantidad = 7;
    $precio = '45.90';

    if (!validarNombreProducto($nombre)
        || !validarCantidadProducto($cantidad)
        || !validarPrecioProducto($precio)) {
        throw new RuntimeException('Datos de prueba invalidos.');
    }

    $consulta = $conexion->prepare(
        'INSERT INTO productos (nombre, cantidad, precio)
         VALUES (:nombre, :cantidad, :precio)'
    );

    $consulta->execute([
        'nombre' => $nombre,
        'cantidad' => $cantidad,
        'precio' => $precio
    ]);

    $id = $conexion->lastInsertId();

    echo "CORRECTO: Producto insertado. ID: $id" . PHP_EOL;

    $consulta = $conexion->prepare(
        'SELECT nombre, cantidad, precio
         FROM productos
         WHERE id = :id'
    );

    $consulta->execute(['id' => $id]);
    $producto = $consulta->fetch();

    if (
        $producto !== false
        && $producto['nombre'] === $nombre
        && (int) $producto['cantidad'] === $cantidad
        && (string) $producto['precio'] === $precio
    ) {
        echo "CORRECTO: Los datos coinciden." . PHP_EOL;
        echo "Producto: " . $producto['nombre'] . PHP_EOL;
        echo "Cantidad: " . $producto['cantidad'] . PHP_EOL;
        echo "Precio: " . $producto['precio'] . PHP_EOL;
    } else {
        echo "ERROR: Los datos no coinciden." . PHP_EOL;
        $codigoSalida = 1;
    }

    if (!validarPrecioProducto('-20')) {
        echo "CORRECTO: Precio negativo rechazado." . PHP_EOL;
    } else {
        echo "ERROR: Precio negativo aceptado." . PHP_EOL;
        $codigoSalida = 1;
    }

} catch (Exception $error) {
    echo "ERROR: " . $error->getMessage() . PHP_EOL;
    $codigoSalida = 1;

} finally {
    if ($conexion !== null && $conexion->inTransaction()) {
        $conexion->rollBack();
        echo "Limpieza: Registro de prueba eliminado." . PHP_EOL;
    }
}

if ($codigoSalida === 0) {
    echo "RESULTADO: Prueba de integracion aprobada." . PHP_EOL;
} else {
    echo "RESULTADO: Prueba de integracion fallida." . PHP_EOL;
}

exit($codigoSalida);