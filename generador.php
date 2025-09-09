<?php
require_once 'conexion.php'; // Archivo de conexión a la base de datos
require 'vendor/autoload.php'; // Cargar PhpSpreadsheet

// Capturar el id_obra desde la URL
if (isset($_GET['id_obra'])) {
    $id_obra = intval($_GET['id_obra']);
} else {
    die("No se especificó una obra.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $conn->beginTransaction();

        $clave = $_POST['clave'];
        $concepto = $_POST['concepto'];
        $unidad = $_POST['unidad'];
        $observaciones = $_POST['observaciones'];

        // Insertar Generador
        $sql = "INSERT INTO generadores (id_obra, clave, concepto, unidad, observaciones) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id_obra, $clave, $concepto, $unidad, $observaciones]);
        $id_generador = $conn->lastInsertId();

        // Insertar Detalles
        if (!empty($_POST['detalles']['numero'])) {
            $numeros = $_POST['detalles']['numero'];
            $anchos = $_POST['detalles']['ancho'];
            $largos = $_POST['detalles']['largo'];
            $totales = $_POST['detalles']['total'];

            for ($i = 0; $i < count($numeros); $i++) {
                $sqlDetalle = "INSERT INTO detalles_generadores (id_generador, numero, ancho, largo, total)
                               VALUES (?, ?, ?, ?, ?)";
                $stmtDetalle = $conn->prepare($sqlDetalle);
                $stmtDetalle->execute([
                    $id_generador,
                    $numeros[$i],
                    $anchos[$i],
                    $largos[$i],
                    $totales[$i]
                ]);
            }
        }

        // Insertar Imágenes
        if (!empty($_FILES['imagenes']['name'][0])) {
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            foreach ($_FILES['imagenes']['tmp_name'] as $index => $tmpName) {
                $nombreArchivo = basename($_FILES['imagenes']['name'][$index]);
                $nombreUnico = uniqid() . "_" . $nombreArchivo;
                $rutaDestino = $uploadDir . $nombreUnico;

                if (move_uploaded_file($tmpName, $rutaDestino)) {
                    // 🚨 Guardamos solo el nombre en la BD, no la ruta completa
                    $sqlImg = "INSERT INTO imagenes_generadores (id_generador, ruta_imagen) VALUES (?, ?)";
                    $stmtImg = $conn->prepare($sqlImg);
                    $stmtImg->execute([$id_generador, $nombreUnico]);
                }
            }
        }


        $conn->commit();
        echo "<p style='color:green'>✅ Generador guardado correctamente</p>";
    } catch (Exception $e) {
        $conn->rollBack();
        echo "<p style='color:red'>❌ Error: " . $e->getMessage() . "</p>";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario Generador</title>
    <link rel="stylesheet" href="css/generador.css">
</head>
<body>
    <h1>Formulario de Generador</h1>
    <form method="POST" enctype="multipart/form-data">
        <label for="clave">Clave:</label>
        <select id="clave" name="clave" required>
        <option value="">-- Selecciona una clave --</option>
                <?php
                $stmt = $conn->query("SELECT id_preflebo, clave, concepto, unidad FROM preflebo");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<option value='{$row['clave']}' 
                            data-concepto='" . htmlspecialchars($row['concepto'], ENT_QUOTES) . "' 
                            data-unidad='" . htmlspecialchars($row['unidad'], ENT_QUOTES) . "'>
                            {$row['clave']}
                        </option>";
                }
                ?>
        </select><br><br>

        <label for="concepto">Concepto:</label>
        <input type="text" id="concepto" name="concepto" required><br><br>

        <label for="unidad">Unidad:</label>
        <input type="text" id="unidad" name="unidad" required><br><br>
                <label for="observaciones">Observaciones:</label>
        <textarea id="observaciones" name="observaciones"></textarea><br><br>

        <h3>Detalles</h3>
        <table id="tabla-detalles" border="1">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Ancho</th>
                    <th>Largo</th>
                    <th>Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <!-- Las filas dinámicas serán agregadas aquí -->
            </tbody>
        </table>
        <button type="button" onclick="agregarFila()">Agregar Fila</button><br><br>

        <label for="imagenes">Imágenes:</label>
        <input type="file" id="imagenes" name="imagenes[]" multiple accept="image/*" required><br><br>

        <button type="submit">Guardar Generador</button>
    </form>

    <h2>Generadores Existentes</h2>
    <ul>
       <?php
            if (isset($_GET['id_obra'])) {
                $id_obra = intval($_GET['id_obra']); // sanitizar por seguridad

                $stmt = $conn->prepare("SELECT id_generador, clave 
                                        FROM generadores 
                                        WHERE id_obra = :id_obra");
                $stmt->bindParam(':id_obra', $id_obra, PDO::PARAM_INT);
                $stmt->execute();

                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<li>{$row['clave']} - 
                        <a  href=\"export_generador.php?id_obra={$id_obra}&id_generador={$row['id_generador']}\">
                            Generar Excel
                        </a>
                    </li>";

                }
            }
        ?>

    </ul>

    <a href="historial_obras.php" class="btn back-btn">Volver al historial de obras</a>

    <script src="script/generador.js"></script>
</body>
</html>



