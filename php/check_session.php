<?php
session_start();
header('Content-Type: application/json');

// Verificar si hay sesión activa
if (isset($_SESSION['user_id']) && isset($_SESSION['nombre'])) {
    echo json_encode([
        'authenticated' => true,
        'nombre' => $_SESSION['nombre'],
        'user_id' => $_SESSION['user_id']
    ]);
} else {
    echo json_encode([
        'authenticated' => false
    ]);
}
?>
