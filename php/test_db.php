<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

// Probar la conexión
echo "Probando conexión...<br>";

// Intentar crear un usuario de prueba
try {
    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, email, documento, telefono, contrasena) VALUES (?, ?, ?, ?, ?)");
    $nombre = "Usuario Prueba";
    $email = "prueba@test.com";
    $documento = "123456";
    $telefono = "1234567890";
    $password = password_hash("12345678", PASSWORD_DEFAULT);
    
    $stmt->execute([$nombre, $email, $documento, $telefono, $password]);
    echo "Usuario de prueba creado exitosamente<br>";
    
    // Mostrar todos los usuarios
    $stmt = $conn->query("SELECT * FROM usuarios");
    echo "Usuarios en la base de datos:<br>";
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "Nombre: " . $row['nombre'] . ", Email: " . $row['email'] . "<br>";
    }
    
} catch(PDOException $e) {
    echo "Error en la operación: " . $e->getMessage() . "<br>";
    
    // Verificar si la tabla existe
    try {
        $stmt = $conn->query("SHOW TABLES LIKE 'usuarios'");
        if($stmt->rowCount() == 0) {
            echo "La tabla 'usuarios' no existe. Por favor, ejecuta el archivo database.sql<br>";
        }
    } catch(PDOException $e2) {
        echo "Error al verificar la tabla: " . $e2->getMessage() . "<br>";
    }
}
?>