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

echo "--- Validación de Cantidad ---" . PHP_EOL;
foreach ($casosCantidad as [$entrada, $esperado]) {
    $obtenido = validarCantidadProducto($entrada);
    $etiqueta = is_string($entrada) ? '"' . $entrada . '"' : (string) $entrada;

    if ($obtenido === $esperado) {
        echo "$etiqueta: pasó" . PHP_EOL;
    } else {
        echo "$etiqueta: falló" . PHP_EOL;
        $codigoSalida = 1;
    }
}

try {
    require __DIR__ . '/conexion_pruebas.php';
    echo "Conectado: Se conectó a la base inventarioPruebas." . PHP_EOL;
    $conexion->beginTransaction();
    $nombre = 'Prueba';
    $cantidad = 5;
    $consulta = $conexion->prepare(
        'INSERT INTO productos (nombre, cantidad)
         VALUES (:nombre, :cantidad)'
    );
    $consulta->execute([
        'nombre' => $nombre,
        'cantidad' => $cantidad
    ]);
    $id = $conexion->lastInsertId();
    echo "Correcto: inserción realizada. ID: $id" . PHP_EOL;
    
     
    $consulta = $conexion->prepare(
    'SELECT nombre, cantidad
     FROM productos
     WHERE id = :id'
    );

    $consulta->execute(['id' => $id]);
    $producto = $consulta->fetch();

    if (
        $producto !== false
        && $producto['nombre'] === $nombre
        && (int) $producto['cantidad'] === $cantidad
    ) {
    echo "CORRECTO: nombre y cantidad coinciden." . PHP_EOL;
    } else {
        echo "ERROR: producto no encontrado o datos diferentes."
            . PHP_EOL;
        $codigoSalida = 1;
    }
} catch (PDOException $error) {
    echo "ERROR: " . $error->getMessage() . PHP_EOL;
    $codigoSalida = 1;
} finally {
    if ($conexion !== null && $conexion->inTransaction()) {
        $conexion->rollBack();
        echo "Limpieza: inserción eliminada." . PHP_EOL;
    }
}
exit($codigoSalida);