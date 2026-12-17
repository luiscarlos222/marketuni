<?php
require_once 'config/conexion.php';

session_regenerate_id(true);
$_SESSION = array();

if (ini_get('session.use_cookies')) {
    $parametros = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $parametros['path'],
        $parametros['domain'],
        $parametros['secure'],
        $parametros['httponly']
    );
}

session_destroy();

ir('iniciar-sesion.php?salida=1');
