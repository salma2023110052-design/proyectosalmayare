CREATE DATABASE agenda_contactos;
USE agenda_contactos;

CREATE TABLE contactos (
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

INSERT INTO contactos 
(nombre, apellido, telefono, correo, direccion, ciudad, estado, codigo_postal, fecha_nacimiento, genero)
VALUES
('Juan', 'Pérez', '2221234567', 'juan@gmail.com', 'Av. Reforma 123', 'Puebla', 'Puebla', '72000', '1995-05-10', 'Masculino'),
('Ana', 'López', '2229876543', 'ana@gmail.com', 'Calle 5 Sur', 'Puebla', 'Puebla', '72100', '1998-08-15', 'Femenino'),
('Carlos', 'Ramírez', '2224567890', 'carlos@gmail.com', 'Col. Centro', 'Atlixco', 'Puebla', '74200', '1990-03-22', 'Masculino'),
('Laura', 'Gómez', '2223216547', 'laura@gmail.com', 'Av. Juárez', 'Cholula', 'Puebla', '72760', '1993-11-30', 'Femenino'),
('Miguel', 'Torres', '2226549871', 'miguel@gmail.com', 'Col. La Paz', 'Puebla', 'Puebla', '72160', '1997-07-19', 'Masculino');