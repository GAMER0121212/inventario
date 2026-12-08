
<?php

require_once __DIR__ . '/../src/validaciones.php';

// Casos de prueba para el nombre.
$casos = [
    ["Teclado", true],
    ["", false],
    ["AB", false],
    ["Mouse", true]
];

// Casos de prueba para la cantidad.
$casosCantidad = [
    [10, true],
    [1, true],
    [0, true],
    [-5, false]
];

// Casos de prueba para el precio, que ahora debe ser entero.
$casosPrecio = [
    ["100", true],
    ["250", true],
    ["0", true],
    ["25.50", false],
    ["-10", false],
    ["abc", false],
    ["10.999", false],
    ["", false]
];

$pasaron = 0;
$fallaron = 0;

echo "PRUEBAS DE NOMBRE\n";

foreach ($casos as [$entrada, $esperado]) {
    $obtenido = validarNombreProducto($entrada);

    if ($obtenido === $esperado) {
        echo "PASS - Probe el nombre: '$entrada'\n";
        $pasaron++;
    } else {
        echo "FAIL - Probe el nombre: '$entrada'\n";
        $fallaron++;
    }
}

echo "\nPRUEBAS DE CANTIDAD\n";

foreach ($casosCantidad as [$entrada, $esperado]) {
    $obtenido = validarCantidadProducto($entrada);

    if ($obtenido === $esperado) {
        echo "PASS - Probe la cantidad: $entrada\n";
        $pasaron++;
    } else {
        echo "FAIL - Probe la cantidad: $entrada\n";
        $fallaron++;
    }
}

echo "\nPRUEBAS DE PRECIO\n";

foreach ($casosPrecio as [$entrada, $esperado]) {
    $obtenido = validarPrecioProducto($entrada);

    if ($obtenido === $esperado) {
        echo "PASS - Probe el precio: '$entrada'\n";
        $pasaron++;
    } else {
        echo "FAIL - Probe el precio: '$entrada'\n";
        $fallaron++;
    }
}

echo "\nTotal PASS: $pasaron\n";
echo "Total FAIL: $fallaron\n";

exit($fallaron > 0 ? 1 : 0);
