<?php

// Carga la conexión a la base de datos ($conexion) una sola vez
require_once __DIR__ . '/config/conexion.php';


$consulta = $conexion->query(
    'SELECT
        id,
        nombre,
        cantidad,
        precio,
        fecharegistro
    FROM productos
    ORDER BY id ASC'
);


$productos = $consulta->fetchAll(PDO::FETCH_ASSOC);


$estado = $_GET['estado'] ?? '';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>INVENTARIO</title>

 
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    
    <header class="encabezado">
        <div class="contenido-encabezado">
            <p class="etiqueta">GPDS</p>

            <h1>INVENTARIO</h1>

            <p>
                Registro y consulta de productos
            </p>
        </div>
    </header>

    <main class="contenedor">
      
        <section class="tarjeta formulario">
            <h2>Registrar producto</h2>

            <p class="descripcion">
                Escriba el nombre del producto, su cantidad y su precio.
            </p>

            
            <?php if ($estado === 'guardado'): ?>
                <div class="mensaje correcto">
                  
                </div>
            <?php endif; ?>

            <?php if ($estado === 'incompleto'): ?>
                <div class="mensaje error">
                    Debe completar todos los campos.
                </div>
            <?php endif; ?>

            <?php if ($estado === 'cantidad_invalida'): ?>
                <div class="mensaje error">
                    La cantidad debe ser un número entero mayor o igual a cero.
                </div>
            <?php endif; ?>

            <?php if ($estado === 'precio_invalido'): ?>
                <div class="mensaje error">
                    El precio debe ser un número mayor o igual a cero.
                </div>
            <?php endif; ?>

           
            <form action="guardar.php" method="POST">
                
                <div class="campo">
                    <label for="nombre">
                        Nombre del producto
                    </label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        maxlength="100"
                        placeholder="Ejemplo: Café"
                        required
                    >
                </div>

                <!-- Campo: cantidad entera mayor o igual a 0 -->
                <div class="campo">
                    <label for="cantidad">
                        Cantidad
                    </label>

                    <input
                        type="number"
                        id="cantidad"
                        name="cantidad"
                        step="1"
                        min="0"
                        placeholder="Ejemplo: 10"
                        required
                    >
                </div>

                <!-- Campo: precio decimal de 0.01 en 0.01 sin valores negativos -->
                <div class="campo">
                    <label for="precio">
                        Precio
                    </label>

                    <input
                        type="number"
                        id="precio"
                        name="precio"
                        step="1"
                        min="0"
                        placeholder="Ejemplo: 10.99"
                        required
                    >
                </div>

                <button type="submit">
                    Registrar producto
                </button>
            </form>
        </section>

    
        <section class="tarjeta listado">
            <div class="titulo-listado">
                <div>
                    <h2>Productos registrados</h2>

                    <!-- Muestra el número total de filas recuperadas -->
                    <p class="descripcion">
                        Total: <?php echo count($productos); ?>
                    </p>
                </div>
            </div>

            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Estado</th>
                            <th>Precio</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>

                    <tbody>
                      
                        <?php if (count($productos) === 0): ?>
                            <tr>
                                <td colspan="6" class="sin-registros">
                                    No hay productos registrados.
                                </td>
                            </tr>
                        <?php endif; ?>

                        
                        <?php foreach ($productos as $producto): ?>
                            <tr>
                                <td>
                                    <?php echo $producto['id']; ?>
                                </td>

                                <td>
                                 
                                    <?php
                                    echo htmlspecialchars(
                                        $producto['nombre']
                                    );
                                    ?>
                                </td>

                                <td>
                                    <?php echo $producto['cantidad']; ?>
                                </td>

                                <td>
                                    <!-- Indica disponibilidad según si hay existencia mayor a 0 -->
                                    <?php if ($producto['cantidad'] > 0): ?>
                                        <span class="estado disponible">
                                            Disponible
                                        </span>
                                    <?php else: ?>
                                        <span class="estado agotado">
                                            Sin existencia
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <!-- Formatea el precio a 2 decimales con signo de peso -->
                                    $<?php echo number_format((float) $producto['precio'], 2); ?>
                                </td>

                                <td>
                                    <?php
                                    echo $producto['fecharegistro'];
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>


    <footer>

    </footer>
</body>
</html>