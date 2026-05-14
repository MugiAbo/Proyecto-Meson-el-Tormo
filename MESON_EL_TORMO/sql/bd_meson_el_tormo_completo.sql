CREATE DATABASE IF NOT EXISTS meson_el_tormo CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE meson_el_tormo;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS valoraciones_item;
DROP TABLE IF EXISTS reservas;
DROP TABLE IF EXISTS items_carta;
DROP TABLE IF EXISTS subcategorias_carta;
DROP TABLE IF EXISTS categorias_carta;
DROP TABLE IF EXISTS horarios_restaurante;
DROP TABLE IF EXISTS informacion_web;
DROP TABLE IF EXISTS usuarios;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellidos VARCHAR(80) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    rol ENUM('cliente', 'admin') NOT NULL DEFAULT 'cliente',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE informacion_web (
    id_info INT PRIMARY KEY,
    nombre_restaurante VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    telefono_mostrar VARCHAR(20) NOT NULL,
    instagram VARCHAR(100) NOT NULL,
    direccion VARCHAR(150) NOT NULL,
    ciudad VARCHAR(100) NOT NULL,
    titulo_portada VARCHAR(150) NOT NULL,
    texto_inicio VARCHAR(255) NOT NULL,
    texto_historia TEXT NOT NULL,
    aforo_maximo INT NOT NULL DEFAULT 20
);

CREATE TABLE horarios_restaurante (
    id_horario INT AUTO_INCREMENT PRIMARY KEY,
    dia_semana TINYINT NOT NULL UNIQUE,
    nombre_dia VARCHAR(20) NOT NULL,
    abierto TINYINT(1) NOT NULL DEFAULT 1,
    hora_inicio_manana TIME DEFAULT NULL,
    hora_fin_manana TIME DEFAULT NULL,
    hora_inicio_tarde TIME DEFAULT NULL,
    hora_fin_tarde TIME DEFAULT NULL
);

CREATE TABLE categorias_carta (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    slug VARCHAR(80) NOT NULL UNIQUE,
    orden_categoria INT NOT NULL DEFAULT 1,
    activa TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE subcategorias_carta (
    id_subcategoria INT AUTO_INCREMENT PRIMARY KEY,
    id_categoria INT NOT NULL,
    nombre VARCHAR(80) NOT NULL,
    orden_subcategoria INT NOT NULL DEFAULT 1,
    activa TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT fk_subcategorias_categoria FOREIGN KEY (id_categoria)
        REFERENCES categorias_carta(id_categoria)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE items_carta (
    id_item INT AUTO_INCREMENT PRIMARY KEY,
    id_subcategoria INT NOT NULL,
    nombre VARCHAR(120) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    precio DECIMAL(6,2) NOT NULL,
    imagen VARCHAR(255) NOT NULL,
    disponible TINYINT(1) NOT NULL DEFAULT 1,
    orden_item INT NOT NULL DEFAULT 1,
    CONSTRAINT fk_items_subcategoria FOREIGN KEY (id_subcategoria)
        REFERENCES subcategorias_carta(id_subcategoria)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE reservas (
    id_reserva INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    fecha_reserva DATE NOT NULL,
    hora_reserva TIME NOT NULL,
    num_personas TINYINT NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    observaciones VARCHAR(255),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reservas_usuarios FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE valoraciones_item (
    id_valoracion INT AUTO_INCREMENT PRIMARY KEY,
    id_item INT NOT NULL,
    id_usuario INT NOT NULL,
    puntuacion TINYINT NOT NULL,
    fecha_valoracion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unica_valoracion_usuario_item (id_item, id_usuario),
    CONSTRAINT fk_valoraciones_item FOREIGN KEY (id_item)
        REFERENCES items_carta(id_item)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_valoraciones_usuario FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario)
        ON DELETE CASCADE ON UPDATE CASCADE
);

INSERT INTO usuarios (nombre, apellidos, email, password, rol) VALUES
('Daniel', 'Mecinas', 'admin@mesontormo.com', 'admin1234', 'admin'),
('Cliente', 'Prueba', 'cliente@mesontormo.com', 'cliente1234', 'cliente');

INSERT INTO informacion_web (id_info, nombre_restaurante, telefono, telefono_mostrar, instagram, direccion, ciudad, titulo_portada, texto_inicio, texto_historia, aforo_maximo) VALUES
(1, 'Mesón El Tormo', '969225206', '969 225 206', '@mesoneltormo', 'Avda. Reyes Católicos, 20', '16003 Cuenca', '42 años haciendo historia', 'Carta, reservas y toda la información del restaurante en un mismo sitio.', 'Mesón El Tormo es un restaurante de cocina tradicional en Cuenca. Nuestra propuesta gira en torno a la brasa, el producto de siempre y una carta variada que combina raciones, menú, carnes, pescados, vinos y postres caseros.', 20);

INSERT INTO horarios_restaurante (dia_semana, nombre_dia, abierto, hora_inicio_manana, hora_fin_manana, hora_inicio_tarde, hora_fin_tarde) VALUES
(1, 'Lunes', 1, '13:00:00', '17:00:00', '20:00:00', '23:00:00'),
(2, 'Martes', 1, '13:00:00', '17:00:00', NULL, NULL),
(3, 'Miércoles', 0, NULL, NULL, NULL, NULL),
(4, 'Jueves', 1, '13:00:00', '17:00:00', '20:00:00', '23:00:00'),
(5, 'Viernes', 1, '13:00:00', '17:00:00', '20:00:00', '23:00:00'),
(6, 'Sábado', 1, '13:00:00', '17:00:00', '20:00:00', '23:00:00'),
(7, 'Domingo', 1, '13:00:00', '17:00:00', '20:00:00', '23:00:00');

INSERT INTO categorias_carta (id_categoria, nombre, slug, orden_categoria, activa) VALUES
(1, 'Carta de raciones', 'raciones', 1, 1),
(2, 'Bebidas y licores', 'bebidas', 2, 1),
(3, 'Carta comedor', 'carta-comedor', 3, 1),
(4, 'Vinos', 'vinos', 4, 1),
(5, 'Menú del día', 'menu-del-dia', 5, 1),
(6, 'Barra y bocadillos', 'barra-y-bocadillos', 6, 1);

INSERT INTO subcategorias_carta (id_subcategoria, id_categoria, nombre, orden_subcategoria, activa) VALUES
(1, 1, 'Raciones tradicionales', 1, 1),
(2, 1, 'Revueltos y plancha', 2, 1),
(3, 2, 'Bebidas', 1, 1),
(4, 2, 'Licores y cafés', 2, 1),
(5, 3, 'Entrantes y ensaladas', 1, 1),
(6, 3, 'Verduras y cuchara', 2, 1),
(7, 3, 'Pescados', 3, 1),
(8, 3, 'Carnes', 4, 1),
(9, 3, 'Postres caseros', 5, 1),
(10, 4, 'Tintos y crianzas', 1, 1),
(11, 4, 'Blancos y verdejos', 2, 1),
(12, 5, 'Primeros platos', 1, 1),
(13, 5, 'Segundos platos', 2, 1),
(14, 5, 'Postres del menú', 3, 1),
(15, 6, 'Bocadillos y montados', 1, 1),
(16, 6, 'Suplementos', 2, 1);

INSERT INTO items_carta (id_subcategoria, nombre, descripcion, precio, imagen, disponible, orden_item) VALUES
(1, 'Ajo arriero', 'Ración tradicional de la casa.', 12.90, 'Imagenes/slide1-300x200.jpg', 1, 1),
(1, 'Alas (6 unidades)', 'Alitas de pollo para compartir.', 12.95, 'Imagenes/slide1-300x200.jpg', 1, 2),
(1, 'Anillas a la romana', 'Ración clásica de calamar.', 12.95, 'Imagenes/slide1-300x200.jpg', 1, 3),
(1, 'Callos', 'Ración de callos caseros.', 9.90, 'Imagenes/slide1-300x200.jpg', 1, 4),
(1, 'Morteruelo', 'Uno de los platos más conocidos de la casa.', 12.90, 'Imagenes/slide1-300x200.jpg', 1, 5),
(1, 'Patatas bravas', 'Patatas bravas para compartir.', 7.90, 'Imagenes/slide1-300x200.jpg', 1, 6),
(1, 'Tortilla de patatas', 'Tortilla tradicional hecha al momento.', 11.95, 'Imagenes/slide1-300x200.jpg', 1, 7),
(2, 'Oreja a la plancha', 'Ración crujiente y muy demandada.', 12.90, 'Platos/Carne/oreja-a-la-plancha-crujiente.jpg', 1, 1),
(2, 'Sepia a la plancha', 'Sepia fresca a la plancha.', 15.50, 'Platos/Pescados/5351820402_d8fd3f3dd4.jpg', 1, 2),
(2, 'Setas a la plancha', 'Setas salteadas al punto.', 9.50, 'Imagenes/slide1-300x200.jpg', 1, 3),
(2, 'Revuelto de ajetes, champiñón y gambas', 'Revuelto clásico de la carta.', 9.90, 'Imagenes/slide1-300x200.jpg', 1, 4),
(2, 'Revuelto de setas y gambas', 'Revuelto de setas con gambas.', 9.90, 'Imagenes/slide1-300x200.jpg', 1, 5),
(3, 'Agua Solán (1/2 litro)', 'Agua mineral.', 1.95, 'Imagenes/slide1-300x200.jpg', 1, 1),
(3, 'Refrescos', 'Refrescos variados.', 2.50, 'Imagenes/slide1-300x200.jpg', 1, 2),
(3, 'Caña de cerveza', 'Cerveza de grifo.', 1.80, 'Imagenes/slide1-300x200.jpg', 1, 3),
(3, 'Copa de cerveza', 'Copa de cerveza.', 2.50, 'Imagenes/slide1-300x200.jpg', 1, 4),
(3, 'Jarra de vino de la casa (1/2 litro)', 'Vino de la casa.', 4.50, 'Imagenes/slide1-300x200.jpg', 1, 5),
(3, 'Tinto de verano', 'Tinto de verano servido frío.', 2.90, 'Imagenes/slide1-300x200.jpg', 1, 6),
(4, 'Resolí', 'Licor típico de Cuenca.', 2.50, 'Imagenes/slide1-300x200.jpg', 1, 1),
(4, 'Baileys', 'Licor crema.', 6.50, 'Imagenes/slide1-300x200.jpg', 1, 2),
(4, 'Café con leche', 'Café con leche.', 1.90, 'Imagenes/slide1-300x200.jpg', 1, 3),
(4, 'Bombón', 'Café bombón.', 1.90, 'Imagenes/slide1-300x200.jpg', 1, 4),
(5, 'Ensalada mixta', 'Ensalada fresca para compartir.', 12.90, 'Imagenes/slide1-300x200.jpg', 1, 1),
(5, 'Chipirones a la plancha', 'Chipirones a la plancha.', 12.90, 'Platos/Pescados/5351820402_d8fd3f3dd4.jpg', 1, 2),
(5, 'Jamón serrano', 'Ración de jamón serrano.', 14.00, 'Imagenes/slide1-300x200.jpg', 1, 3),
(5, 'Piquillos rellenos', 'Piquillos rellenos de merluza y gambas.', 12.90, 'Imagenes/slide1-300x200.jpg', 1, 4),
(6, 'Sopa castellana', 'Sopa castellana casera.', 5.75, 'Imagenes/slide1-300x200.jpg', 1, 1),
(6, 'Fabada casera', 'Fabada tradicional.', 6.50, 'Imagenes/slide1-300x200.jpg', 1, 2),
(6, 'Migas con chorizo y huevo', 'Plato de cuchara y tradición.', 6.00, 'Imagenes/slide1-300x200.jpg', 1, 3),
(7, 'Merluza a la romana', 'Merluza rebozada.', 14.50, 'Platos/Pescados/5351820402_d8fd3f3dd4.jpg', 1, 1),
(7, 'Merluza a la plancha', 'Merluza a la plancha.', 14.50, 'Platos/Pescados/5351820402_d8fd3f3dd4.jpg', 1, 2),
(7, 'Salmón a la plancha', 'Salmón a la plancha.', 15.90, 'Platos/Pescados/5351820402_d8fd3f3dd4.jpg', 1, 3),
(8, 'Carrilladas de cerdo al vino tinto', 'Carrilladas de la casa.', 14.90, 'Platos/Carne/oreja-a-la-plancha-crujiente.jpg', 1, 1),
(8, 'Churrasco de ternera', 'Churrasco a la plancha.', 16.90, 'Platos/Carne/oreja-a-la-plancha-crujiente.jpg', 1, 2),
(8, 'Entrecot de ternera', 'Entrecot a la plancha.', 24.00, 'Platos/Carne/oreja-a-la-plancha-crujiente.jpg', 1, 3),
(8, 'Lomo Tormo (2 unidades)', 'Especialidad de la casa.', 11.90, 'Platos/Carne/oreja-a-la-plancha-crujiente.jpg', 1, 4),
(9, 'Arroz con leche', 'Postre casero tradicional.', 5.25, 'Platos/Postres/tiramisu-postre-italiano.jpg', 1, 1),
(9, 'Flan casero', 'Flan de huevo casero.', 4.25, 'Platos/Postres/tiramisu-postre-italiano.jpg', 1, 2),
(9, 'Tarta de queso', 'Tarta de queso casera.', 5.50, 'Platos/Postres/tiramisu-postre-italiano.jpg', 1, 3),
(9, 'Tiramisú', 'Tiramisú casero.', 5.50, 'Platos/Postres/tiramisu-postre-italiano.jpg', 1, 4),
(10, 'Canforrales tempranillo', 'Vino manchego.', 12.90, 'Imagenes/slide1-300x200.jpg', 1, 1),
(10, 'Cune crianza', 'Rioja crianza.', 16.90, 'Imagenes/slide1-300x200.jpg', 1, 2),
(10, 'El Coto crianza', 'Rioja crianza.', 14.90, 'Imagenes/slide1-300x200.jpg', 1, 3),
(10, 'Prado Rey roble', 'Ribera del Duero.', 16.90, 'Imagenes/slide1-300x200.jpg', 1, 4),
(11, 'Canforrales airén', 'Vino blanco manchego.', 12.50, 'Imagenes/slide1-300x200.jpg', 1, 1),
(11, 'Cune verdejo', 'Verdejo de rueda.', 14.50, 'Imagenes/slide1-300x200.jpg', 1, 2),
(11, 'Saga verdejo', 'Verdejo fresco.', 13.50, 'Imagenes/slide1-300x200.jpg', 1, 3),
(12, 'Ensaladilla rusa', 'Primer plato del menú.', 13.90, 'Imagenes/slide1-300x200.jpg', 1, 1),
(12, 'Macarrones con tomate y chorizo', 'Primer plato del menú.', 13.90, 'Imagenes/slide1-300x200.jpg', 1, 2),
(12, 'Sopa de cocido', 'Primer plato del menú.', 13.90, 'Imagenes/slide1-300x200.jpg', 1, 3),
(13, 'Lomo fresco a la plancha', 'Segundo plato del menú.', 13.90, 'Platos/Carne/oreja-a-la-plancha-crujiente.jpg', 1, 1),
(13, 'Pechuga de pollo a la plancha', 'Segundo plato del menú.', 13.90, 'Platos/Carne/oreja-a-la-plancha-crujiente.jpg', 1, 2),
(13, 'Merluza a la romana', 'Segundo plato del menú.', 13.90, 'Platos/Pescados/5351820402_d8fd3f3dd4.jpg', 1, 3),
(14, 'Fruta de temporada', 'Postre del menú.', 13.90, 'Platos/Postres/tiramisu-postre-italiano.jpg', 1, 1),
(14, 'Helado', 'Postre del menú.', 13.90, 'Platos/Postres/tiramisu-postre-italiano.jpg', 1, 2),
(15, 'Bocadillo de bacon', 'Bocadillo para barra.', 4.90, 'Imagenes/slide1-300x200.jpg', 1, 1),
(15, 'Bocadillo de lomo Tormo', 'Bocadillo de especialidad de la casa.', 11.90, 'Imagenes/slide1-300x200.jpg', 1, 2),
(15, 'Montado de atún', 'Montado individual.', 2.90, 'Imagenes/slide1-300x200.jpg', 1, 3),
(15, 'Montado de jamón y queso', 'Montado individual.', 3.95, 'Imagenes/slide1-300x200.jpg', 1, 4),
(16, 'Tomate natural', 'Suplemento para bocadillos.', 1.00, 'Imagenes/slide1-300x200.jpg', 1, 1),
(16, 'Queso manchego', 'Suplemento extra.', 3.00, 'Imagenes/slide1-300x200.jpg', 1, 2),
(16, 'Huevo', 'Suplemento extra.', 1.50, 'Imagenes/slide1-300x200.jpg', 1, 3);

INSERT INTO valoraciones_item (id_item, id_usuario, puntuacion) VALUES
(1, 2, 4),
(8, 2, 5),
(31, 2, 4),
(36, 2, 5);
