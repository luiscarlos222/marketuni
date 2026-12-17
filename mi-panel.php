<?php
require_once 'config/conexion.php';

requiereEmprendedor();

$idEmprendimiento = idEmprendimientoActual();
$bienvenida = isset($_GET['bienvenida']);
$publicado = isset($_GET['publicado']);
$eliminado = isset($_GET['eliminado']);

$emprendimiento = fila(
    'SELECT e.*, c.nombre AS categoria, u.nombre AS titular, u.correo, u.programa, u.telefono
     FROM emprendimientos e
     INNER JOIN usuarios u ON u.id = e.usuario_id
     LEFT JOIN categorias c ON c.id = e.categoria_id
     WHERE e.id = ?',
    array($idEmprendimiento)
);

$totalProductos = 0;
$totalDisponibles = 0;
$totalMensajes = 0;
$productos = array();
$mensajes = array();

if ($emprendimiento) {
    $cuenta = fila(
        'SELECT COUNT(*) AS total, SUM(disponible = 1) AS disponibles
         FROM productos WHERE emprendimiento_id = ?',
        array($idEmprendimiento)
    );
    $totalProductos = (int) $cuenta['total'];
    $totalDisponibles = (int) $cuenta['disponibles'];

    $productos = filas(
        'SELECT p.*, c.nombre AS categoria
         FROM productos p
         INNER JOIN categorias c ON c.id = p.categoria_id
         WHERE p.emprendimiento_id = ?
         ORDER BY p.creado_en DESC',
        array($idEmprendimiento)
    );

    $mensajes = filas(
        'SELECT m.*, p.titulo AS producto
         FROM mensajes m
         INNER JOIN productos p ON p.id = m.producto_id
         WHERE p.emprendimiento_id = ?
         ORDER BY m.creado_en DESC',
        array($idEmprendimiento)
    );
    $totalMensajes = count($mensajes);
}

$tituloPagina = 'Mi panel';
$paginaActual = 'panel';
$ocultarBuscador = true;
include 'includes/encabezado.php';
?>

<main>
    <div class="contenedor">

        <p class="migas"><a href="index.php">Inicio</a> &raquo; Mi panel</p>

        <div class="seccion-titulo">
            <h2>Mi panel</h2>
            <p>Hola, <?php echo e(nombreUsuario()); ?>. Aquí administras tu emprendimiento y tus publicaciones.</p>
        </div>

        <?php if ($bienvenida): ?>
            <div class="aviso aviso-exito">Tu cuenta fue creada correctamente. Ya puedes publicar tu primer producto.</div>
        <?php endif; ?>

        <?php if ($publicado): ?>
            <div class="aviso aviso-exito">Tu producto fue publicado y ya aparece en el buscador de la comunidad.</div>
        <?php endif; ?>

        <?php if ($eliminado): ?>
            <div class="aviso aviso-info">El producto fue eliminado de tu catálogo.</div>
        <?php endif; ?>

        <div class="rejilla-tarjetas">
            <div class="tarjeta-dato">
                <div class="numero"><?php echo $totalProductos; ?></div>
                <div class="rotulo">Productos publicados</div>
            </div>
            <div class="tarjeta-dato destacada">
                <div class="numero"><?php echo $totalDisponibles; ?></div>
                <div class="rotulo">Productos disponibles</div>
            </div>
            <div class="tarjeta-dato">
                <div class="numero"><?php echo $totalMensajes; ?></div>
                <div class="rotulo">Mensajes recibidos</div>
            </div>
        </div>

        <?php if (!$emprendimiento): ?>
            <div class="lista-vacia">
                <h3>Todavía no tienes un emprendimiento</h3>
                <p>Registra el nombre de tu emprendimiento para empezar a publicar.</p>
                <a href="publicar.php" class="boton">Publicar un producto</a>
            </div>
        <?php else: ?>

            <section class="seccion">
                <div class="seccion-titulo">
                    <h2>Datos de mi emprendimiento</h2>
                </div>

                <div class="envoltura-tabla">
                    <table>
                        <tbody>
                            <tr>
                                <th style="width: 220px;">Nombre</th>
                                <td><?php echo e($emprendimiento['nombre']); ?></td>
                            </tr>
                            <tr>
                                <th>Titular</th>
                                <td><?php echo e($emprendimiento['titular']); ?> &middot; <?php echo e($emprendimiento['programa']); ?></td>
                            </tr>
                            <tr>
                                <th>Categoría principal</th>
                                <td><?php echo e($emprendimiento['categoria'] !== null ? $emprendimiento['categoria'] : 'Sin asignar'); ?></td>
                            </tr>
                            <tr>
                                <th>Contacto</th>
                                <td>
                                    <?php echo e($emprendimiento['telefono']); ?> &middot;
                                    <?php echo e($emprendimiento['correo']); ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Descripción</th>
                                <td><?php echo e($emprendimiento['descripcion'] !== null && $emprendimiento['descripcion'] !== '' ? $emprendimiento['descripcion'] : 'Sin descripción'); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="seccion">
                <div class="seccion-titulo">
                    <h2>Mi catálogo</h2>
                </div>

                <?php if (count($productos) === 0): ?>
                    <div class="lista-vacia">
                        <h3>No tienes productos publicados</h3>
                        <p>Publica tu primer producto o servicio para que la comunidad te encuentre.</p>
                        <a href="publicar.php" class="boton">Publicar mi primer producto</a>
                    </div>
                <?php else: ?>
                    <div class="envoltura-tabla">
                        <table>
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Categoría</th>
                                    <th>Precio</th>
                                    <th>Estado</th>
                                    <th>Publicado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($productos as $item): ?>
                                    <tr>
                                        <td>
                                            <a href="producto.php?id=<?php echo (int) $item['id']; ?>">
                                                <strong><?php echo e($item['titulo']); ?></strong>
                                            </a>
                                        </td>
                                        <td><?php echo e($item['categoria']); ?></td>
                                        <td><?php echo e(precioFormato($item['precio'])); ?></td>
                                        <td>
                                            <span class="estado <?php echo (int) $item['disponible'] === 1 ? 'estado-activo' : 'estado-inactivo'; ?>">
                                                <?php echo (int) $item['disponible'] === 1 ? 'Disponible' : 'Agotado'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo e(fechaCorta($item['creado_en'])); ?></td>
                                        <td>
                                            <div class="acciones-fila">
                                                <a href="publicar.php?editar=<?php echo (int) $item['id']; ?>">Editar</a>
                                                <form method="post" action="eliminar.php"
                                                      onsubmit="return confirm('¿Eliminar este producto del catálogo?');">
                                                    <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                                                    <button type="submit" class="enlace-peligro" style="background: none; border: none; cursor: pointer; padding: 0; font-family: inherit;">
                                                        Eliminar
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>

            <section class="seccion">
                <div class="seccion-titulo">
                    <h2>Mensajes recibidos</h2>
                </div>

                <?php if ($totalMensajes === 0): ?>
                    <div class="lista-vacia">
                        <h3>Todavía no tienes solicitudes de contacto</h3>
                        <p>Cuando un estudiante te escriba desde la ficha de un producto, el mensaje aparecerá aquí.</p>
                    </div>
                <?php else: ?>
                    <div class="envoltura-tabla">
                        <table>
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Remitente</th>
                                    <th>Mensaje</th>
                                    <th>Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($mensajes as $mensaje): ?>
                                    <tr>
                                        <td><?php echo e($mensaje['producto']); ?></td>
                                        <td>
                                            <strong><?php echo e($mensaje['nombre']); ?></strong><br>
                                            <span class="ayuda"><?php echo e($mensaje['correo']); ?></span>
                                        </td>
                                        <td><?php echo e($mensaje['mensaje']); ?></td>
                                        <td><?php echo e(fechaCorta($mensaje['creado_en'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>

        <?php endif; ?>

    </div>
</main>

<?php include 'includes/pie.php'; ?>
