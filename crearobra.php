<?php
require_once 'conexion.php'; // Incluye tu archivo de conexión a la base de datos

// Verificar si se ha enviado el formulario para crear una obra
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear_obra'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];

    // Insertar la nueva obra
    $stmt = $conn->prepare("INSERT INTO obras (nombre, descripcion) VALUES (?, ?)");
    $stmt->bindValue(1, $nombre, PDO::PARAM_STR);
    $stmt->bindValue(2, $descripcion, PDO::PARAM_STR);
    if ($stmt->execute()) {
        echo "<p class='success'>¡Obra creada exitosamente!</p>";
    } else {
        echo "<p class='error'>Error al crear la obra.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Obra</title>
    <link rel="stylesheet" href="css/crearobra.css"> <!-- Vinculamos el archivo CSS -->
</head>
<body>
    <div class="container">
        <div class="form">
        <header>
            <h1>Formulario para Crear Obra</h1>
        </header>

        <form method="POST">
            <label for="nombre">Nombre de la Obra:</label>
            <input type="text" id="nombre" name="nombre" required><br><br>

            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion"></textarea><br><br>

            <button type="submit" name="crear_obra" class="btn">Crear Obra</button>
        </form>
        
        <a href="usuarios.php" class="link">Volver al Menú Principal</a>
        </div>
    </div>
</body>
</html>


