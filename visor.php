<?php
session_start();
require 'conexion.php';

// 1. Validar que el ID del documento exista en la URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: ID de documento no especificado.");
}

$idDocumento = intval($_GET['id']);

try {
    // 2. Consulta corregida apuntando a la tabla 'documento'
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
    $titulo = $documento['titulodocumento'];

    // 3. REGISTRO DE AUDITORÍA: Insertar el log de visualización en 'logsconsultas'
    $sqlLog = "INSERT INTO logsconsultas (iddocumento, nombreusuario, rolusuario, accion) 
               VALUES (:id, 'Rosalinda (Prueba)', 'Operario Planta', 'consultar')";
    $stmtLog = $pdo->prepare($sqlLog);
    $stmtLog->bindParam(':id', $idDocumento, PDO::PARAM_INT);
    $stmtLog->execute();

} catch (PDOException $e) {
    die("Error en el Visor de Auditoría. Hubo un problema al registrar la trazabilidad: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visor de Documento - <?= htmlspecialchars($titulo) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        /* Estilos oscuros profesionales para el visor de PDFs */
        body { 
            margin: 0; 
            padding: 0; 
            background-color: #525659; /* Gris oscuro tipo Chrome */
            height: 100vh; 
            display: flex; 
            flex-direction: column; 
            font-family: Arial, sans-serif;
        }
        .header-visor { 
            background-color: #323639; 
            color: white; 
            padding: 10px 20px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 2px 5px rgba(0,0,0,0.5); 
        }
        .header-visor a { 
            color: white; 
            text-decoration: none; 
            font-size: 20px; 
            padding: 5px 10px;
        }
        .header-visor a:hover {
            background-color: #444;
            border-radius: 50%;
        }
        .header-visor h2 { 
            margin: 0; 
            font-size: 16px; 
            font-weight: normal; 
        }
        iframe { 
            flex-grow: 1; 
            border: none; 
            width: 100%; 
        }
        .error-msj {
            color: white;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <div class="header-visor">
        <a href="index.php" title="Volver al Repositorio"><i class="bi bi-arrow-left"></i></a>
        <h2><?= htmlspecialchars($titulo) ?></h2>
        <a href="descargar.php?id=<?= $idDocumento ?>" title="Descargar Documento"><i class="bi bi-download"></i></a>
    </div>
    
    <?php if (file_exists($rutaCompleta)): ?>
        <iframe src="<?= htmlspecialchars($rutaCompleta) ?>"></iframe>
    <?php else: ?>
        <div class="error-msj">
            <h3><i class="bi bi-file-earmark-x" style="font-size: 2rem; color: #ea4335;"></i><br>Error: Archivo no encontrado</h3>
            <p>El archivo físico no se encuentra en la ruta: <strong><?= htmlspecialchars($rutaCompleta) ?></strong></p>
            <p>Asegúrate de que tus PDFs existan dentro de la carpeta 'archivos'.</p>
        </div>
    <?php endif; ?>

</body>
</html>