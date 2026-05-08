-- ============================================================
-- EliteFutbolStore — schema.sql
-- Base de datos: tienda_camisetas
-- ============================================================

CREATE DATABASE IF NOT EXISTS tienda_camisetas
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE tienda_camisetas;

-- ------------------------------------------------------------
-- Tabla: categorias
-- ------------------------------------------------------------
CREATE TABLE categorias (
  id     INT NOT NULL AUTO_INCREMENT,
  nombre VARCHAR(100) NOT NULL,
  slug   VARCHAR(100) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabla: usuarios
-- ------------------------------------------------------------
CREATE TABLE usuarios (
  id         INT          NOT NULL AUTO_INCREMENT,
  nombre     VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL,
  password   VARCHAR(255) NOT NULL,
  rol        ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabla: productos
-- ------------------------------------------------------------
CREATE TABLE productos (
  id           INT           NOT NULL AUTO_INCREMENT,
  nombre       VARCHAR(200)  NOT NULL,
  descripcion  TEXT,
  precio       DECIMAL(10,2) NOT NULL,
  stock        INT           NOT NULL DEFAULT 0,
  categoria_id INT           DEFAULT NULL,
  imagen       VARCHAR(255)  DEFAULT 'default.jpg',
  destacado    TINYINT(1)    NOT NULL DEFAULT 0,
  created_at   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_prod_cat FOREIGN KEY (categoria_id)
    REFERENCES categorias(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabla: producto_tallas
-- ------------------------------------------------------------
CREATE TABLE producto_tallas (
  id          INT                              NOT NULL AUTO_INCREMENT,
  producto_id INT                              NOT NULL,
  talla       ENUM('S','M','L','XL','XXL')     NOT NULL,
  stock       INT                              NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uq_prod_talla (producto_id, talla),
  CONSTRAINT fk_talla_prod FOREIGN KEY (producto_id)
    REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabla: pedidos
-- ------------------------------------------------------------
CREATE TABLE pedidos (
  id         INT           NOT NULL AUTO_INCREMENT,
  usuario_id INT           NOT NULL,
  total      DECIMAL(10,2) NOT NULL,
  estado     ENUM('pendiente','procesando','enviado','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
  direccion  TEXT          NOT NULL,
  created_at TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_ped_usr FOREIGN KEY (usuario_id)
    REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------------------------------------------
-- Tabla: pedido_items
-- ------------------------------------------------------------
CREATE TABLE pedido_items (
  id              INT           NOT NULL AUTO_INCREMENT,
  pedido_id       INT           NOT NULL,
  producto_id     INT           NOT NULL,
  cantidad        INT           NOT NULL,
  precio_unitario DECIMAL(10,2) NOT NULL,
  talla           VARCHAR(10)   DEFAULT NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_item_ped  FOREIGN KEY (pedido_id)
    REFERENCES pedidos(id)   ON DELETE CASCADE,
  CONSTRAINT fk_item_prod FOREIGN KEY (producto_id)
    REFERENCES productos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- DATOS DE EJEMPLO
-- ============================================================

INSERT INTO categorias (nombre, slug) VALUES
('La Liga',        'laliga'),
('Premier League', 'premier'),
('Champions',      'champions'),
('Serie A',        'seriea'),
('Selecciones',    'selecciones'),
('Bundesliga',     'bundesliga'),
('Ligue 1',        'ligue1');

-- Administrador (contraseña: admin123)
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Administrador', 'admin@tienda.com',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO productos (nombre, descripcion, precio, stock, categoria_id, imagen, destacado) VALUES
('Camiseta Real Madrid 2024/25',      'Camiseta oficial del Real Madrid.',                           89.99, 50, 1, 'img/productos/equipacionRealMadrid.jpg', 1),
('Camiseta Barcelona 2024/25',        'Camiseta oficial del FC Barcelona.',                          84.99, 45, 1, 'img/productos/camisetaBarsa.jpg',        1),
('Camiseta Atletico Madrid 2024/25',  'Camiseta oficial del Atletico.',                              84.99, 30, 1, 'img/productos/camisetaAtletico.jpg',     0),
('Camiseta Liverpool 2024/25',        'Camiseta oficial del Liverpool.',                             79.99, 35, 2, 'img/productos/camisetaLiverpool.jpg',    1),
('Camiseta Arsenal 2024/25',          'Camiseta oficial del Arsenal.',                               74.99, 25, 2, 'img/productos/camisetaArsenal.jpg',      0),
('Camiseta Manchester City 2024/25',  'Camiseta oficial del City.',                                  79.99, 30, 2, 'img/productos/camisetaCity.jpg',         1),
('Camiseta Bayern Munich 2024/25',    'Camiseta oficial del Bayern.',                                79.99, 28, 6, 'img/productos/camisetaBayern.jpg',       0),
('Camiseta Juventus 2024/25',         'Camiseta oficial de la Juventus.',                            74.99, 20, 4, 'img/productos/camisetaJuve.jpg',         0),
('Camiseta Inter Milan 2024/25',      'Camiseta oficial del Inter.',                                 74.99, 22, 4, 'img/productos/camisetaInter.jpg',        0),
('Camiseta PSG 2024/25',              'Camiseta oficial del PSG.',                                   84.99, 35, 7, 'img/productos/camisetaPSG.jpg',          0),
('Camiseta Francia 2024/25',          'Camiseta oficial de Francia.',                                89.99, 40, 5, 'img/productos/camisetaFrancia.jpg',      0),
('Camiseta España 2024',              'Camiseta de la Seleccion Espanola campeona de la Eurocopa.',  94.99, 58, 5, 'img/productos/camisetaEspana.jpg',       1),
('Camiseta Bodo/Glimt 2024/25',       'Camiseta oficial del FK Bodo/Glimt.',                         69.99, 20, 3, 'img/productos/camisetaBodoGlimt.jpg',    0),
('Camiseta Galatasaray 2024/25',      'Camiseta oficial del Galatasaray SK.',                        74.99, 25, 3, 'img/productos/camisetaGalatasaray.jpg',  0),
('Camiseta Qarabag 2024/25',          'Camiseta oficial del Qarabag FK.',                            64.99, 15, 3, 'img/productos/camisetaQarabag.jpg',      0);

INSERT INTO producto_tallas (producto_id, talla, stock) VALUES
(1,'S',8),(1,'M',12),(1,'L',15),(1,'XL',10),(1,'XXL',5),
(2,'S',7),(2,'M',11),(2,'L',14),(2,'XL',9), (2,'XXL',4),
(3,'S',5),(3,'M',8), (3,'L',10),(3,'XL',5), (3,'XXL',2),
(4,'S',6),(4,'M',10),(4,'L',11),(4,'XL',6), (4,'XXL',2),
(5,'S',4),(5,'M',7), (5,'L',8), (5,'XL',4), (5,'XXL',2),
(6,'S',5),(6,'M',8), (6,'L',10),(6,'XL',5), (6,'XXL',2),
(7,'S',5),(7,'M',8), (7,'L',8), (7,'XL',5), (7,'XXL',2),
(8,'S',3),(8,'M',6), (8,'L',6), (8,'XL',3), (8,'XXL',2),
(9,'S',4),(9,'M',6), (9,'L',7), (9,'XL',4), (9,'XXL',1),
(10,'S',6),(10,'M',9),(10,'L',11),(10,'XL',7),(10,'XXL',2),
(11,'S',7),(11,'M',10),(11,'L',12),(11,'XL',8),(11,'XXL',3),
(12,'S',10),(12,'M',14),(12,'L',17),(12,'XL',12),(12,'XXL',5),
(13,'S',3),(13,'M',6),(13,'L',6),(13,'XL',4),(13,'XXL',1),
(14,'S',4),(14,'M',8),(14,'L',8),(14,'XL',4),(14,'XXL',1),
(15,'S',2),(15,'M',5),(15,'L',5),(15,'XL',2),(15,'XXL',1);
