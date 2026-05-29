<?php
require_once 'conexion.php';

$id_documento = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_documento <= 0) {
    echo "ID de documento no válido.";
    exit;
}

try {
    $sql = 'SELECT idoriginal, titulodocumento, rutaarchivo FROM documentosvigentes WHERE idoriginal = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id_documento]);
    $documento = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$documento) {
        echo "El archivo no existe en el servidor.";
        exit;
    }

    // Registramos en los logs que el usuario también DESCARGÓ el archivo (Auditoría completa)
    $sqlLog = 'INSERT INTO logsconsultas (usuarioid, nombreusuario, rolusuario, iddocumento, accion) 
               VALUES (:usuarioid, :nombreusuario, :rolusuario, :iddocumento, :accion)';
    $stmtLog = $pdo->prepare($sqlLog);
    $stmtLog->execute([
        'usuarioid' => 99,
        'nombreusuario' => 'Rosalinda (Prueba)',
        'rolusuario' => 'Supervisor Planta',
        'iddocumento' => $id_documento,
        'accion' => 'Descargó el archivo ' . $documento['titulodocumento']
    ]);

    // Simulamos la descarga de un archivo de texto/PDF enviando encabezados HTTP nativos
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . $documento['rutaarchivo'] . '"');
    
    // Contenido simulado del PDF para la entrega de la escuela
    echo "%PDF-1.4 ... Contenido encriptado y protegido del manual ISO-" . $documento['idoriginal'] . " de la empresa.";
    exit;

} catch (PDOException $e) {
    echo "Error al procesar la descarga: " . $e->getMessage();
    exit;
}