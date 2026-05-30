<?php
session_start();
require 'conexion.php';

// 1. Validar que el ID del documento exista en la URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: ID de documento no especificado.");
}

$idDocumento = intval($_GET['id']);

try {
    // 2. Consulta corregida apuntando a la tabla 'documento' y con la columna 'iddocumento'
    $sqlDoc = "SELECT titulodocumento, rutaarchivo FROM documento WHERE iddocumento = :id";
    $stmtDoc = $pdo->prepare($sqlDoc);
    $stmtDoc->bindParam(':id', $idDocumento, PDO::PARAM_INT);
    $stmtDoc->execute();
    
    $documento = $stmtDoc->fetch(PDO::FETCH_ASSOC);

    // Si el documento no existe en la base de datos
    if (!$documento) {
        die("Error: El documento solicitado no existe en el repositorio.");
    }

    $rutaCompleta = $documento['rutaarchivo'];

    // 3. REGISTRO DE AUDITORÍA: Insertar el log de descarga en 'logsconsultas' (Todo en minúsculas)
    $sqlLog = "INSERT INTO logsconsultas (iddocumento, nombreusuario, rolusuario, accion) 
               VALUES (:id, 'Rosalinda (Prueba)', 'Operario Planta', 'descargar')";
    $stmtLog = $pdo->prepare($sqlLog);
    $stmtLog->bindParam(':id', $idDocumento, PDO::PARAM_INT);
    $stmtLog->execute();

    // 4. PROCESAR LA DESCARGA DEL ARCHIVO FÍSICO
    // Verificamos si el archivo realmente existe en la carpeta del servidor
    if (file_exists($rutaCompleta)) {
        // Definir los encabezados HTTP nativos para forzar la descarga del PDF
        header('Content-Description: File Transfer');
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . basename($rutaCompleta) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($rutaCompleta));
        
        // Limpiar el búfer del sistema y leer el archivo para enviarlo al navegador
        flush(); 
        readfile($rutaCompleta);
        exit;
    } else {
        // Si el registro está en la BD pero olvidaste meter el archivo .pdf físico en la carpeta
        die("Error: El archivo físico no se encuentra en la ruta especificada ('$rutaCompleta'). Asegúrate de haber copiado tus archivos PDF dentro de la carpeta correspondendiente en tu proyecto.");
    }

} catch (PDOException $e) {
    die("Error al procesar la descarga: " . $e->getMessage());
}
?>