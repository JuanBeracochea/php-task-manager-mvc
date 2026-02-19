-- Base de datos: gestor_tareas
CREATE DATABASE IF NOT EXISTS gestor_tareas;
USE gestor_tareas;

-- Tabla de categorías
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    codigo VARCHAR(100) NOT NULL UNIQUE,
    color VARCHAR(7) DEFAULT '#3498db',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de tareas
CREATE TABLE IF NOT EXISTS tareas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT,
    estado ENUM('pendiente', 'completada') DEFAULT 'pendiente',
    fecha_vencimiento DATE NULL,
    prioridad ENUM('baja', 'media', 'alta') DEFAULT 'media',
    id_categoria INT NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id) ON DELETE RESTRICT
);

-- Datos de ejemplo
INSERT INTO categorias (nombre, codigo, color) VALUES 
('Trabajo', 'TRABAJO', '#e74c3c'),
('Personal', 'PERSONAL', '#3498db'),
('Estudio', 'ESTUDIO', '#2ecc71');

INSERT INTO tareas (titulo, descripcion, estado, fecha_vencimiento, prioridad, id_categoria) VALUES 
('Terminar proyecto de programación', 'Completar el sistema de gestión de tareas en PHP', 'pendiente', '2025-11-15', 'alta', 3),
('Reunión con el equipo', 'Discutir avances del proyecto', 'pendiente', '2025-11-10', 'media', 1),
('Comprar víveres', 'Ir al supermercado', 'pendiente', NULL, 'baja', 2),
('Estudiar para examen', 'Repasar temas de base de datos', 'completada', '2025-11-08', 'alta', 3);