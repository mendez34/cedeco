<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $documento = $_POST['documento'];
    $telefono = $_POST['telefono'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    try {
        // Verificar si el usuario ya existe
        $stmt = $conn->prepare("SELECT COUNT(*) FROM usuarios WHERE email = ? OR documento = ?");
        $stmt->execute([$email, $documento]);
        if ($stmt->fetchColumn() > 0) {
            header('Location: ../Crear cuenta.html?error=exists');
            exit();
        }

        // Insertar nuevo usuario
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, documento, telefono, contrasena) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $email, $documento, $telefono, $password]);

        header('Location: ../Ingresar.html?success=1');
        exit();
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
        die();
    }
}
?>