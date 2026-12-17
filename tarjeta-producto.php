<?php
// Tarjeta de producto reutilizable. Requiere la variable $producto (ver sqlProductos()).
$agotado = (int) $producto['disponible'] === 0;
$urlFicha = 'producto.php?id=' . (int) $producto['id'];
$inicial = mb_strtoupper(mb_substr($producto['emprendimiento'], 0, 1, 'UTF-8'), 'UTF-8');
$datosVendedor = 'Por ' . $producto['vendedor'];
if ($producto['programa'] !== null && $producto['programa'] !== '') {
    $datosVendedor .= ' · ' . $producto['programa'];
}
?>
<article class="tarjeta-producto<?php echo $agotado ? ' marcador-agotado' : ''; ?>">
    <a class="imagen-enlace" href="<?php echo e($urlFicha); ?>">
        <img class="imagen" src="<?php echo e(rutasImagen($producto['imagen'])); ?>" alt="<?php echo e($producto['titulo']); ?>" loading="lazy">
    </a>
    <?php if ($agotado): ?>
        <span class="cinta-agotado">AGOTADO</span>
    <?php endif; ?>
    <div class="cuerpo">
        <span class="etiqueta"><?php echo e($producto['categoria']); ?></span>
        <h3><?php echo e($producto['titulo']); ?></h3>
        <p class="descripcion"><?php echo e(mb_strimwidth($producto['descripcion'], 0, 90, '...', 'UTF-8')); ?></p>

        <div class="vendedor">
            <span class="avatar" aria-hidden="true"><?php echo e($inicial); ?></span>
            <span class="vendedor-datos">
                <strong><?php echo e($producto['emprendimiento']); ?></strong>
                <small><?php echo e($datosVendedor); ?></small>
            </span>
        </div>

        <p class="precio"><?php echo e(precioFormato($producto['precio'])); ?></p>

        <div class="acciones-tarjeta">
            <a class="enlace-ficha" href="<?php echo e($urlFicha); ?>">Ver ficha</a>
            <?php if ($agotado): ?>
                <button type="button" class="boton" disabled>Agotado</button>
            <?php elseif (esComprador()): ?>
                <form method="post" action="carrito.php">
                    <input type="hidden" name="accion" value="agregar">
                    <input type="hidden" name="producto_id" value="<?php echo (int) $producto['id']; ?>">
                    <input type="hidden" name="volver" value="<?php echo e($_SERVER['REQUEST_URI']); ?>">
                    <button type="submit" class="boton">Agregar</button>
                </form>
            <?php elseif (!estaConectado()): ?>
                <a class="boton" href="iniciar-sesion.php?volver=<?php echo e(urlencode($_SERVER['REQUEST_URI'])); ?>">Comprar</a>
            <?php endif; ?>
        </div>
    </div>
</article>
