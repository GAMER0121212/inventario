
<?php

// Validar que el nombre tenga entre 3 y 50 caracteres.
function validarNombreProducto(string $nombre): bool
{
    $longitud = mb_strlen($nombre, 'UTF-8');

    return $longitud >= 3 && $longitud <= 50;
}

// Validar que la cantidad sea un entero mayor o igual a cero.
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

// Validar que el precio sea un número entero mayor o igual a cero.
function validarPrecioProducto(string $precio): bool
{
    if (!preg_match('/^\d+$/', $precio)) {
        return false;
    }

    return filter_var(
        $precio,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 0]]
    ) !== false;
}
