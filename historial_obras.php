<?php
require_once 'conexion.php'; // Incluir archivo de conexión

// Definir cuántas obras por página
$obrasPorPagina = 8;

// Saber en qué página estamos (por defecto página 1)
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina < 1) $pagina = 1;

// Calcular desde qué registro iniciar
$inicio = ($pagina - 1) * $obrasPorPagina;

// Contar total de obras
$totalObras = $conn->query("SELECT COUNT(*) FROM obras")->fetchColumn();

// Calcular número total de páginas
$totalPaginas = ceil($totalObras / $obrasPorPagina);

// Obtener obras ordenadas por fecha (más nuevas primero)
$stmt = $conn->prepare("SELECT id_obra, nombre, fecha_creacion 
                        FROM obras 
                        ORDER BY fecha_creacion DESC 
                        LIMIT :inicio, :cantidad");
$stmt->bindValue(':inicio', $inicio, PDO::PARAM_INT);
$stmt->bindValue(':cantidad', $obrasPorPagina, PDO::PARAM_INT);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historia de Obras</title>
    <link rel="stylesheet" href="css/historialobras.css"> <!-- Vinculamos el archivo CSS -->
</head>
<body>
    <div class="wrapper">
        <header>
            <h1>Historia de Obras</h1>
        </header>
        
        <div class="content">
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) : ?>
                <?php $fecha_creacion = date("d/m/Y", strtotime($row['fecha_creacion'])); ?>
                <div class="obra-card">
                    <a href="generador.php?id_obra=<?= $row['id_obra'] ?>" class="obra-link"><?= htmlspecialchars($row['nombre']) ?></a>
                    <p class="fecha-creacion">Creada el: <?= $fecha_creacion ?></p>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Navegación de páginas -->
        <div class="pagination">
            <?php if ($pagina > 1): ?>
                <a href="?pagina=<?= $pagina - 1 ?>">&laquo; Anterior</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                <a href="?pagina=<?= $i ?>" class="<?= $i == $pagina ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>

            <?php if ($pagina < $totalPaginas): ?>
                <a href="?pagina=<?= $pagina + 1 ?>">Siguiente &raquo;</a>
            <?php endif; ?>
        </div>

        <a href="usuarios.php" class="btn back-btn">Volver al Inicio</a>
    </div>
</body>
</html>


