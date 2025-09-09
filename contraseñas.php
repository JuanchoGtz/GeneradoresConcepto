<?php
require_once 'conexion.php';
$usuario = 'Juancho'; // Cambia esto por el usuario que deseas actualizar
$nueva_contrasena = '123'; // Nueva contraseña

// Hashear la nueva contraseña
$hash = password_hash($nueva_contrasena, PASSWORD_DEFAULT);

try {
    
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Actualizar la contraseña en la BD
    $query = $conn->prepare("UPDATE usuarios SET contrasena = ? WHERE usuario = ?");
    $query->execute([$hash, $usuario]);

    echo "Contraseña actualizada correctamente.";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
