<?php
// conexion.php: Incluir el archivo de conexión a la base de datos
require_once 'conexion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Obras</title>
    <link rel="stylesheet" href="css/index.css"> 
</head>
<body>
    <div class="container">
        <header>
            <h1>Opciones de Obras</h1>
        </header>

        <nav>
            <ul>
                <li><a href="crearobra.php" class="btn">Crear una Obra</a></li>
                <li><a href="historial_obras.php" class="btn">Ver Historia de Obras</a></li>
                <li><a href="index.php" class="btn">Iniciar sesion</a></li>
            </ul>
        </nav>
    </div>
    
</body>
</html>