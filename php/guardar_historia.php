<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Obtener el ID del usuario de la sesión
        $paciente_id = $_SESSION['user_id'] ?? null;
        
        if (!$paciente_id) {
            header('Location: ../Ingresar.html?error=not_authenticated');
            exit();
        }

        // Recopilar datos del formulario
        $identificacion = $_POST['identificacion'] ?? '';
        $nombre_completo = $_POST['nombre_completo'] ?? '';
        $edad = $_POST['edad'] ?? null;
        $sexo = $_POST['sexo'] ?? '';
        $telefono = $_POST['telefono'] ?? '';
        $direccion = $_POST['direccion'] ?? '';
        $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? null;
        $motivo = $_POST['motivo'] ?? '';
        $enfermedad_actual = $_POST['enfermedad_actual'] ?? '';

        // Validar campos requeridos
        if (empty($nombre_completo) || empty($motivo) || empty($enfermedad_actual)) {
            header('Location: ../bienvenido.html?error=campos_requeridos');
            exit();
        }

        // Primero, verificamos o actualizamos la información del usuario
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE id = ?");
        $stmt->execute([$paciente_id]);
        
        if (!$stmt->fetch()) {
            header('Location: ../Ingresar.html?error=usuario_no_encontrado');
            exit();
        }

        // Insertar en la tabla historias_clinicas
        $fecha_hoy = date('Y-m-d');
        
        $stmt = $conn->prepare("
            INSERT INTO historias_clinicas 
            (paciente_id, fecha, motivo_consulta, antecedentes, diagnostico, tratamiento) 
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $paciente_id,
            $fecha_hoy,
            $motivo,
            $enfermedad_actual,
            'Pendiente de evaluación',
            'Pendiente de evaluación'
        ]);

        $historia_id = $conn->lastInsertId();

        // Crear una entrada en la tabla entradas_historia
        $stmt = $conn->prepare("
            INSERT INTO entradas_historia 
            (historia_id, fecha, notas) 
            VALUES (?, ?, ?)
        ");
        
        $notas = "Consulta inicial - Sexo: $sexo, Edad: $edad años\n";
        $notas .= "Teléfono: $telefono\n";
        $notas .= "Dirección: $direccion\n";
        $notas .= "Enfermedad actual: $enfermedad_actual";
        
        $stmt->execute([
            $historia_id,
            $fecha_hoy,
            $notas
        ]);

        // Redirigir con mensaje de éxito
        header('Location: ../bienvenido.html?success=historia_guardada');
        exit();

    } catch(PDOException $e) {
        echo "Error al guardar: " . $e->getMessage();
        die();
    }
} else {
    header('Location: ../bienvenido.html?error=metodo_no_permitido');
    exit();
}
?>
