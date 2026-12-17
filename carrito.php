<?php
require_once 'config/conexion.php';

requiereComprador();

$idUsuario = (int) $_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = postTexto('accion');
    $idProducto = (int) postTexto('producto_id');
    $cantidad = max(1, min(CANTIDAD_MAXIMA, (int) postTexto('cantidad', 1)));

    if ($accion === 'agregar') {
        $producto = fila('SELECT titulo, disponible FROM productos WHERE id = ?', array($idProducto));

        if (!$producto) {
            avisoFlash('Ese producto ya no existe.', 'error');
        } elseif ((int) $producto['disponible'] === 0) {
            avisoFlash('«' . $producto['titulo'] . '» está agotado por el momento.', 'error');
        } else {
            consultar(
                'INSERT INTO carrito (usuario_id, producto_id, cantidad) VALUES (?, ?, ?)
                 ON DUPLICATE KEY UPDATE cantidad = LEAST(?, cantidad + ?)',
                array($idUsuario, $idProducto, $cantidad, CANTIDAD_MAXIMA, $cantidad)
            );
            avisoFlash('«' . $producto['titulo'] . '» se agregó al carrito.');
        }

        ir(destinoSeguro(postTexto('volver'), 'carrito.php'));
    }

    if ($accion === 'actualizar') {
        consultar(
            'UPDATE carrito SET cantidad = ? WHERE usuario_id = ? AND producto_id = ?',
            array($cantidad, $idUsuario, $idProducto)
        );
    }

    if ($accion === 'eliminar') {
        consultar(
            'DELETE FROM carrito WHERE usuario_id = ? AND producto_id = ?',
            array($idUsuario, $idProducto)
        );
        avisoFlash('El producto se quitó del carrito.', 'info');
    }

    ir('carrito.php');
}

$items = filas(
    'SELECT c.producto_id, c.cantidad, p.titulo, p.precio, p.imagen, p.disponible,
            e.nombre AS emprendimiento, u.nombre AS vendedor
     FROM carrito c
     INNER JOIN productos p ON p.id = c.producto_id
     INNER JOIN emprendimientos e ON e.id = p.emprendimiento_id
     INNER JOIN usuarios u ON u.id = e.usuario_id
     WHERE c.usuario_id = ?
     ORDER BY c.creado_en DESC',
    array($idUsuario)
);

$total = 0;
$unidades = 0;

foreach ($items as $item) {
    if ((int) $item['disponible'] === 1) {
        $total += (float) $item['precio'] * (int) $item['cantidad'];
        $unidades += (int) $item['cantidad'];
    }
}

$tituloPagina = 'Mi carrito';
$paginaActual = 'carrito';
include 'includes/encabezado.php';
?>

<main>
    <div class="contenedor">

        <p class="migas"><a href="index.php">Inicio</a> &raquo; Mi carrito</p>

        <div class="seccion-titulo">
            <h2>Mi carrito</h2>
            <p>Revisa tus productos, ajusta las cantidades y consulta el total.</p>
        </div>

        <?php if (count($items) === 0): ?>
            <div class="lista-vacia">
                <h3>Tu carrito está vacío</h3>
                <p>Explora los emprendimientos de la comunidad y agrega lo que te guste.</p>
                <a href="productos.php" class="boton">Explorar productos</a>
            </div>
        <?php else: ?>
            <div class="carrito">
                <div class="lista-carrito">
                    <?php foreach ($items as $item): ?>
                        <?php $agotado = (int) $item['disponible'] === 0; ?>
                        <article class="item-carrito<?php echo $agotado ? ' marcador-agotado' : ''; ?>">
                            <a href="producto.php?id=<?php echo (int) $item['producto_id']; ?>">
                                <img src="<?php echo e(rutasImagen($item['imagen'])); ?>" alt="<?php echo e($item['titulo']); ?>">
                            </a>

                            <div class="item-info">
                                <h3><a href="producto.php?id=<?php echo (int) $item['producto_id']; ?>"><?php echo e($item['titulo']); ?></a></h3>
                                <p class="item-meta">
                                    <?php echo e($item['emprendimiento']); ?> &middot; <?php echo e($item['vendedor']); ?>
                                </p>
                                <p class="item-meta"><?php echo e(precioFormato($item['precio'])); ?> c/u</p>
                                <?php if ($agotado): ?>
                                    <span class="estado estado-inactivo">Agotado: no se incluye en el total</span>
                                <?php endif; ?>
                            </div>

                            <div class="item-controles">
                                <?php if (!$agotado): ?>
                                    <form method="post" action="carrito.php">
                                        <input type="hidden" name="accion" value="actualizar">
                                        <input type="hidden" name="producto_id" value="<?php echo (int) $item['producto_id']; ?>">
                                        <div class="selector-cantidad">
                                            <button type="button" aria-label="Disminuir cantidad" onclick="this.form.cantidad.stepDown(); this.form.submit();">&minus;</button>
                                            <input type="number" name="cantidad" value="<?php echo (int) $item['cantidad']; ?>" min="1" max="<?php echo CANTIDAD_MAXIMA; ?>" aria-label="Cantidad" onchange="this.form.submit()">
                                            <button type="button" aria-label="Aumentar cantidad" onclick="this.form.cantidad.stepUp(); this.form.submit();">+</button>
                                        </div>
                                        <noscript><button type="submit" class="boton boton-pequeno">Actualizar</button></noscript>
                                    </form>
                                    <span class="item-subtotal"><?php echo e(precioFormato((float) $item['precio'] * (int) $item['cantidad'])); ?></span>
                                <?php endif; ?>

                                <form method="post" action="carrito.php">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="producto_id" value="<?php echo (int) $item['producto_id']; ?>">
                                    <button type="submit" class="boton-texto">Eliminar</button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <aside class="resumen-carrito">
                    <h3>Resumen del pedido</h3>
                    <div class="linea">
                        <span>Productos</span>
                        <span><?php echo $unidades; ?></span>
                    </div>
                    <div class="linea linea-total">
                        <span>Total</span>
                        <span class="total"><?php echo e(precioFormato($total)); ?></span>
                    </div>
                    <a href="productos.php" class="enlace-limpiar">Seguir comprando</a>
                </aside>
            </div>
        <?php endif; ?>

    </div>
</main>

<?php include 'includes/pie.php'; ?>
