<?php
// Archivo de prueba para verificar la conexión a la base de datos
require_once 'config.php';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba de Conexión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card shadow-lg mt-5">
            <div class="card-header bg-info text-white">
                <h3 class="mb-0">Prueba de Conexión a la Base de Datos</h3>
            </div>
            <div class="card-body">
                <?php
                $conn = getConnection();

                if ($conn) {
                    echo "<p class='text-success'><strong>✓ Conexión exitosa a la base de datos</strong></p>";
                    
                    // Verificar si la tabla existe
                    $result = $conn->query("SHOW TABLES LIKE 'historial'");
                    if ($result && $result->num_rows > 0) {
                        echo "<p class='text-success'><strong>✓ La tabla 'historial' existe</strong></p>";
                        
                        // Contar registros
                        $count = $conn->query("SELECT COUNT(*) as total FROM historial");
                        if ($count) {
                            $row = $count->fetch_assoc();
                            echo "<p><strong>Total de registros en el historial:</strong> " . $row['total'] . "</p>";
                        }
                        
                        echo "<div class='alert alert-success mt-3'>";
                        echo "<strong>¡Todo está funcionando correctamente!</strong><br>";
                        echo "<a href='index.html' class='btn btn-primary mt-2'>Ir a la Calculadora</a>";
                        echo "</div>";
                    } else {
                        echo "<p class='text-warning'><strong>⚠ La tabla 'historial' NO existe</strong></p>";
                        echo "<p>Ejecuta <a href='install.php' class='btn btn-sm btn-primary'>install.php</a> para crear la tabla.</p>";
                    }
                    
                    $conn->close();
                } else {
                    echo "<div class='alert alert-danger'>";
                    echo "<strong>✗ Error de conexión a la base de datos</strong>";
                    echo "<p class='mt-2'>Verifica:</p>";
                    echo "<ul>";
                    echo "<li>Que MySQL esté corriendo en XAMPP</li>";
                    echo "<li>Las credenciales en config.php (usuario: " . DB_USER . ", contraseña: " . (DB_PASS ? "configurada" : "vacía") . ")</li>";
                    echo "</ul>";
                    echo "<a href='install.php' class='btn btn-primary mt-2'>Ejecutar Instalación</a>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html>

