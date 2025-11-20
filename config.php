<?php
// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'calculadora_db');

// Función para crear la base de datos si no existe
function createDatabaseIfNotExists() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
    
    if ($conn->connect_error) {
        return false;
    }
    
    // Crear base de datos si no existe
    $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    if (!$conn->query($sql)) {
        $conn->close();
        return false;
    }
    
    $conn->close();
    return true;
}

// Función para crear la tabla si no existe
function createTableIfNotExists($conn) {
    $sql = "CREATE TABLE IF NOT EXISTS historial (
        id INT AUTO_INCREMENT PRIMARY KEY,
        operacion VARCHAR(255) NOT NULL,
        resultado DECIMAL(20, 10) NOT NULL,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_fecha (fecha_creacion)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    return $conn->query($sql);
}

// Función para obtener la conexión a la base de datos
function getConnection() {
    // Primero intentar crear la base de datos si no existe
    createDatabaseIfNotExists();
    
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    if ($conn->connect_error) {
        return null;
    }
    
    $conn->set_charset("utf8mb4");
    
    // Crear la tabla si no existe
    createTableIfNotExists($conn);
    
    return $conn;
}
?>

