DROP DATABASE IF EXISTS marketuni;
CREATE DATABASE marketuni DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE marketuni;

CREATE TABLE categorias (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(60) NOT NULL UNIQUE,
    descripcion VARCHAR(200) DEFAULT NULL
) ENGINE = InnoDB;

CREATE TABLE usuarios (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nombre     VARCHAR(120) NOT NULL,
    correo     VARCHAR(120) NOT NULL UNIQUE,
    clave      VARCHAR(255) NOT NULL,
    rol        ENUM('usuario', 'emprendedor') NOT NULL DEFAULT 'usuario',
    programa   VARCHAR(120) DEFAULT NULL,
    telefono   VARCHAR(30) DEFAULT NULL,
    creado_en  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB;

CREATE TABLE emprendimientos (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id   INT NOT NULL,
    categoria_id INT DEFAULT NULL,
    nombre       VARCHAR(120) NOT NULL,
    descripcion  VARCHAR(255) DEFAULT NULL,
    creado_en    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_emprendimiento_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios (id) ON DELETE CASCADE,
    CONSTRAINT fk_emprendimiento_categoria FOREIGN KEY (categoria_id)
        REFERENCES categorias (id) ON DELETE SET NULL
) ENGINE = InnoDB;

CREATE TABLE productos (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    emprendimiento_id INT NOT NULL,
    categoria_id      INT NOT NULL,
    titulo            VARCHAR(120) NOT NULL,
    descripcion       TEXT NOT NULL,
    precio            DECIMAL(10, 2) NOT NULL DEFAULT 0,
    imagen            VARCHAR(200) DEFAULT NULL,
    disponible        TINYINT(1) NOT NULL DEFAULT 1,
    creado_en         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_producto_emprendimiento FOREIGN KEY (emprendimiento_id)
        REFERENCES emprendimientos (id) ON DELETE CASCADE,
    CONSTRAINT fk_producto_categoria FOREIGN KEY (categoria_id)
        REFERENCES categorias (id)
) ENGINE = InnoDB;

CREATE TABLE mensajes (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    usuario_id  INT DEFAULT NULL,
    nombre      VARCHAR(120) NOT NULL,
    correo      VARCHAR(120) NOT NULL,
    mensaje     TEXT NOT NULL,
    creado_en   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_mensaje_producto FOREIGN KEY (producto_id)
        REFERENCES productos (id) ON DELETE CASCADE,
    CONSTRAINT fk_mensaje_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios (id) ON DELETE SET NULL
) ENGINE = InnoDB;

CREATE TABLE carrito (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id  INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad    INT NOT NULL DEFAULT 1,
    creado_en   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_carrito_usuario_producto (usuario_id, producto_id),
    CONSTRAINT fk_carrito_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios (id) ON DELETE CASCADE,
    CONSTRAINT fk_carrito_producto FOREIGN KEY (producto_id)
        REFERENCES productos (id) ON DELETE CASCADE
) ENGINE = InnoDB;

INSERT INTO categorias (nombre, descripcion) VALUES
('Alimentos y bebidas', 'Snacks, comidas rapidas, bebidas y productos de panaderia preparados por estudiantes.'),
('Accesorios', 'Joyas, collares y objetos de uso personal elaborados a mano.'),
('Papeleria y utiles', 'Cuadernos, cartuchas, marcadores y material academico a precios de estudiante.'),
('Servicios tecnicos', 'Mantenimiento de computadores, ajustes y soporte para trabajos academicos.'),
('Manualidades y artesania', 'Tejidos, bisuteria, decoracion y manualidades hechas a mano.'),
('Ropa y uniformes', 'Prendas, uniformes y diseno de ropa hecho por estudiantes.'),
('Tecnologia', 'Accesorios y dispositivos electronicos, programacion y soporte digital.'),
('Otros', 'Productos y servicios que no encajan en las categorias anteriores.');

INSERT INTO usuarios (nombre, correo, clave, rol, programa, telefono) VALUES
('Juan David Herrera Echavez', 'juan@marketuni.edu.co', '$2y$10$Fl4YO5Fx1KHIE/N/LKOTt.7KV4lr9PvywIjjkZpGCGVNkpDBT/Jlq', 'emprendedor', 'Tecnologia en Desarrollo de Software', '3001112233'),
('Carlos Mendoza', 'carlos@marketuni.edu.co', '$2y$10$Fl4YO5Fx1KHIE/N/LKOTt.7KV4lr9PvywIjjkZpGCGVNkpDBT/Jlq', 'emprendedor', 'Tecnologia en Desarrollo de Software', '3012223344'),
('Daniela Ortiz', 'daniela@marketuni.edu.co', '$2y$10$Fl4YO5Fx1KHIE/N/LKOTt.7KV4lr9PvywIjjkZpGCGVNkpDBT/Jlq', 'emprendedor', 'Contaduria Publica', '3023334455'),
('Laura Perez', 'laura@marketuni.edu.co', '$2y$10$Fl4YO5Fx1KHIE/N/LKOTt.7KV4lr9PvywIjjkZpGCGVNkpDBT/Jlq', 'usuario', NULL, '3034445566');

INSERT INTO emprendimientos (usuario_id, categoria_id, nombre, descripcion) VALUES
(1, 1, 'Dulces de Juan', 'Postres y snacks caseros hechos con ingredientes frescos, entregados dentro del campus.'),
(2, 4, 'Tech Fix', 'Mantenimiento y soporte tecnico de computadores, impresoras y celulares.'),
(3, 5, 'Manos a la Obra', 'Manualidades, bisuteria y decoracion elaboradas a pedido.');

INSERT INTO productos (emprendimiento_id, categoria_id, titulo, descripcion, precio, imagen, disponible) VALUES
(1, 1, 'Brownie de chocolate', 'Brownie casero de chocolate 70% en presentación de 8 unidades. Entrega en la cafeteria del bloque B.', 12000.00, NULL, 1),
(1, 1, 'Empanadas de carne', 'Pedido de 6 empanadas cocidas al momento, con masa suave y relleno de carne desmejada.', 18000.00, NULL, 1),
(2, 4, 'Limpieza de computador', 'Limpieza interna, cambio de pasta termica y verificacion del funcionamiento del equipo.', 35000.00, NULL, 1),
(2, 7, 'Instalacion de software', 'Instalacion y configuracion de programas de ofimatica en su equipo.', 25000.00, NULL, 1),
(3, 5, 'Maniquies de decoracion', 'Maniquies hechos a mano con hilo, a pedido, en 5 colores disponibles.', 28000.00, NULL, 1),
(3, 2, 'Pulseras de macrame', 'Pulseras y tobilleras de macrame, con personalizacion de color a pedido.', 15000.00, NULL, 0);

INSERT INTO mensajes (producto_id, usuario_id, nombre, correo, mensaje) VALUES
(1, 3, 'Daniela Ortiz', 'daniela@marketuni.edu.co', 'Hola Juan, estan haciendo brownie para entrega el viernes? Necesito 4 unidades para un trabajo en grupo.');
