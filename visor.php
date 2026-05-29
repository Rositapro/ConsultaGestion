<?php
require_once 'conexion.php';

// Verificamos si viene el ID del documento por la URL
$id_documento = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_documento <= 0) {
    echo "Código de documento no válido.";
    exit;
}

try {
    // 1. Buscamos el documento en la base de datos para ver si existe
    $sqlDoc = 'SELECT idoriginal, titulodocumento, rutaarchivo, estado 
               FROM documentosvigentes 
               WHERE idoriginal = :id';
    $stmtDoc = $pdo->prepare($sqlDoc);
    $stmtDoc->execute(['id' => $id_documento]);
    $documento = $stmtDoc->fetch(PDO::FETCH_ASSOC);

    if (!$documento) {
        echo "El documento solicitado no existe en el File-Server.";
        exit;
    }

    // 2. ¡CORRECCIÓN DEL ERROR!: Insertamos en la bitácora con las columnas NUEVAS de la Actividad 2
    // Usamos datos temporales en lo que hacemos el Login real en la Actividad 6
    $sqlLog = 'INSERT INTO logsconsultas (usuarioid, nombreusuario, rolusuario, iddocumento, accion) 
               VALUES (:usuarioid, :nombreusuario, :rolusuario, :iddocumento, :accion)';
    $stmtLog = $pdo->prepare($sqlLog);
    $stmtLog->execute([
        'usuarioid' => 99, // ID simulado
        'nombreusuario' => 'Rosalinda (Prueba)', // Nombre simulado
        'rolusuario' => 'Supervisor Planta', // Rol simulado
        'iddocumento' => $id_documento,
        'accion' => 'Visualizó documento ' . $documento['titulodocumento']
    ]);

} catch (PDOException $e) {
    echo "<h1>Error en el Visor de Auditoría</h1>";
    echo "Hubo un problema al registrar la trazabilidad: " . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Visor Seguro - ISO-<?php echo $documento['idoriginal']; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/estilos.css">
    <style>
        .box-visor {
            text-align: center;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            margin-top: 20px;
        }
        .pdf-mock {
            width: 100%;
            height: 450px;
            background-color: #525659;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 18px;
        }
    </style>
</head>
<body>

<div class="contenedor">
    <div class="header-sistema">
        <div>
            <h1><i class="bi bi-file-earmark-pdf" style="color: #dc3545;"></i> Visor de Documentación Segura</h1>
            <span style="color: #64748b; font-size: 14px;">Trazabilidad de Auditoría Activa - Registrando Acceso</span>
        </div>
        <a href="index.php" class="btn-gris"><i class="bi bi-arrow-left"></i> Regresar al Tablero</a>
    </div>

    <div class="box-visor">
        <h2><?php echo htmlspecialchars(strtoupper($documento['titulodocumento'])); ?></h2>
        <p style="color: #4b5563;">Código de Control del Sistema: <strong>ISO-<?php echo $documento['idoriginal']; ?></strong> | Estado: <span class="badge badge-vigente"><?php echo htmlspecialchars($documento['estado']); ?></span></p>
        
        <div class="pdf-mock">
            <i class="bi bi-file-pdf" style="font-size: 70px; color: #ff5722; margin-bottom: 15px;"></i>
            <span>[ Renderizado Protegido del Archivo: <?php echo htmlspecialchars($documento['rutaarchivo']); ?> ]</span>
            <small style="color: #bdc3c7; font-size: 12px; margin-top: 10px;">Tu dirección local e ID de empleado han sido grabados en el esquema 'logsconsultas'.</small>
        </div>
    </div>
</div>

</body>
</html>