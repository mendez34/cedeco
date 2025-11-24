<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = $_POST['usuario'];
    $documento = $_POST['documento'];
    $contrasena = $_POST['contrasena'];

    try {
        // la tabla 'usuarios' tiene la columna 'nombre' (no 'nombre_usuario') según database.sql
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE (email = ? OR nombre = ?) AND documento = ?");
        $stmt->execute([$usuario, $usuario, $documento]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($contrasena, $user['contrasena'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nombre'] = $user['nombre'];
            header('Location: ../bienvenido.html?success=login');
            exit();
        } else {
            header('Location: ../Ingresar.html?error=1');
            exit();
        }
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
        die();
    }
}
?>