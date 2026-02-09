<?php
$host = "127.0.0.1";
$port = 3306;
$user = "root";
$pass = "";

echo "Intentando conectar a MySQL...\n";

try {
    $conn = new mysqli($host, $user, $pass, "", $port);
    
    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error . "\n");
    }
    
    echo "✓ Conectado a MySQL exitosamente\n";
    
    $sql = "CREATE DATABASE IF NOT EXISTS proyecto3";
    
    if ($conn->query($sql) === TRUE) {
        echo "✓ Base de datos 'proyecto3' creada correctamente\n";
    } else {
        echo "Error al crear la base de datos: " . $conn->error . "\n";
    }
    
    // Verificar que existe
    $result = $conn->query("SHOW DATABASES LIKE 'proyecto3'");
    if ($result->num_rows > 0) {
        echo "✓ Base de datos 'proyecto3' confirmada\n";
    }
    
    $conn->close();
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>