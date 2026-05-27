<?php
// 1. Incluimos la conexión (Asegúrate de que el archivo se llame conexion.php)
require_once 'conexion.php';

// 2. Obtenemos el ID del documento desde la URL
$idDocumento = isset($_GET['id']) ? $_GET['id'] : null;

if ($idDocumento) {
    try {
        // 3. Registramos la consulta en la tabla de auditoría (logs)
        // Usamos $pdo porque es el nombre estándar en tu archivo de conexión
        $usuarioSimulado = "Rosalinda Cedillo"; 
        $sqlLog = "INSERT INTO logsconsultas (iddocumento, usuarioconsulta) VALUES (:id, :usuario)";
        $stmtLog = $pdo->prepare($sqlLog);
        $stmtLog->execute(['id' => $idDocumento, 'usuario' => $usuarioSimulado]);

        // 4. Buscamos los datos del documento para mostrarlo
        $sqlDoc = "SELECT titulodocumento, rutaarchivo FROM documentosvigentes WHERE idoriginal = :id";
        $stmtDoc = $pdo->prepare($sqlDoc);
        $stmtDoc->execute(['id' => $idDocumento]);
        $documento = $stmtDoc->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        die("Error en el visor: " . $e->getMessage());
    }
} else {
    die("No se especificó un documento para visualizar.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Visor de Documentos - Rosalinda</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f7f6; padding: 40px; text-align: center; }
        .visor-container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); display: inline-block; }
        .btn-volver { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>

<div class="visor-container">
    <?php if ($documento): ?>
        <h1>📄 Visualizando: <?php echo htmlspecialchars($documento['titulodocumento']); ?></h1>
        <p>Este acceso ha sido registrado en la bitácora de auditoría.</p>
        <hr>
        <div style="padding: 50px; background: #eee; border: 2px dashed #ccc;">
            Simulación de visor PDF para: <br>
            <strong><?php echo htmlspecialchars($documento['rutaarchivo']); ?></strong>
        </div>
    <?php else: ?>
        <p>El documento solicitado no existe.</p>
    <?php endif; ?>

    <br>
    <a href="index.php" class="btn-volver">← Volver a la lista</a>
</div>

</body>
</html>