<?php
require_once 'config/conexion.php';

requiereEmprendedor();

$idProducto = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$idUsuario = (int) $_SESSION['usuario_id'];

if ($idProducto <= 0) {
    ir('mi-panel.php');
}

$producto = fila(
    'SELECT p.id, p.imagen FROM productos p
     INNER JOIN emprendimientos e ON e.id = p.emprendimiento_id
     WHERE p.id = ? AND e.usuario_id = ?',
    array($idProducto, $idUsuario)
);

if ($producto) {
    consultar(
        'DELETE p FROM productos p
         INNER JOIN emprendimientos e ON e.id = p.emprendimiento_id
         WHERE p.id = ? AND e.usuario_id = ?',
        array($idProducto, $idUsuario)
    );

    if ($producto['imagen'] !== null && $producto['imagen'] !== '') {
        @unlink(__DIR__ . '/img/productos/' . $producto['imagen']);
    }

    ir('mi-panel.php?eliminado=1');
}

ir('mi-panel.php');
