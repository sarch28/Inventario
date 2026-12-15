<?php

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/validaciones.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$cantidad = $_POST['cantidad'] ?? '';
$precio = $_POST['precio'] ?? '';

if ($nombre === '' || $cantidad === '' || $precio === '') {
    header('Location: index.php?estado=incompleto');
    exit;
}

if (!validarNombreProducto($nombre)) {
    header('Location: index.php?estado=nombre_invalido');
    exit;
}

if (!validarCantidadProducto($cantidad)) {
    header('Location: index.php?estado=cantidad_invalida');
    exit;
}

if (!validarPrecioProducto($precio)) {
    header('Location: index.php?estado=precio_invalido');
    exit;
}

$sentencia = $conexion->prepare(
    'INSERT INTO `producto-sara` (nombre, cantidad, precio)
     VALUES (:nombre, :cantidad, :precio)'
);

$sentencia->execute([
    'nombre' => $nombre,
    'cantidad' => (int) $cantidad,
    'precio' => $precio
]);

header('Location: index.php?estado=guardado');
exit;