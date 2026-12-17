<?php
$tituloPagina = isset($tituloPagina) ? $tituloPagina : 'MarketUni';
$paginaActual = isset($paginaActual) ? $paginaActual : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($tituloPagina); ?> | MarketUni</title>
    <meta name="description" content="MarketUni: el mercado digital de los emprendimientos de la comunidad universitaria.">
    <link rel="icon" href="img/icono.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<header class="cabecera">
    <div class="contenedor cabecera-interior">
        <div class="cabecera-marcas">
            <span class="tarjeta-logo" title="Corporacion Universitaria Antonio Jose de Sucre">
                <img src="img/logo-corposucre.png" alt="Logo de la Corporacion Universitaria Antonio Jose de Sucre" class="logo-institucional">
            </span>

            <span class="separador-marcas" aria-hidden="true"></span>

            <a class="marca" href="index.php">
                <img src="img/logo-marketuni.svg" alt="Logo de MarketUni" width="42" height="42">
                <span>
                    <strong>Market<em>Uni</em></strong>
                    <small>Corporacion Universitaria Antonio Jose de Sucre</small>
                </span>
            </a>
        </div>

        <button class="boton-menu" id="botonMenu" type="button" aria-label="Abrir menu" aria-expanded="false">&#9776;</button>

        <nav class="menu" id="menu">
            <a href="index.php" class="<?php echo $paginaActual === 'inicio' ? 'activo' : ''; ?>">Inicio</a>
            <a href="productos.php" class="<?php echo $paginaActual === 'productos' ? 'activo' : ''; ?>">Explorar</a>
            <?php if (esEmprendedor()): ?>
                <a href="publicar.php" class="<?php echo $paginaActual === 'publicar' ? 'activo' : ''; ?>">Publicar</a>
                <a href="mi-panel.php" class="<?php echo $paginaActual === 'panel' ? 'activo' : ''; ?>">Mi panel</a>
            <?php elseif (esComprador()): ?>
                <?php $enCarrito = cantidadCarrito(); ?>
                <a href="carrito.php" class="enlace-carrito <?php echo $paginaActual === 'carrito' ? 'activo' : ''; ?>">
                    Carrito
                    <?php if ($enCarrito > 0): ?><span class="insignia"><?php echo $enCarrito; ?></span><?php endif; ?>
                </a>
            <?php endif; ?>
            <?php if (estaConectado()): ?>
                <span class="usuario-menu">Hola, <?php echo e(nombreUsuario()); ?></span>
                <a href="cerrar-sesion.php" class="boton boton-claro">Salir</a>
            <?php else: ?>
                <a href="iniciar-sesion.php" class="<?php echo $paginaActual === 'ingresar' ? 'activo' : ''; ?>">Ingresar</a>
                <a href="registro.php" class="boton">Crear cuenta</a>
                <a href="registro.php?tipo=emprendedor" class="boton boton-emprendedor">Soy Emprendedor</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<?php if (empty($ocultarBuscador)): ?>
    <div class="barra-buscador">
        <div class="contenedor">
            <?php include __DIR__ . '/buscador.php'; ?>
        </div>
    </div>
<?php endif; ?>

<?php $avisoFlash = tomarAviso(); ?>
<?php if ($avisoFlash !== null): ?>
    <div class="contenedor aviso-global">
        <div class="aviso aviso-<?php echo e($avisoFlash[0]); ?>" role="status"><?php echo e($avisoFlash[1]); ?></div>
    </div>
<?php endif; ?>
