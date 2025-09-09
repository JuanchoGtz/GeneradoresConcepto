-- Creación de la base de datos
DROP DATABASE GeneradorObras;
CREATE DATABASE IF NOT EXISTS GeneradorObras;
USE GeneradorObras;

-- Tabla de Obras
CREATE TABLE obras (
    id_obra INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabla catalogo Generadores
CREATE TABLE preflebo(
id_preflebo INT  AUTO_INCREMENT PRIMARY KEY,
clave VARCHAR(50) NOT NULL,
concepto VARCHAR(255) NOT NULL,
unidad VARCHAR(50) NOT NULL
);
ALTER TABLE preflebo MODIFY concepto TEXT NOT NULL;
select * from preflebo;
-- Informacion en donde se insertara el excel 

-- Tabla de Generadores
CREATE TABLE generadores (
    id_generador INT AUTO_INCREMENT PRIMARY KEY,
    id_obra INT NOT NULL,
    clave VARCHAR(50) NOT NULL,
    concepto VARCHAR(255) NOT NULL,
    unidad VARCHAR(50) NOT NULL,
    observaciones TEXT,
    FOREIGN KEY (id_obra) REFERENCES obras(id_obra) ON DELETE CASCADE
);
select * from generadores;
-- Tabla de Detalles de Generadores
CREATE TABLE detalles_generadores (
    id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_generador INT NOT NULL,
    numero INT NOT NULL,
    ancho DECIMAL(10, 2) NOT NULL,
    largo DECIMAL(10, 2) NOT NULL,
    area DECIMAL(10, 2) GENERATED ALWAYS AS (ancho * largo) STORED,
    total DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (id_generador) REFERENCES generadores(id_generador) ON DELETE CASCADE
);

-- Tabla de Imágenes de Generadores
CREATE TABLE imagenes_generadores (
    id_imagen INT AUTO_INCREMENT PRIMARY KEY,
    id_generador INT NOT NULL,
    ruta_imagen VARCHAR(255) NOT NULL,
    FOREIGN KEY (id_generador) REFERENCES generadores(id_generador) ON DELETE CASCADE
);
select * from imagenes_generadores;



CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    contrasena VARCHAR(255) NOT NULL, -- Se almacenará la contraseña encriptada
    rol ENUM('admin', 'usuario') NOT NULL -- Para diferenciar tipos de usuario
);
select * from usuarios;
INSERT INTO usuarios (usuario, contrasena, rol) VALUES ('Juancho', '123', 'admin')