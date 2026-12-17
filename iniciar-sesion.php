<?php
require_once 'config/conexion.php';

if (estaConectado()) {
    ir(inicioPorRol());
}

$error = '';
$correo = '';
$salio = isset($_GET['salida']);
$volver = isset($_GET['volver']) ? $_GET['volver'] : postTexto('volver');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = strtolower(postTexto('correo'));
    $clave = isset($_POST['clave']) ? $_POST['clave'] : '';

    if ($correo === '' || $clave === '') {
        $error = 'Escribe tu correo y tu contraseña.';
    } else {
        $usuario = fila(
            'SELECT u.id, u.nombre, u.correo, u.clave, u.rol, e.id AS emprendimiento_id
             FROM usuarios u
             LEFT JOIN emprendimientos e ON e.usuario_id = u.id
             WHERE u.correo = ?',
            array($correo)
        );

        if (!$usuario || !password_verify($clave, $usuario['clave'])) {
            $error = 'Los datos de acceso no son correctos.';
        } else {
            abrirSesion(
                $usuario['id'],
                $usuario['nombre'],
                $usuario['correo'],
                $usuario['rol'],
                $usuario['emprendimiento_id'] !== null ? $usuario['emprendimiento_id'] : 0
            );

            ir(destinoSeguro($volver, inicioPorRol()));
        }
    }
}

$tituloPagina = 'Iniciar sesión';
$paginaActual = 'ingresar';
$ocultarBuscador = true;
include 'includes/encabezado.php';
?>

<main>
    <div class="contenedor">

        <div class="tarjeta-formulario tarjeta-estrecha">
            <h2>Iniciar sesión</h2>
            <p class="intro">Ingresa con el correo y la contraseña con los que te registraste.</p>

            <?php if ($error !== ''): ?>
                <div class="aviso aviso-error"><?php echo e($error); ?></div>
            <?php endif; ?>

            <?php if ($salio): ?>
                <div class="aviso aviso-info">Cerraste sesión correctamente.</div>
            <?php endif; ?>

            <form method="post" action="iniciar-sesion.php">
                <input type="hidden" name="volver" value="<?php echo e($volver); ?>">

                <div class="campo">
                    <label for="correo">Correo electrónico</label>
                    <input type="email" id="correo" name="correo" value="<?php echo e($correo); ?>" required>
                </div>

                <div class="campo">
                    <label for="clave">Contraseña</label>
                    <input type="password" id="clave" name="clave" required>
                </div>

                <div class="acciones-formulario">
                    <button type="submit" class="boton">Ingresar</button>
                    <a href="registro.php" class="enlace-limpiar">Crear una cuenta</a>
                    <a href="registro.php?tipo=emprendedor" class="enlace-limpiar">Soy Emprendedor</a>
                </div>
            </form>

            <div class="aviso aviso-info aviso-prueba">
                <strong>Cuentas de prueba</strong> (contraseña: 123456)<br>
                Emprendedor: juan@marketuni.edu.co<br>
                Usuario: laura@marketuni.edu.co
            </div>
        </div>

    </div>
</main>

<?php include 'includes/pie.php'; ?>
