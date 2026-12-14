<?php

function validarNombreProducto(string $nombre): bool
{
    $nombre = trim($nombre);

    return mb_strlen($nombre, 'UTF-8') >= 3
        && mb_strlen($nombre, 'UTF-8') <= 50;
}

function validarCantidadProducto($cantidad): bool
{
    if (!is_int($cantidad) && !is_string($cantidad)) {
        return false;
    }

    return filter_var(
        $cantidad,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0]]
    ) !== false;
}

function validarPrecioProducto($precio): bool
{
    if (!is_string($precio) && !is_int($precio) && !is_float($precio)) {
        return false;
    }

    $precio = trim((string) $precio);

    return preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $precio) === 1
        && (float) $precio > 0;
}