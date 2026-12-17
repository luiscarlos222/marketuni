<?php
require_once 'config/conexion.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$aviso = '';
$error = '';

if ($id <= 0) {
    ir('productos.php');
}

$producto = fila(
    'SELECT p.*, e.nombre AS emprendimiento, e.descripcion AS descripcion_emprendimiento,
            c.nombre AS categoria, u.nombre AS vendedor, u.programa, u.telefono, u.correo
     FROM productos p
     INNER JOIN emprendimientos e ON e.id = p.emprendimiento_id
     INNER JOIN categorias c ON c.id = p.categoria_id
     INNER JOIN usuarios u ON u.id = e.usuario_id
     WHERE p.id = ?',
    array($id)
);

if (!$producto) {
    ir('productos.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre  = trim($_POST['nombre']);
    $correo  = trim($_POST['correo']);
    $texto   = trim($_POST['mensaje']);
    $usuario = estaConectado() ? (int) $_SESSION['usuario_id'] : null;

    if ($nombre === '' || $correo === '' || $texto === '') {
        $error = 'Debes completar tu nombre, tu correo y el mensaje.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo electrónico no tiene un formato válido.';
    } else {
        consultar(
            'INSERT INTO mensajes (producto_id, usuario_id, nombre, correo, mensaje)
             VALUES (?, ?, ?, ?, ?)',
            array($id, $usuario, $nombre, $correo, $texto)
        );

        $aviso = 'Tu mensaje fue enviado a ' . $producto['emprendimiento'] . '. Te responderán pronto.';
    }
}

$tituloPagina = $producto['titulo'];
$paginaActual = 'productos';
include 'includes/encabezado.php';
?>

<main>
    <div class="contenedor">

        <p class="migas">
            <a href="index.php">Inicio</a> &raquo;
            <a href="productos.php">Explorar</a> &raquo;
            <a href="productos.php?categoria=<?php echo (int) $producto['categoria_id']; ?>"><?php echo e($producto['categoria']); ?></a> &raquo;
            <?php echo e($producto['titulo']); ?>
        </p>

        <section class="ficha">
            <img class="ficha-imagen" src="<?php echo e(rutasImagen($producto['imagen'])); ?>" alt="<?php echo e($producto['titulo']); ?>">

            <div>
                <span class="etiqueta"><?php echo e($producto['categoria']); ?></span>
                <h1><?php echo e($producto['titulo']); ?></h1>
                <p class="precio"><?php echo e(precioFormato($producto['precio'])); ?></p>
                <p class="descripcion"><?php echo nl2br(e($producto['descripcion'])); ?></p>

                <?php if ((int) $producto['disponible'] === 0): ?>
                    <div class="aviso aviso-error">Este producto está agotado por el momento.</div>
                <?php elseif (esComprador()): ?>
                    <form class="compra" method="post" action="carrito.php">
                        <input type="hidden" name="accion" value="agregar">
                        <input type="hidden" name="producto_id" value="<?php echo (int) $producto['id']; ?>">
                        <input type="hidden" name="volver" value="<?php echo e($_SERVER['REQUEST_URI']); ?>">
                        <div class="selector-cantidad">
                            <button type="button" aria-label="Disminuir cantidad" onclick="this.form.cantidad.stepDown()">&minus;</button>
                            <input type="number" name="cantidad" value="1" min="1" max="<?php echo CANTIDAD_MAXIMA; ?>" aria-label="Cantidad">
                            <button type="button" aria-label="Aumentar cantidad" onclick="this.form.cantidad.stepUp()">+</button>
                        </div>
                        <button type="submit" class="boton">Agregar al carrito</button>
                    </form>
                <?php elseif (!estaConectado()): ?>
                    <div class="compra">
                        <a class="boton" href="iniciar-sesion.php?volver=<?php echo e(urlencode($_SERVER['REQUEST_URI'])); ?>">Inicia sesión para comprar</a>
                        <a class="enlace-limpiar" href="registro.php">Crear una cuenta</a>
                    </div>
                <?php endif; ?>

                <div class="datos-vendedor">
                    <h3>Emprendimiento: <?php echo e($producto['emprendimiento']); ?></h3>
                    <p><?php echo e($producto['descripcion_emprendimiento']); ?></p>
                    <p>
                        <strong>Emprendedor:</strong> <?php echo e($producto['vendedor']); ?>
                        <?php echo $producto['programa'] ? ' &middot; ' . e($producto['programa']) : ''; ?><br>
                        <strong>Teléfono:</strong> <?php echo e($producto['telefono']); ?> &middot;
                        <strong>Correo:</strong> <?php echo e($producto['correo']); ?>
                    </p>
                </div>

                <a href="productos.php?categoria=<?php echo (int) $producto['categoria_id']; ?>" class="boton boton-azul boton-pequeno">Ver productos similares</a>
            </div>
        </section>

        <section class="seccion seccion-estrecha">
            <div class="seccion-titulo">
                <h2>Contactar al vendedor</h2>
                <p>Envía tu solicitud de contacto: llegará directamente al panel del emprendedor.</p>
            </div>

            <div class="tarjeta-formulario">
                <?php if ($aviso !== ''): ?>
                    <div class="aviso aviso-exito"><?php echo e($aviso); ?></div>
                <?php endif; ?>

                <?php if ($error !== ''): ?>
                    <div class="aviso aviso-error"><?php echo e($error); ?></div>
                <?php endif; ?>

                <form method="post" action="producto.php?id=<?php echo (int) $producto['id']; ?>">
                    <div class="fila">
                        <div class="campo">
                            <label for="nombre">Tu nombre *</label>
                            <input type="text" id="nombre" name="nombre"
                                   value="<?php echo e(estaConectado() ? nombreUsuario() : ''); ?>" required>
                        </div>
                        <div class="campo">
                            <label for="correo">Tu correo *</label>
                            <input type="email" id="correo" name="correo"
                                   value="<?php echo e(estaConectado() && isset($_SESSION['usuario_correo']) ? $_SESSION['usuario_correo'] : ''); ?>" required>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="mensaje">Mensaje *</label>
                        <textarea id="mensaje" name="mensaje" required>Hola, me interesa tu producto <?php echo e($producto['titulo']); ?>. Quisiera saber si...</textarea>
                    </div>

                    <div class="acciones-formulario">
                        <button type="submit" class="boton">Enviar mensaje</button>
                        <?php if (!estaConectado()): ?>
                            <a href="registro.php" class="enlace-limpiar">Crear una cuenta para comprar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </section>

    </div>
</main>

<?php include 'includes/pie.php'; ?>
