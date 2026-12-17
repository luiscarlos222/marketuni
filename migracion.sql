-- Actualiza una base de datos marketuni EXISTENTE sin borrar datos.
-- Ejecutar una sola vez (phpMyAdmin > base marketuni > pestaña SQL).
USE marketuni;

ALTER TABLE usuarios
    ADD COLUMN rol ENUM('usuario', 'emprendedor') NOT NULL DEFAULT 'usuario' AFTER clave,
    MODIFY programa VARCHAR(120) DEFAULT NULL;

-- Quien ya tenia un emprendimiento pasa a ser emprendedor.
UPDATE usuarios u
INNER JOIN emprendimientos e ON e.usuario_id = u.id
SET u.rol = 'emprendedor';

CREATE TABLE IF NOT EXISTS carrito (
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
