<?php
require 'vendor/autoload.php'; 
use PhpOffice\PhpSpreadsheet\IOFactory;

$servername = "localhost";
$username = "root";
$password = "admin123";
$dbname = "GeneradorObras";
session_start();
if (!isset($_SESSION["usuario"]) || $_SESSION["rol"] !== "admin") {
    header("Location: index.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["archivo_excel"])) {
    $file = $_FILES["archivo_excel"];
     
    if ($file["error"] === UPLOAD_ERR_OK) {
        $filePath = $file["tmp_name"];
        
        try {
            // Cargar el archivo Excel
            $spreadsheet = IOFactory::load($filePath);
            $sheet = $spreadsheet->getActiveSheet();
            $data = $sheet->toArray(null, true, true, true); // Mantener índices de columnas (A,B,C...)

            // Conexión a BD
            $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $id_obra = 1; // Aquí puedes poner dinámico según la obra que elija el usuario

            foreach ($data as $index => $row) {
                // Saltar filas antes de la 21
                if ($index < 21) continue;

                // Tomamos columnas C, D, E
                $clave = trim($row["C"] ?? "");
                $concepto = trim($row["D"] ?? "");
                $unidad = trim($row["E"] ?? "");

                // Filtrar: solo insertar si clave no está vacía y no es un encabezado
                if ($clave === "" || stripos($clave, "Total") !== false || stripos($clave, "Yeso") !== false) {
                    continue;
                }

                // Insertar en la tabla generadores
                $sql = "INSERT INTO preflebo (clave, concepto, unidad) VALUES ( ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->execute([ $clave, $concepto, $unidad]);
            }
            
            echo "✅ Archivo cargado y datos insertados correctamente.";
        } catch (Exception $e) {
            echo "❌ Error al procesar el archivo: " . $e->getMessage();
        }
    } else {
        echo "❌ Error al subir el archivo.";
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subir Generadores</title>
    <style>
      body{
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        .container {
        min-height: 100vh;
        display: grid;
        place-items: center; /* centra en ambos ejes */
    }

    .form {
        padding: 20px;
        width: 550px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        text-align: center;
    }

        h2 {
            color: #6d3167;
        }

        label {
            font-weight: bold;
            color: #023c4a;
            display: block;
            margin-bottom: 5px;
        }
        input[type="file"] {
            border: 1px solid #ccc;
            padding: 10px;
            width: 100%;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #023c4a;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #6d3167;
        }
        .link {
            display: block;
            margin-top: 10px;
            color: #023c4a;
            text-decoration: none;
        }

        .link:hover {
            color: #6d3167;
        }
  
    </style>
</head>
<body>
    <div class="container">
        <div class="form">
        <h2>Subir Generadores</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <label for="archivo_excel">Selecciona un archivo Excel:</label>
            <input type="file" name="archivo_excel" accept=".xlsx, .xls" required>
            <button type="submit">Subir</button>
        </form>
        <a class="link" href="logout.php">Regresar al menú</a>
        </div>
    </div>
</body>
</html>

