CREATE DATABASE tecnosoluciones;
USE tecnosoluciones;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(20) DEFAULT 'empleado'
);

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    razon_social VARCHAR(150) NOT NULL,
    ruc VARCHAR(11) UNIQUE NOT NULL,
    contacto VARCHAR(100),
    telefono VARCHAR(15),
    correo VARCHAR(100)
);

CREATE TABLE proyectos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    fecha_inicio DATE,
    fecha_fin DATE,
    estado VARCHAR(50) DEFAULT 'En progreso',
    cliente_id INT,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);

-- Insertar un usuario administrador por defecto (la contraseña es 'admin123' encriptada con bcrypt)
INSERT INTO usuarios (nombre, correo, password, rol) 
VALUES ('Administrador', 'admin@tecnosoluciones.com', '$2y$10$VFup69/Gdm0UVUjHDZA1KeOCw.s6TmMu3YIoyCtCRaDRHgiJ4buPG', 'admin');