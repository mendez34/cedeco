<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

try {
    // Verificar si el usuario está autenticado
    if (!isset($_SESSION['user_id'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Usuario no autenticado',
            'examenes' => []
        ]);
        exit();
    }

    $paciente_id = $_SESSION['user_id'];
    $q = $_GET['q'] ?? '';
    $fecha = $_GET['fecha'] ?? '';
    $documento = $_GET['documento'] ?? '';

    // Construir consulta dinámica
    $query = "SELECT * FROM examenes WHERE paciente_id = ?";
    $params = [$paciente_id];

    if (!empty($q)) {
        $query .= " AND tipo_examen LIKE ?";
        $params[] = "%$q%";
    }

    if (!empty($fecha)) {
        $query .= " AND DATE(fecha) = ?";
        $params[] = $fecha;
    }

    if (!empty($documento)) {
        // Verificar que el documento coincida con el usuario
        $stmtDoc = $conn->prepare("SELECT documento FROM usuarios WHERE id = ?");
        $stmtDoc->execute([$paciente_id]);
        $user = $stmtDoc->fetch(PDO::FETCH_ASSOC);
        
        if ($user && $user['documento'] === $documento) {
            // El documento coincide, continuar búsqueda
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'El documento no coincide con su cuenta',
                'examenes' => []
            ]);
            exit();
        }
    }

    $query .= " ORDER BY fecha DESC";

    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $examenes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'examenes' => $examenes,
        'total' => count($examenes),
        'message' => count($examenes) > 0 ? 'Exámenes encontrados' : 'No se encontraron exámenes'
    ]);

} catch(PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error en la base de datos',
        'examenes' => []
    ]);
}
?>
