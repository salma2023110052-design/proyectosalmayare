-- Crear base de datos
CREATE DATABASE IF NOT EXISTS agenda;

-- Usar la base de datos
USE agenda;

-- Crear tabla contactos con los 10 atributos + fecha_registro
CREATE TABLE IF NOT EXISTS contactos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    correo VARCHAR(150) NOT NULL,
    direccion VARCHAR(200),
    ciudad VARCHAR(100),
    estado VARCHAR(100),
    codigo_postal VARCHAR(10),
    fecha_nacimiento DATE,
    genero VARCHAR(20),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar 5 registros de prueba
INSERT INTO contactos 
(nombre, apellido, telefono, correo, direccion, ciudad, estado, codigo_postal, fecha_nacimiento, genero) 
VALUES
('Juan', 'Perez', '2221234567', 'juan@gmail.com', 'Av. Reforma 123', 'Puebla', 'Puebla', '72000', '1998-05-10', 'Masculino'),
('Maria', 'Lopez', '2227654321', 'maria@gmail.com', 'Calle 5 Sur', 'Puebla', 'Puebla', '72100', '1999-08-15', 'Femenino'),
('Carlos', 'Sanchez', '2229876543', 'carlos@gmail.com', 'Blvd. Norte', 'Cholula', 'Puebla', '72760', '1997-03-20', 'Masculino'),
('Ana', 'Martinez', '2225554444', 'ana@gmail.com', 'Av. Juarez', 'Atlixco', 'Puebla', '74200', '2000-12-01', 'Femenino'),
('Luis', 'Hernandez', '2223332211', 'luis@gmail.com', 'Calle Hidalgo', 'Tehuacan', 'Puebla', '75700', '1996-07-30', 'Masculino');