<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Obtener todo el historial
        $conn = getConnection();
        if (!$conn) {
            echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos']);
            exit;
        }
        
        $sql = "SELECT * FROM historial ORDER BY fecha_creacion DESC";
        $result = $conn->query($sql);
        
        $historial = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $historial[] = [
                    'id' => (int)$row['id'],
                    'operacion' => $row['operacion'],
                    'resultado' => (float)$row['resultado'],
                    'fecha_creacion' => $row['fecha_creacion']
                ];
            }
        }
        
        echo json_encode(['success' => true, 'data' => $historial]);
        $conn->close();
        break;
        
    case 'POST':
        // Agregar nueva operación al historial
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode(['success' => false, 'message' => 'Error al decodificar JSON: ' . json_last_error_msg()]);
            exit;
        }
        
        if (!isset($data['operacion']) || !isset($data['resultado'])) {
            echo json_encode(['success' => false, 'message' => 'Faltan datos requeridos']);
            exit;
        }
        
        $conn = getConnection();
        if (!$conn) {
            echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos']);
            exit;
        }
        
        $operacion = $conn->real_escape_string($data['operacion']);
        $resultado = (float)$data['resultado'];
        
        $sql = "INSERT INTO historial (operacion, resultado) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Error al preparar consulta: ' . $conn->error]);
            $conn->close();
            exit;
        }
        
        $stmt->bind_param("sd", $operacion, $resultado);
        
        if ($stmt->execute()) {
            $id = $conn->insert_id;
            echo json_encode([
                'success' => true,
                'message' => 'Operación guardada',
                'data' => [
                    'id' => $id,
                    'operacion' => $operacion,
                    'resultado' => $resultado
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al guardar: ' . $stmt->error]);
        }
        
        $stmt->close();
        $conn->close();
        break;
        
    case 'DELETE':
        // Eliminar una operación del historial
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode(['success' => false, 'message' => 'Error al decodificar JSON: ' . json_last_error_msg()]);
            exit;
        }
        
        if (!isset($data['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID requerido']);
            exit;
        }
        
        $conn = getConnection();
        if (!$conn) {
            echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos']);
            exit;
        }
        
        $id = (int)$data['id'];
        
        $sql = "DELETE FROM historial WHERE id = ?";
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Error al preparar consulta: ' . $conn->error]);
            $conn->close();
            exit;
        }
        
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Operación eliminada']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al eliminar: ' . $stmt->error]);
        }
        
        $stmt->close();
        $conn->close();
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Método no permitido']);
        break;
}
?>

