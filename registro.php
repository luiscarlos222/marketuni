<?php
require_once 'config/conexion.php';

if (estaConectado()) {
    ir(inicioPorRol());
}

$vende = isset($_GET['tipo']) && $_GET['tipo'] === 'emprendedor';

$error = '';
$nombre = '';
$correo = '';
$programa = '';
$telefono = '';
$emprendimiento = '';
$descripcionEmprendimiento = '';
$idCategoria = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = postTexto('nombre');
    $correo = strtolower(postTexto('correo'));
    $telefono = postTexto('telefono');
    $programa = postTexto('programa');
    $clave = isset($_POST['clave']) ? $_POST['clave'] : '';
    $clave2 = isset($_POST['clave2']) ? $_POST['clave2'] : '';
    $emprendimiento = postTexto('emprendimiento');
    $descripcionEmprendimiento = postTexto('descripcion');
    $idCategoria = (int) postTexto('categoria');

    if ($nombre === '' || $correo === '' || $clave === '' || ($vende && ($programa === '' || $emprendimiento === ''))) {
        $error = 'Todos los campos marcados con * son obligatorios.';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = 'El correo electrónico no tiene un formato válido.';
    } elseif ($vende && !correoInstitucional($correo)) {
        $error = 'Solo se permiten correos institucionales (' . DOMINIO_INSTITUCIONAL . ') para registrarte como emprendedor.';
    } elseif (strlen($clave) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } elseif ($clave !== $clave2) {
        $error = 'Las contraseñas no coinciden.';
    } elseif (valor('SELECT id FROM usuarios WHERE correo = ?', array($correo))) {
        $error = 'Ya existe una cuenta registrada con ese correo.';
    } else {
        $rol = $vende ? 'emprendedor' : 'usuario';
        $idUsuario = 0;
        $idEmprendimiento = 0;

        try {
            $conexion->beginTransaction();

            consultar(
                'INSERT INTO usuarios (nombre, correo, clave, rol, programa, telefono)
                 VALUES (?, ?, ?, ?, ?, ?)',
                array($nombre, $correo, password_hash($clave, PASSWORD_DEFAULT), $rol, $vende ? $programa : null, $telefono)
            );
            $idUsuario = (int) $conexion->lastInsertId();

            if ($vende) {
                consultar(
                    'INSERT INTO emprendimientos (usuario_id, categoria_id, nombre, descripcion)
                     VALUES (?, ?, ?, ?)',
                    array($idUsuario, $idCategoria > 0 ? $idCategoria : null, $emprendimiento, $descripcionEmprendimiento)
                );
                $idEmprendimiento = (int) $conexion->lastInsertId();
            }

            $conexion->commit();
        } catch (PDOException $falla) {
            $conexion->rollBack();
            $idUsuario = 0;
            $error = 'No se pudo crear la cuenta. Inténtalo de nuevo en unos minutos.';
        }

        if ($idUsuario > 0) {
            abrirSesion($idUsuario, $nombre, $correo, $rol, $idEmprendimiento);

            if ($vende) {
                ir('mi-panel.php?bienvenida=1');
            }

            avisoFlash('Tu cuenta fue creada. Ya puedes agregar productos al carrito.');
            ir('productos.php');
        }
    }
}

$listaCategorias = $vende ? categorias() : array();

$tituloPagina = $vende ? 'Registro de emprendedor' : 'Crear cuenta';
$paginaActual = 'registro';
$ocultarBuscador = true;
include 'includes/encabezado.php';
?>

<main>
    <div class="contenedor">

        <div class="tarjeta-formulario">
            <nav class="pestanas" aria-label="Tipo de cuenta">
                <a href="registro.php" class="<?php echo $vende ? '' : 'activa'; ?>">Soy usuario</a>
                <a href="registro.php?tipo=emprendedor" class="<?php echo $vende ? 'activa' : ''; ?>">Soy Emprendedor</a>
            </nav>

            <?php if ($vende): ?>
                <h2>Registro de emprendedor</h2>
                <p class="intro">
                    Publica y administra tus productos. Para verificar que perteneces a la universidad,
                    debes registrarte con tu correo institucional <strong><?php echo e(DOMINIO_INSTITUCIONAL); ?></strong>.
                </p>
            <?php else: ?>
                <h2>Crear mi cuenta</h2>
                <p class="intro">Regístrate para agregar productos al carrito y comprar a los emprendedores de la universidad.</p>
            <?php endif; ?>

            <?php if ($error !== ''): ?>
                <div class="aviso aviso-error"><?php echo e($error); ?></div>
            <?php endif; ?>

            <form method="post" action="registro.php<?php echo $vende ? '?tipo=emprendedor' : ''; ?>">
                <h3 class="subtitulo-form">Datos personales</h3>

                <div class="fila">
                    <div class="campo">
                        <label for="nombre">Nombre completo *</label>
                        <input type="text" id="nombre" name="nombre" value="<?php echo e($nombre); ?>" required>
                    </div>
                    <div class="campo">
                        <label for="correo"><?php echo $vende ? 'Correo institucional *' : 'Correo electrónico *'; ?></label>
                        <input type="email" id="correo" name="correo" value="<?php echo e($correo); ?>"
                               placeholder="<?php echo $vende ? 'nombre' . e(DOMINIO_INSTITUCIONAL) : 'nombre@correo.com'; ?>" required>
                    </div>
                </div>

                <div class="fila">
                    <?php if ($vende): ?>
                        <div class="campo">
                            <label for="programa">Programa *</label>
                            <input type="text" id="programa" name="programa" value="<?php echo e($programa); ?>" required>
                        </div>
                    <?php endif; ?>
                    <div class="campo">
                        <label for="telefono">Teléfono / WhatsApp</label>
                        <input type="tel" id="telefono" name="telefono" value="<?php echo e($telefono); ?>">
                    </div>
                </div>

                <div class="fila">
                    <div class="campo">
                        <label for="clave">Contraseña *</label>
                        <input type="password" id="clave" name="clave" minlength="6" required>
                    </div>
                    <div class="campo">
                        <label for="clave2">Repetir contraseña *</label>
                        <input type="password" id="clave2" name="clave2" minlength="6" required>
                    </div>
                </div>

                <?php if ($vende): ?>
                    <h3 class="subtitulo-form">Datos de mi emprendimiento</h3>

                    <div class="fila">
                        <div class="campo">
                            <label for="emprendimiento">Nombre del emprendimiento *</label>
                            <input type="text" id="emprendimiento" name="emprendimiento" value="<?php echo e($emprendimiento); ?>" required>
                        </div>
                        <div class="campo">
                            <label for="categoria">Categoría principal</label>
                            <select id="categoria" name="categoria">
                                <option value="0">Selecciona una categoría</option>
                                <?php foreach ($listaCategorias as $categoria): ?>
                                    <option value="<?php echo (int) $categoria['id']; ?>" <?php echo $idCategoria === (int) $categoria['id'] ? 'selected' : ''; ?>>
                                        <?php echo e($categoria['nombre']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="descripcion">Descripción breve</label>
                        <textarea id="descripcion" name="descripcion" maxlength="255" placeholder="¿Qué vendes o qué servicio ofreces?"><?php echo e($descripcionEmprendimiento); ?></textarea>
                    </div>
                <?php endif; ?>

                <div class="acciones-formulario">
                    <button type="submit" class="boton"><?php echo $vende ? 'Crear cuenta de emprendedor' : 'Crear mi cuenta'; ?></button>
                    <a href="iniciar-sesion.php" class="enlace-limpiar">Ya tengo cuenta, quiero ingresar</a>
                </div>
            </form>
        </div>

    </div>
</main>

<?php include 'includes/pie.php'; ?>
