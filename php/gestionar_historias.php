<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $paciente_id = $_SESSION['user_id'] ?? null;

    if (!$paciente_id) {
        header('Location: ../bienvenido.html?error=not_authenticated');
        exit();
    }

    if ($action === 'editar') {
        $historia_id = $_POST['historia_id'] ?? null;
        if (!$historia_id) {
            header('Location: ../mis_historias.html?error=id_invalido');
            exit();
        }

        // Verificar que la historia pertenezca al usuario
        $stmt = $conn->prepare("SELECT id FROM historias_clinicas WHERE id = ? AND paciente_id = ?");
        $stmt->execute([$historia_id, $paciente_id]);
        
        if (!$stmt->fetch()) {
            header('Location: ../mis_historias.html?error=no_autorizado');
            exit();
        }

        // Actualizar la historia
        $motivo = $_POST['motivo'] ?? '';
        $antecedentes = $_POST['antecedentes'] ?? '';
        $diagnostico = $_POST['diagnostico'] ?? '';
        $tratamiento = $_POST['tratamiento'] ?? '';

        try {
            $stmt = $conn->prepare("
                UPDATE historias_clinicas 
                SET motivo_consulta = ?, antecedentes = ?, diagnostico = ?, tratamiento = ?
                WHERE id = ? AND paciente_id = ?
            ");
            
            $stmt->execute([
                $motivo,
                $antecedentes,
                $diagnostico,
                $tratamiento,
                $historia_id,
                $paciente_id
            ]);

            header('Location: ../mis_historias.html?success=historia_actualizada');
            exit();
        } catch(PDOException $e) {
            header('Location: ../mis_historias.html?error=db_error');
            exit();
        }
    } 
    elseif ($action === 'eliminar') {
        $historia_id = $_POST['historia_id'] ?? null;
        if (!$historia_id) {
            header('Location: ../mis_historias.html?error=id_invalido');
            exit();
        }

        // Verificar que la historia pertenezca al usuario
        $stmt = $conn->prepare("SELECT id FROM historias_clinicas WHERE id = ? AND paciente_id = ?");
        $stmt->execute([$historia_id, $paciente_id]);
        
        if (!$stmt->fetch()) {
            header('Location: ../mis_historias.html?error=no_autorizado');
            exit();
        }

        try {
            // Primero eliminar entradas relacionadas
            $stmt = $conn->prepare("DELETE FROM entradas_historia WHERE historia_id = ?");
            $stmt->execute([$historia_id]);

            // Luego eliminar la historia
            $stmt = $conn->prepare("DELETE FROM historias_clinicas WHERE id = ? AND paciente_id = ?");
            $stmt->execute([$historia_id, $paciente_id]);

            header('Location: ../mis_historias.html?success=historia_eliminada');
            exit();
        } catch(PDOException $e) {
            header('Location: ../mis_historias.html?error=db_error');
            exit();
        }
    }
} else {
    header('Location: ../mis_historias.html?error=metodo_no_permitido');
    exit();
}
?>
