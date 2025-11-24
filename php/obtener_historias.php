<?php
session_start();
require_once 'config.php';

header('Content-Type: application/json');

try {
    // Verificar si el usuario está autenticado
    if (!isset($_SESSION['user_id'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Usuario no autenticado'
        ]);
        exit();
    }

    $paciente_id = $_SESSION['user_id'];

    // Obtener todas las historias clínicas del usuario
    $stmt = $conn->prepare("
        SELECT 
            hc.id,
            hc.fecha,
            hc.motivo_consulta,
            hc.antecedentes,
            hc.diagnostico,
            hc.tratamiento,
            hc.fecha_creacion,
            COUNT(eh.id) as total_entradas
        FROM historias_clinicas hc
        LEFT JOIN entradas_historia eh ON hc.id = eh.historia_id
        WHERE hc.paciente_id = ?
        GROUP BY hc.id
        ORDER BY hc.fecha DESC
    ");
    
    $stmt->execute([$paciente_id]);
    $historias = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'historias' => $historias,
        'total' => count($historias)
    ]);

} catch(PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error en la base de datos: ' . $e->getMessage()
    ]);
}
?>
