<?php

$host    = 'localhost';
$usuario = 'root';
$clave   = '';
$base    = 'marketuni';

try {
    $conexion = new PDO(
        'mysql:host=' . $host . ';dbname=' . $base . ';charset=utf8mb4',
        $usuario,
        $clave,
        array(
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false
        )
    );
} catch (PDOException $error) {
    die('No se pudo conectar con la base de datos. Revisa que MySQL este encendido y que config/conexion.php tenga los datos correctos.');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DOMINIO_INSTITUCIONAL', '@uajs.edu.co');
define('CANTIDAD_MAXIMA', 99);

function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function ir($pagina)
{
    header('Location: ' . $pagina);
    exit;
}

function estaConectado()
{
    return isset($_SESSION['usuario_id'], $_SESSION['usuario_rol']);
}

function rolActual()
{
    return estaConectado() ? $_SESSION['usuario_rol'] : '';
}

function esEmprendedor()
{
    return rolActual() === 'emprendedor';
}

function esComprador()
{
    return rolActual() === 'usuario';
}

function inicioPorRol()
{
    return esEmprendedor() ? 'mi-panel.php' : 'index.php';
}

function abrirSesion($id, $nombre, $correo, $rol, $idEmprendimiento = 0)
{
    session_regenerate_id(true);
    $_SESSION['usuario_id'] = (int) $id;
    $_SESSION['usuario_nombre'] = $nombre;
    $_SESSION['usuario_correo'] = $correo;
    $_SESSION['usuario_rol'] = $rol;
    $_SESSION['emprendimiento_id'] = (int) $idEmprendimiento;
}

function nombreUsuario()
{
    return isset($_SESSION['usuario_nombre']) ? $_SESSION['usuario_nombre'] : '';
}

function idEmprendimientoActual()
{
    return isset($_SESSION['emprendimiento_id']) ? (int) $_SESSION['emprendimiento_id'] : 0;
}

function requiereSesion()
{
    if (!estaConectado()) {
        $destino = 'iniciar-sesion.php';

        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $destino .= '?volver=' . urlencode($_SERVER['REQUEST_URI']);
        }

        ir($destino);
    }
}

function requiereEmprendedor()
{
    requiereSesion();

    if (!esEmprendedor()) {
        avisoFlash('Esta sección es exclusiva para emprendedores.', 'error');
        ir('index.php');
    }
}

function requiereComprador()
{
    requiereSesion();

    if (!esComprador()) {
        avisoFlash('El carrito es solo para cuentas de usuario. Las cuentas de emprendedor publican productos.', 'error');
        ir('mi-panel.php');
    }
}

function correoInstitucional($correo)
{
    $correo = strtolower(trim($correo));
    $dominio = DOMINIO_INSTITUCIONAL;

    return filter_var($correo, FILTER_VALIDATE_EMAIL) !== false
        && substr($correo, -strlen($dominio)) === $dominio;
}

function destinoSeguro($ruta, $porDefecto = 'index.php')
{
    $ruta = (string) $ruta;

    if ($ruta === '' || strpos($ruta, '\\') !== false || strpos($ruta, '//') === 0 || preg_match('/[\x00-\x1f]/', $ruta)) {
        return $porDefecto;
    }

    $camino = preg_split('/[?#]/', $ruta);

    if ($ruta[0] !== '/' && strpos($camino[0], ':') !== false) {
        return $porDefecto;
    }

    return $ruta;
}

function avisoFlash($texto, $tipo = 'exito')
{
    $_SESSION['aviso'] = array($tipo, $texto);
}

function tomarAviso()
{
    if (!isset($_SESSION['aviso'])) {
        return null;
    }

    $aviso = $_SESSION['aviso'];
    unset($_SESSION['aviso']);

    return $aviso;
}

function postTexto($campo, $porDefecto = '')
{
    return isset($_POST[$campo]) ? trim((string) $_POST[$campo]) : $porDefecto;
}

function precioFormato($valor)
{
    return '$ ' . number_format((float) $valor, 0, ',', '.');
}

function fechaCorta($fecha)
{
    return date('d/m/Y', strtotime($fecha));
}

function rutasImagen($imagen)
{
    if ($imagen !== null && $imagen !== '') {
        return 'img/productos/' . $imagen;
    }
    return 'img/sin-imagen.svg';
}

function consultar($sql, $parametros = array())
{
    global $conexion;

    $sentencia = $conexion->prepare($sql);
    $sentencia->execute($parametros);

    return $sentencia;
}

function filas($sql, $parametros = array())
{
    return consultar($sql, $parametros)->fetchAll();
}

function fila($sql, $parametros = array())
{
    return consultar($sql, $parametros)->fetch();
}

function valor($sql, $parametros = array(), $porDefecto = 0)
{
    $resultado = consultar($sql, $parametros)->fetchColumn();

    return $resultado === false ? $porDefecto : $resultado;
}

function categorias()
{
    return filas('SELECT * FROM categorias ORDER BY nombre');
}

function sqlProductos()
{
    return 'SELECT p.*, e.nombre AS emprendimiento, c.nombre AS categoria,
                   u.nombre AS vendedor, u.programa
            FROM productos p
            INNER JOIN emprendimientos e ON e.id = p.emprendimiento_id
            INNER JOIN categorias c ON c.id = p.categoria_id
            INNER JOIN usuarios u ON u.id = e.usuario_id';
}

function cantidadCarrito()
{
    if (!esComprador()) {
        return 0;
    }

    return (int) valor(
        'SELECT COALESCE(SUM(cantidad), 0) FROM carrito WHERE usuario_id = ?',
        array((int) $_SESSION['usuario_id'])
    );
}
