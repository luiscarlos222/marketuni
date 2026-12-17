<footer class="pie">
    <div class="contenedor pie-interior">
<div class="pie-bloque">
            <span class="tarjeta-logo">
                <img class="logo-institucional" src="img/logo-corposucre.png"
                     alt="Logo de la Corporacion Universitaria Antonio Jose de Sucre">
            </span>
            <p class="pie-descripcion">El mercado digital de nuestra comunidad universitaria.</p>
        </div>
        <div class="pie-bloque">
            <h4>Enlaces</h4>
            <a href="index.php">Inicio</a>
            <a href="productos.php">Explorar emprendimiento</a>
            <?php if (esEmprendedor()): ?>
                <a href="publicar.php">Publicar mi producto</a>
                <a href="mi-panel.php">Mi panel</a>
            <?php elseif (esComprador()): ?>
                <a href="carrito.php">Mi carrito</a>
            <?php else: ?>
                <a href="registro.php?tipo=emprendedor">Soy emprendedor</a>
                <a href="iniciar-sesion.php">Ingresar</a>
            <?php endif; ?>
        </div>
        <div class="pie-bloque">
            <h4>Investigadores</h4>
            <p>Luis Carlos Oviedo Benitez<br>Juan David Herrera Echavez<br>Jose Alejandro Munoz Sella<br>Vanesa Meza Valenzuela<br>Joiber Jose Perez Hernandez</p>
        </div>
        <div class="pie-bloque">
            <h4>Contacto</h4>
            <p>Sincelejo, Sucre - Colombia<br>Carrera 21 No. 25-59, Barrio La Maria</p>
        </div>
    </div>
    <div class="pie-legal">
        <div class="contenedor">
            &copy; <?php echo date('Y'); ?> MarketUni - Proyecto de aula. Todos los derechos reservados.
        </div>
    </div>
</footer>

<script src="js/menu.js"></script>
<script src="js/animaciones.js"></script>
</body>
</html>
