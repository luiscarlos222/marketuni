<form class="buscador" action="productos.php" method="get" role="search">
    <input type="search" name="q" value="<?php echo e(isset($busqueda) ? $busqueda : ''); ?>"
           placeholder="Buscar productos, servicios o emprendimientos..." aria-label="Buscar productos">
    <button type="submit" class="boton">Buscar</button>
</form>
