<?php
// Script de instalación para crear la base de datos y tabla
require_once 'config.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalación - Calculadora</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            max-width: 600px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Instalación de la Calculadora</h3>
        </div>
        <div class="card-body">
            <?php
            echo "<h5>Verificando conexión...</h5>";
            
            // Probar conexión sin base de datos
            $conn_test = new mysqli(DB_HOST, DB_USER, DB_PASS);
            
            if ($conn_test->connect_error) {
                echo "<div class='alert alert-danger'>";
                echo "<strong>Error de conexión:</strong> " . $conn_test->connect_error;
                echo "<br><br>Verifica que MySQL esté corriendo en XAMPP.";
                echo "</div>";
                $conn_test->close();
            } else {
                echo "<p class='text-success'>✓ Conexión a MySQL exitosa</p>";
                
                // Crear base de datos
                echo "<h5>Creando base de datos...</h5>";
                $sql_db = "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
                
                if ($conn_test->query($sql_db)) {
                    echo "<p class='text-success'>✓ Base de datos '" . DB_NAME . "' creada o ya existe</p>";
                    
                    // Seleccionar la base de datos
                    $conn_test->select_db(DB_NAME);
                    
                    // Crear tabla
                    echo "<h5>Creando tabla...</h5>";
                    $sql_table = "CREATE TABLE IF NOT EXISTS historial (
                        id INT AUTO_INCREMENT PRIMARY KEY,
                        operacion VARCHAR(255) NOT NULL,
                        resultado DECIMAL(20, 10) NOT NULL,
                        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        INDEX idx_fecha (fecha_creacion)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
                    
                    if ($conn_test->query($sql_table)) {
                        echo "<p class='text-success'>✓ Tabla 'historial' creada o ya existe</p>";
                        
                        echo "<div class='alert alert-success mt-4'>";
                        echo "<h5>¡Instalación completada exitosamente!</h5>";
                        echo "<p>La base de datos y las tablas han sido creadas correctamente.</p>";
                        echo "<a href='index.html' class='btn btn-primary'>Ir a la Calculadora</a>";
                        echo "</div>";
                    } else {
                        echo "<div class='alert alert-danger'>";
                        echo "<strong>Error al crear la tabla:</strong> " . $conn_test->error;
                        echo "</div>";
                    }
                } else {
                    echo "<div class='alert alert-danger'>";
                    echo "<strong>Error al crear la base de datos:</strong> " . $conn_test->error;
                    echo "</div>";
                }
                
                $conn_test->close();
            }
            ?>
        </div>
    </div>
</body>
</html>



