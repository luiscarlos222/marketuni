<?php
require_once 'config/conexion.php';

$tituloPagina = 'Inicio';
$paginaActual = 'inicio';
$ocultarBuscador = true;
include 'includes/encabezado.php';

$conteoProductos = (int) valor('SELECT COUNT(*) FROM productos WHERE disponible = 1');
$conteoEmprendimientos = (int) valor('SELECT COUNT(*) FROM emprendimientos');

$listaCategorias = filas(
    'SELECT c.*, COUNT(p.id) AS total
     FROM categorias c
     LEFT JOIN productos p ON p.categoria_id = c.id AND p.disponible = 1
     GROUP BY c.id
     ORDER BY c.nombre'
);

$todosLosProductos = filas(sqlProductos() . ' ORDER BY p.disponible DESC, p.creado_en DESC');

$iconos = array(
    'Alimentos y bebidas' => '🍩',
    'Accesorios' => '👜',
    'Papeleria y utiles' => '📒',
    'Servicios tecnicos' => '💻',
    'Manualidades y artesania' => '🧶',
    'Ropa y uniformes' => '👕',
    'Tecnologia' => '📱',
    'Otros' => '✨'
);
?>

<section class="portada">
    <h1>El mercado de los <strong>emprendedores</strong> de la universidad</h1>
    <p>
        MarketUni centraliza los emprendimientos liderados por estudiantes: alimentos, accesorios,
        papelería, servicios técnicos y manualidades, en un solo lugar donde comprar y vender
        dentro del campus deja de depender del voz a voz.
    </p>
    <?php include 'includes/buscador.php'; ?>
    <div class="portada-acciones">
        <a href="productos.php" class="boton">Explorar productos</a>
        <?php if (esEmprendedor()): ?>
            <a href="publicar.php" class="boton boton-secundario">Publicar un producto</a>
        <?php elseif (!estaConectado()): ?>
            <a href="registro.php?tipo=emprendedor" class="boton boton-secundario">Soy Emprendedor</a>
        <?php endif; ?>
    </div>
</section>

<main>
    <div class="contenedor">

        <section class="seccion">
            <div class="seccion-titulo">
                <h2>Explora por categoría</h2>
                <p>Las categorías más ofertadas y demandadas por la comunidad, según el diagnóstico del proyecto.</p>
            </div>

            <div class="rejilla-categorias">
                <?php foreach ($listaCategorias as $categoria): ?>
                    <a class="tarjeta-categoria" href="productos.php?categoria=<?php echo (int) $categoria['id']; ?>">
                        <div class="icono"><?php echo isset($iconos[$categoria['nombre']]) ? $iconos[$categoria['nombre']] : '📦'; ?></div>
                        <h3><?php echo e($categoria['nombre']); ?></h3>
                        <p><?php echo e($categoria['descripcion']); ?></p>
                        <span class="conteo"><?php echo (int) $categoria['total']; ?> publicación(es)</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="seccion" id="productos">
            <div class="seccion-titulo">
                <h2>Todos los productos</h2>
                <p>Lo que los estudiantes de la comunidad ofrecen en el campus (<?php echo count($todosLosProductos); ?> publicación(es)).</p>
            </div>

            <?php if (count($todosLosProductos) === 0): ?>
                <div class="lista-vacia">
                    <h3>Aún no hay publicaciones</h3>
                    <p>Sé la primera persona en publicar su emprendimiento.</p>
                    <?php if (!estaConectado()): ?>
                        <a href="registro.php?tipo=emprendedor" class="boton">Soy Emprendedor</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="rejilla-productos">
                    <?php foreach ($todosLosProductos as $producto): ?>
                        <?php include 'includes/tarjeta-producto.php'; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="seccion">
            <div class="seccion-titulo">
                <h2>El problema que resolvemos</h2>
                <p>Datos del estudio GUESSS 2024 citados por El Colombiano sobre emprendimiento universitario en Colombia.</p>
            </div>

            <div class="datos-investigacion">
                <div>
                    <div class="porcentaje">27.3 %</div>
                    <p>de los universitarios colombianos ya son emprendedores activos</p>
                </div>
                <div>
                    <div class="porcentaje">18.6 %</div>
                    <p>se identifica como emprendedor naciente</p>
                </div>
                <div>
                    <div class="porcentaje">10.2 %</div>
                    <p>de los emprendimientos activos opera en el sector tecnología</p>
                </div>
                <div>
                    <div class="porcentaje"><?php echo $conteoProductos; ?></div>
                    <p>productos publicados en MarketUni</p>
                </div>
                <div>
                    <div class="porcentaje"><?php echo $conteoEmprendimientos; ?></div>
                    <p>emprendimientos de estudiantes registrados</p>
                </div>
                <p class="fuente">Fuente: GUESSS 2024 (cfr. El Colombiano, 2024).</p>
            </div>
        </section>

    </div>
</main>

<?php include 'includes/pie.php'; ?>
