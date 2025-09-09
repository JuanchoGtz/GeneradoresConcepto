<?php
require_once 'conexion.php';
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

if (isset($_GET['id_obra']) && isset($_GET['id_generador'])) {
    $id_generador = intval($_GET['id_generador']);
    $id_obra = intval($_GET['id_obra']);

    // 1. Consultar datos del generador
    $stmt = $conn->prepare("
        SELECT clave, concepto, unidad, observaciones
        FROM generadores
        WHERE id_generador = :id_generador AND id_obra = :id_obra
    ");
    $stmt->execute([
        ':id_generador' => $id_generador,
        ':id_obra' => $id_obra
    ]);
    $generador = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$generador) {
        die("No se encontró el generador.");
    }

    // 2. Consultar detalles
    $stmt = $conn->prepare("
        SELECT numero, ancho, largo
        FROM detalles_generadores
        WHERE id_generador = :id_generador
    ");
    $stmt->execute([':id_generador' => $id_generador]);
    $detalles = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Consultar imágenes
    $stmt = $conn->prepare("
        SELECT ruta_imagen
        FROM imagenes_generadores
        WHERE id_generador = :id_generador
    ");
    $stmt->execute([':id_generador' => $id_generador]);
    $imagenes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 4. Cargar plantilla
    $spreadsheet = IOFactory::load(__DIR__ . "/documents/Plantilla.xlsx");
    $sheet = $spreadsheet->getActiveSheet();

    // 5. Insertar datos principales
    $sheet->setCellValue("B10", $generador["clave"]);
    $sheet->setCellValue("C10", $generador["concepto"]);
    $sheet->setCellValue("D10", $generador["unidad"]);
    $sheet->setCellValue("K10", $generador["observaciones"]);

    // 6. Insertar detalles (filas 10-14)
    $fila = 10;
    foreach ($detalles as $detalle) {
        $sheet->setCellValue("E{$fila}", $detalle["numero"]);
        $sheet->setCellValue("F{$fila}", $detalle["ancho"]);
        $sheet->setCellValue("G{$fila}", $detalle["largo"]);
        $fila++;
    }

    // 7. Insertar imágenes (desde B17 hacia abajo)
   $filaImagen = 17;
    foreach ($imagenes as $img) {
        $ruta = __DIR__ . "/uploads/" . $img["ruta_imagen"];
        if (file_exists($ruta)) {
            $drawing = new Drawing();
            $drawing->setPath($ruta);
            $drawing->setCoordinates("B{$filaImagen}");
            $drawing->setWidth(120); 
            $drawing->setOffsetX(10); 
            $drawing->setOffsetY(5); 
            $drawing->setWorksheet($sheet);

            // Ajustar altura de la fila para que no tape texto
            $sheet->getRowDimension($filaImagen)->setRowHeight(90);

            $filaImagen += 10; // saltar varias filas antes de la siguiente imagen
        }
    }




    // 8. Exportar al navegador
    // Limpiar buffers previos
    if (ob_get_length()) {
        ob_end_clean();
    }

    header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
    header("Content-Disposition: attachment;filename=Generador_{$id_generador}.xlsx");
    header("Cache-Control: max-age=0");

    $writer = IOFactory::createWriter($spreadsheet, "Xlsx");
    $writer->save("php://output");
    exit();
} else {
    echo "Parámetros faltantes.";
}

