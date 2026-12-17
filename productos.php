<?php
require_once 'config/conexion.php';

$tituloPagina = 'Explorar';
$paginaActual = 'productos';

$busqueda    = isset($_GET['q']) ? trim($_GET['q']) : '';
$idCategoria = isset($_GET['categoria']) ? (int) $_GET['categoria'] : 0;
$precioMax   = isset($_GET['precio_max']) && $_GET['precio_max'] !== '' ? (float) $_GET['precio_max'] : 0;
$orden       = isset($_GET['orden']) ? $_GET['orden'] : 'recientes';

$ordenesPermitidos = array('recientes', 'precio_asc', 'precio_desc', 'alfabetico');
if (!in_array($orden, $ordenesPermitidos, true)) {
    $orden = 'recientes';
}

$consulta = sqlProductos() . ' WHERE 1 = 1';

$condiciones = array();
$parametros = array();

if ($busqueda !== '') {
    $condiciones[] = '(p.titulo LIKE ? OR p.descripcion LIKE ? OR e.nombre LIKE ? OR u.nombre LIKE ?)';
    $termino = '%' . $busqueda . '%';
    array_push($parametros, $termino, $termino, $termino, $termino);
}

if ($idCategoria > 0) {
    $condiciones[] = 'p.categoria_id = ?';
    $parametros[] = $idCategoria;
}

if ($precioMax > 0) {
    $condiciones[] = 'p.precio <= ?';
    $parametros[] = $precioMax;
}

if (count($condiciones) > 0) {
    $consulta .= ' AND ' . implode(' AND ', $condiciones);
}

switch ($orden) {
    case 'precio_asc':
        $consulta .= ' ORDER BY p.precio ASC';
        break;
    case 'precio_desc':
        $consulta .= ' ORDER BY p.precio DESC';
        break;
    case 'alfabetico':
        $consulta .= ' ORDER BY p.titulo ASC';
        break;
    default:
        $consulta .= ' ORDER BY p.creado_en DESC';
}

$productos = filas($consulta, $parametros);
$total = count($productos);

$listaCategorias = categorias();

include 'includes/encabezado.php';
?>

<main>
    <div class="contenedor">

        <p class="migas"><a href="index.php">Inicio</a> &raquo; Explorar productos</p>

        <section class="seccion">
            <div class="seccion-titulo">
                <h2>Explora los emprendimientos</h2>
                <p>Usa los filtros para encontrar rápido el producto o servicio que necesitas.</p>
            </div>

            <form class="panel-filtros" action="productos.php" method="get">
                <h3>Filtros de búsqueda</h3>
                <input type="hidden" name="q" value="<?php echo e($busqueda); ?>">

                <div class="filtros">
                    <div class="campo">
                        <label for="categoria">Categoría</label>
                        <select id="categoria" name="categoria">
                            <option value="0">Todas las categorías</option>
                            <?php foreach ($listaCategorias as $categoria): ?>
                                <option value="<?php echo (int) $categoria['id']; ?>" <?php echo $idCategoria === (int) $categoria['id'] ? 'selected' : ''; ?>>
                                    <?php echo e($categoria['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="campo">
                        <label for="precio_max">Precio máximo</label>
                        <input type="number" id="precio_max" name="precio_max" min="0" step="1000"
                               value="<?php echo $precioMax > 0 ? e($precioMax) : ''; ?>" placeholder="Sin límite">
                    </div>

                    <div class="campo">
                        <label for="orden">Ordenar por</label>
                        <select id="orden" name="orden">
                            <option value="recientes" <?php echo $orden === 'recientes' ? 'selected' : ''; ?>>Más recientes</option>
                            <option value="precio_asc" <?php echo $orden === 'precio_asc' ? 'selected' : ''; ?>>Menor precio</option>
                            <option value="precio_desc" <?php echo $orden === 'precio_desc' ? 'selected' : ''; ?>>Mayor precio</option>
                            <option value="alfabetico" <?php echo $orden === 'alfabetico' ? 'selected' : ''; ?>>Nombre (A - Z)</option>
                        </select>
                    </div>
                </div>

                <div class="acciones-filtros">
                    <button type="submit" class="boton boton-azul">Aplicar filtros</button>
                    <a href="productos.php" class="enlace-limpiar">Limpiar búsqueda</a>
                </div>
            </form>

            <p class="ayuda">Se encontraron <strong><?php echo $total; ?></strong> publicación(es)<?php echo $busqueda !== '' ? ' para «' . e($busqueda) . '»' : ''; ?>.</p>

            <?php if ($total === 0): ?>
                <div class="lista-vacia">
                    <h3>No encontramos resultados</h3>
                    <p>Prueba con otra palabra clave o quita los filtros aplicados.</p>
                    <a href="productos.php" class="boton">Ver todos los productos</a>
                </div>
            <?php else: ?>
                <div class="rejilla-productos">
                    <?php foreach ($productos as $producto): ?>
                        <?php include 'includes/tarjeta-producto.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

    </div>
</main>

<?php include 'includes/pie.php'; ?>
