-- =====================================================
-- Base de datos: tienda_mvc  (punto de partida Semana 11)
-- Contiene: usuarios, categorias y productos
-- Ejecutar en phpMyAdmin (pestaña SQL)
-- =====================================================
DROP DATABASE IF EXISTS tienda_mvc;
CREATE DATABASE tienda_mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tienda_mvc;

CREATE TABLE usuarios (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nombre     VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,              -- hash de password_hash()
    rol        ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
    creado_en  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categorias (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    nombre  VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE productos (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id  INT NOT NULL,
    nombre        VARCHAR(120) NOT NULL,
    descripcion   TEXT NULL,
    precio        DECIMAL(10,2) NOT NULL,
    stock         INT NOT NULL DEFAULT 0,
    activo        TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT chk_precio CHECK (precio >= 0),
    CONSTRAINT chk_stock  CHECK (stock >= 0),
    CONSTRAINT fk_prod_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id)
) ENGINE=InnoDB;

-- Contraseñas: Admin123 y Cliente123
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Administrador', 'admin@tienda.com',   '$2y$10$cEFcgBjZqMHmG.8zWJpBROQD.yNj6sRPSPO0NtuQhnL6lo8EW9uBi', 'admin'),
('Ana Torres',    'cliente@tienda.com', '$2y$10$bwpD3dq.TiTXeYi17JnNHO1.9tGhkN1cH5QQxn8SoGbrmiUGHOug6', 'cliente');

INSERT INTO categorias (nombre) VALUES ('Laptops'), ('Periféricos'), ('Almacenamiento'), ('Accesorios');

INSERT INTO productos (categoria_id, nombre, descripcion, precio, stock) VALUES
(1, 'Laptop Lenovo IdeaPad 15',   'Ryzen 5, 8 GB RAM, SSD 512 GB',          2399.00, 8),
(1, 'Laptop HP 14 pulgadas',      'Core i3, 8 GB RAM, SSD 256 GB',          1899.00, 5),
(1, 'Laptop ASUS Vivobook',       'Core i5, 16 GB RAM, SSD 512 GB',         2999.00, 3),
(2, 'Mouse inalámbrico Logitech', 'Receptor USB, 1 año de garantía',          59.90, 40),
(2, 'Teclado mecánico Redragon',  'Switch rojo, retroiluminado',             169.00, 12),
(2, 'Monitor 24 pulgadas Full HD','Panel IPS, HDMI y VGA',                   549.00, 2),
(3, 'SSD Kingston 480 GB',        'SATA III, lectura 500 MB/s',              159.00, 25),
(3, 'Disco duro externo 1 TB',    'USB 3.0, color negro',                    219.00, 15),
(3, 'Memoria USB 64 GB',          'USB 3.2, carcasa metálica',                39.00, 60),
(4, 'Mochila para laptop 15.6"',  'Impermeable, con puerto USB',              89.00, 20),
(4, 'Hub USB-C 6 en 1',           'HDMI, USB 3.0, lector SD',                119.00, 10),
(4, 'Audífonos con micrófono',    'Cable de 1.2 m, jack 3.5 mm',              49.00, 30);
