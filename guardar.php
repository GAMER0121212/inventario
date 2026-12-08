
<?php

// ============================================
// 1. IDENTIFICADOR Y TIEMPO DE LA SOLICITUD
// ============================================

$idSolicitud = bin2hex(random_bytes(8));
$inicioSolicitud = microtime(true);


// ============================================
// 2. FUNCIÓN PARA REGISTRAR LAS TRAZAS
// ============================================

function registrarEtapa(
    string $id,
    string $etapa,
    float $inicio
): void {

    $tiempoMs = round(
        (microtime(true) - $inicio) * 1000,
        2
    );

    $mensaje = date('c')
        . " | solicitud=$id"
        . " | etapa=$etapa"
        . " | transcurrido_ms=$tiempoMs"
        . PHP_EOL;

    error_log(
        $mensaje,
        3,
        'C:/xampp/inventario-logs/eventos.log'
    );
}


// ============================================
// 3. CONEXIÓN Y FUNCIONES DE VALIDACIÓN
// ============================================

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/validaciones.php';


// ============================================
// 4. COMPROBAR EL MÉTODO POST
// ============================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

registrarEtapa(
    $idSolicitud,
    'recepcion',
    $inicioSolicitud
);


// ============================================
// 5. OBTENER LOS DATOS DEL FORMULARIO
// ============================================

$nombre = $_POST['nombre'] ?? '';
$cantidad = $_POST['cantidad'] ?? '';
$precio = $_POST['precio'] ?? '';


// ============================================
// 6. COMPROBAR LOS TIPOS DE DATOS
// ============================================

if (
    !is_string($nombre) ||
    !is_string($cantidad) ||
    !is_string($precio)
) {
    header('Location: index.php?estado=incompleto');
    exit;
}


// ============================================
// 7. ELIMINAR ESPACIOS INNECESARIOS
// ============================================

$nombre = trim($nombre);
$cantidad = trim($cantidad);
$precio = trim($precio);


// ============================================
// 8. COMPROBAR CAMPOS VACÍOS
// ============================================

if (
    $nombre === '' ||
    $cantidad === '' ||
    $precio === ''
) {
    header('Location: index.php?estado=incompleto');
    exit;
}


// ============================================
// 9. VALIDAR EL NOMBRE
// ============================================

if (!validarNombreProducto($nombre)) {
    header('Location: index.php?estado=nombre_invalido');
    exit;
}


// ============================================
// 10. VALIDAR LA CANTIDAD
// ============================================

$cantidadValidada = filter_var(
    $cantidad,
    FILTER_VALIDATE_INT
);

if (
    $cantidadValidada === false ||
    !validarCantidadProducto($cantidadValidada)
) {

    $mensaje = date('c')
        . " | WARNING | solicitud=$idSolicitud"
        . " | Registro rechazado: cantidad invalida"
        . PHP_EOL;

    error_log(
        $mensaje,
        3,
        'C:/xampp/inventario-logs/eventos.log'
    );

    registrarEtapa(
        $idSolicitud,
        'cantidad_invalida',
        $inicioSolicitud
    );

    header('Location: index.php?estado=cantidad_invalida');
    exit;
}



// ============================================
// 11. VALIDAR EL PRECIO
// ============================================

if (!validarPrecioProducto($precio)) {

    $mensaje = date('c')
        . " | WARNING | solicitud=$idSolicitud"
        . " | Registro rechazado: precio invalido"
        . PHP_EOL;

    error_log(
        $mensaje,
        3,
        'C:/xampp/inventario-logs/eventos.log'
    );

    registrarEtapa(
        $idSolicitud,
        'precio_invalido',
        $inicioSolicitud
    );

    header('Location: index.php?estado=precio_invalido');
    exit;
}

// Convertir el precio validado a número entero.
$precioValidado = (int) $precio;


// ============================================
// 12. REGISTRAR VALIDACIÓN CORRECTA
// ============================================

registrarEtapa(
    $idSolicitud,
    'validacion_correcta',
    $inicioSolicitud
);


// ============================================
// 13. INICIAR INSERCIÓN EN LA BASE DE DATOS
// ============================================

registrarEtapa(
    $idSolicitud,
    'inicio_insercion',
    $inicioSolicitud
);


// ============================================
// 14. GUARDAR EL PRODUCTO
// ============================================

$sentencia = $conexion->prepare(
    'INSERT INTO productos
    (nombre, cantidad, precio)
    VALUES
    (:nombre, :cantidad, :precio)'
);

$sentencia->execute([
    'nombre' => $nombre,
    'cantidad' => $cantidadValidada,
    'precio' => $precioValidado
]);


// ============================================
// 15. FINALIZAR INSERCIÓN
// ============================================

registrarEtapa(
    $idSolicitud,
    'fin_insercion',
    $inicioSolicitud
);


// ============================================
// 16. REGISTRAR OPERACIÓN EXITOSA
// ============================================

$mensaje = date('c')
    . " | INFO | solicitud=$idSolicitud"
    . " | Producto registrado correctamente"
    . PHP_EOL;

error_log(
    $mensaje,
    3,
    'C:/xampp/inventario-logs/eventos.log'
);


// ============================================
// 17. REGISTRAR REDIRECCIÓN
// ============================================

registrarEtapa(
    $idSolicitud,
    'envio_redireccion',
    $inicioSolicitud
);


// ============================================
// 18. REGRESAR AL INVENTARIO
// ============================================

header('Location: index.php?estado=guardado');
exit;
