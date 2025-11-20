-- Base de datos para la calculadora con historial
CREATE DATABASE IF NOT EXISTS calculadora_db;
USE calculadora_db;

-- Tabla para almacenar el historial de operaciones
CREATE TABLE IF NOT EXISTS historial (
    id INT AUTO_INCREMENT PRIMARY KEY,
    operacion VARCHAR(255) NOT NULL,
    resultado DECIMAL(20, 10) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_fecha (fecha_creacion)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



