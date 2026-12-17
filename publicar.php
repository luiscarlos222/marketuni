<?php
require_once 'config/conexion.php';

requiereEmprendedor();

$idEmprendimiento = idEmprendimientoActual();
$idEditar = isset($_GET['editar']) ? (int) $_GET['editar'] : 0;
$error = '';
$aviso = '';

$titulo = '';
$idCategoria = 0;
$descripcion = '';
$precio = '';
$disponible = 1;
$imagenActual = '';

$emprendimiento = fila(
    'SELECT nombre, descripcion FROM emprendimientos WHERE id = ?',
    array($idEmprendimiento)
);

if (!$emprendimiento) {
    session_destroy();
    ir('iniciar-sesion.php');
}

if ($idEditar > 0) {
    $producto = fila(
        'SELECT * FROM productos WHERE id = ? AND emprendimiento_id = ?',
        array($idEditar, $idEmprendimiento)
    );

    if (!$producto) {
        $error = 'Ese producto no existe o no pertenece a tu emprendimiento.';
    } else {
        $titulo = $producto['titulo'];
        $idCategoria = (int) $producto['categoria_id'];
        $descripcion = $producto['descripcion'];
        $precio = $producto['precio'];
        $disponible = (int) $producto['disponible'];
        $imagenActual = $producto['imagen'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $idCategoria = (int) $_POST['categoria'];
    $descripcion = trim($_POST['descripcion']);
    $precio = (float) str_replace(',', '', $_POST['precio']);
    $disponible = isset($_POST['disponible']) ? 1 : 0;
    $quitarImagen = isset($_POST['quitar_imagen']);

    if ($titulo === '' || $descripcion === '' || $idCategoria <= 0) {
        $error = 'Completa el título, la descripción y selecciona una categoría.';
    } elseif ($precio < 0) {
        $error = 'El precio no puede ser negativo.';
    } else {
        $nombreImagen = $idEditar > 0 ? $imagenActual : null;

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
            $permitidos = array(
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            );
            $tipo = mime_content_type($_FILES['imagen']['tmp_name']);

            if ($_FILES['imagen']['size'] > 2097152) {
                $error = 'La imagen supera el límite de 2 MB.';
            } elseif (!isset($permitidos[$tipo])) {
                $error = 'Solo se permiten imágenes JPG, PNG o WEBP.';
            } else {
                $extencion = $permitidos[$tipo];
                $nombreImagen = uniqid('producto_') . '.' . $extencion;
                move_uploaded_file(
                    $_FILES['imagen']['tmp_name'],
                    __DIR__ . '/img/productos/' . $nombreImagen
                );
            }
        } elseif ($quitarImagen) {
            if ($imagenActual !== null && $imagenActual !== '') {
                @unlink(__DIR__ . '/img/productos/' . $imagenActual);
            }
            $nombreImagen = null;
        }

        if ($error === '') {
            if ($idEditar > 0) {
                consultar(
                    'UPDATE productos
                     SET categoria_id = ?, titulo = ?, descripcion = ?, precio = ?, imagen = ?, disponible = ?
                     WHERE id = ? AND emprendimiento_id = ?',
                    array($idCategoria, $titulo, $descripcion, $precio, $nombreImagen, $disponible, $idEditar, $idEmprendimiento)
                );

                $aviso = 'El producto se actualizó correctamente.';
            } else {
                consultar(
                    'INSERT INTO productos (emprendimiento_id, categoria_id, titulo, descripcion, precio, imagen, disponible)
                     VALUES (?, ?, ?, ?, ?, ?, ?)',
                    array($idEmprendimiento, $idCategoria, $titulo, $descripcion, $precio, $nombreImagen, $disponible)
                );

                ir('mi-panel.php?publicado=1');
            }
        }
    }
}

$listaCategorias = categorias();

$tituloPagina = $idEditar > 0 ? 'Editar producto' : 'Publicar producto';
$paginaActual = 'publicar';
$ocultarBuscador = true;
include 'includes/encabezado.php';
?>

<main>
    <div class="contenedor">

        <div class="tarjeta-formulario">
            <h2><?php echo $idEditar > 0 ? 'Editar producto' : 'Publicar un nuevo producto'; ?></h2>
            <p class="intro">
                Emprendimiento: <strong><?php echo e($emprendimiento['nombre']); ?></strong>.
                Completa la información para que otros estudiantes te encuentren en el buscador.
            </p>

            <?php if ($aviso !== ''): ?>
                <div class="aviso aviso-exito"><?php echo e($aviso); ?></div>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="aviso aviso-error"><?php echo e($error); ?></div>
            <?php endif; ?>

            <form method="post" action="publicar.php<?php echo $idEditar > 0 ? '?editar=' . $idEditar : ''; ?>" enctype="multipart/form-data">
                <div class="campo">
                    <label for="titulo">Título del producto o servicio *</label>
                    <input type="text" id="titulo" name="titulo" maxlength="120" value="<?php echo e($titulo); ?>" required>
                </div>

                <div class="fila">
                    <div class="campo">
                        <label for="categoria">Categoría *</label>
                        <select id="categoria" name="categoria" required>
                            <option value="0">Selecciona una categoría</option>
                            <?php foreach ($listaCategorias as $categoria): ?>
                                <option value="<?php echo (int) $categoria['id']; ?>" <?php echo $idCategoria === (int) $categoria['id'] ? 'selected' : ''; ?>>
                                    <?php echo e($categoria['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="campo">
                        <label for="precio">Precio (COP) *</label>
                        <input type="number" id="precio" name="precio" min="0" step="500" value="<?php echo e($precio); ?>" required>
                    </div>
                </div>

                <div class="campo">
                    <label for="descripcion">Descripción *</label>
                    <textarea id="descripcion" name="descripcion" required placeholder="Materiales, presentación, condiciones de entrega, horarios..."><?php echo e($descripcion); ?></textarea>
                </div>

                <div class="campo">
                    <label for="imagen">Fotografía (opcional, máximo 2 MB)</label>
                    <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp">
                    <p class="ayuda">Formatos admitidos: JPG, PNG o WEBP.</p>
                </div>

                <?php if ($idEditar > 0 && $imagenActual !== null && $imagenActual !== ''): ?>
                    <div class="campo">
                        <img src="<?php echo e(rutasImagen($imagenActual)); ?>" alt="Imagen actual" style="width: 180px; border-radius: 4px;">
                        <label style="margin-top: 8px;">
                            <input type="checkbox" name="quitar_imagen" value="1"> Quitar la imagen actual
                        </label>
                    </div>
                <?php endif; ?>

                <div class="campo">
                    <label style="font-weight: normal;">
                        <input type="checkbox" name="disponible" value="1" <?php echo $disponible === 1 ? 'checked' : ''; ?>>
                        Producto disponible para la comunidad
                    </label>
                </div>

                <div class="acciones-formulario">
                    <button type="submit" class="boton">
                        <?php echo $idEditar > 0 ? 'Guardar cambios' : 'Publicar producto'; ?>
                    </button>
                    <a href="mi-panel.php" class="enlace-limpiar">Volver a mi panel</a>
                </div>
            </form>
        </div>

    </div>
</main>

<?php include 'includes/pie.php'; ?>
