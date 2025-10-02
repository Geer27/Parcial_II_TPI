-- Crear la base de datos alumno si no existe
CREATE DATABASE IF NOT EXISTS alumno;

-- Usar la base de datos
USE alumno;

-- Crear la tabla estudiante
CREATE TABLE IF NOT EXISTS estudiante (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    fecha_de_nacimiento DATE NOT NULL,
    direccion VARCHAR(200) NOT NULL
);
