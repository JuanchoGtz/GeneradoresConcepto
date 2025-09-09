<?php
require_once 'conexion.php'; // Incluir el archivo de conexión a la base de datos

// Obtener el ID del generador desde la URL
$id_generador = isset($_GET['id_generador']) ? $_GET['id_generador'] : 0;

// Verificar si el generador existe
$stmt_generador = $conn->prepare("SELECT clave, concepto, unidad, observaciones FROM generadores WHERE id_generador = ?");
$stmt_generador->bindValue(1, $id_generador, PDO::PARAM_INT);
$stmt_generador->execute();
$generador = $stmt_generador->fetch(PDO::FETCH_ASSOC);

// Si no existe el generador
if (!$generador) {
    echo "<p>Generador no encontrado.</p>";
    exit;
}

// Obtener los detalles asociados al generador
$stmt_detalles = $conn->prepare("SELECT numero, ancho, largo, total FROM detalles_generadores WHERE id_generador = ?");
$stmt_detalles->bindValue(1, $id_generador, PDO::PARAM_INT);
$stmt_detalles->execute();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Generador</title>
</head>
<body>
    <h1>Detalles del Generador: <?php echo $generador['clave']; ?> - <?php echo $generador['concepto']; ?></h1>
    <p><strong>Unidad:</strong> <?php echo $generador['unidad']; ?></p>
    <p><strong>Observaciones:</strong> <?php echo $generador['observaciones']; ?></p>

    <h2>Detalles</h2>
    <table border="1">
        <thead>
            <tr>
                <th>No</th>
                <th>Ancho</th>
                <th>Largo</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Mostrar los detalles del generador
            while ($row = $stmt_detalles->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>{$row['numero']}</td>";
                echo "<td>{$row['ancho']}</td>";
                echo "<td>{$row['largo']}</td>";
                echo "<td>{$row['total']}</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <br><a href="generador.php?id_obra=<?php echo $id_obra; ?>">Volver a los generadores</a>
</body>
</html>
