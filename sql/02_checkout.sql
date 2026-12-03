-- =====================================================
-- Semana 11 - Tablas del proceso de compra
-- Ejecutar sobre la base tienda_mvc (después de 01_tienda_base.sql)
-- =====================================================
USE tienda_mvc;

CREATE TABLE pedidos (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    fecha      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total      DECIMAL(10,2) NOT NULL,
    estado     ENUM('pendiente','pagado','enviado','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
    direccion  VARCHAR(200) NOT NULL,
    telefono   VARCHAR(20)  NOT NULL,
    metodo_pago ENUM('contraentrega','transferencia') NOT NULL DEFAULT 'contraentrega',
    CONSTRAINT fk_ped_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

CREATE TABLE detalle_pedido (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id       INT NOT NULL,
    producto_id     INT NOT NULL,
    cantidad        INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,   -- precio al momento de la compra
    subtotal        DECIMAL(10,2) NOT NULL,
    CONSTRAINT chk_cantidad CHECK (cantidad > 0),
    CONSTRAINT fk_det_pedido   FOREIGN KEY (pedido_id)   REFERENCES pedidos(id),
    CONSTRAINT fk_det_producto FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB;
