<?php
// 1. Iniciamos la sesión para saber quién está navegando
session_start();

// Si alguien intenta descargar sin loguearse, lo detenemos
if (!isset($_SESSION['nombreusuario'])) {
    die("Error: No has iniciado sesión en el sistema.");
}

require 'conexion.php';

// Validar que el ID del documento exista en la URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: ID de documento no especificado.");
}

$idDocumento = intval($_GET['id']);

try {
    // Consulta apuntando a la tabla 'documento'
    $sqlDoc = "SELECT titulodocumento, rutaarchivo FROM documento WHERE iddocumento = :id";
    $stmtDoc = $pdo->prepare($sqlDoc);
    $stmtDoc->bindParam(':id', $idDocumento, PDO::PARAM_INT);
    $stmtDoc->execute();
    
    $documento = $stmtDoc->fetch(PDO::FETCH_ASSOC);

    if (!$documento) {
        die("Error: El documento solicitado no existe en el repositorio.");
    }

    $rutaCompleta = $documento['rutaarchivo'];

    // 2. AUDITORÍA REAL: Aquí cambiamos 'Rosalinda (Prueba)' por el usuario de la sesión
    $sqlLog = "INSERT INTO logsconsultas (iddocumento, nombreusuario, rolusuario, accion) 
               VALUES (:id, :nombre, 'Operario Planta', 'descargar')";
    $stmtLog = $pdo->prepare($sqlLog);
    $stmtLog->bindParam(':id', $idDocumento, PDO::PARAM_INT);
    $stmtLog->bindParam(':nombre', $_SESSION['nombreusuario']); // <- ¡Listo!
    $stmtLog->execute();

    // Procesar la descarga del archivo físico
    if (file_exists($rutaCompleta)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . basename($rutaCompleta) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($rutaCompleta));
        flush(); 
        readfile($rutaCompleta);
        exit;
    } else {
        die("Error: El archivo físico no se encuentra en la ruta especificada ('$rutaCompleta'). Asegúrate de haber copiado tus archivos PDF dentro de la carpeta 'archivos'.");
    }

} catch (PDOException $e) {
    die("Error al procesar la descarga: " . $e->getMessage());
}
?>