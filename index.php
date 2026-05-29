<?php
require_once 'conexion.php';

$busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

try {
    if ($busqueda !== '') {
        $sql = 'SELECT idoriginal, titulodocumento, empresaid, fechaaprobacion, estado 
                FROM documentosvigentes 
                WHERE titulodocumento ILIKE :busqueda 
                ORDER BY estado ASC, idoriginal ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['busqueda' => '%' . $busqueda . '%']);
    } else {
        $sql = 'SELECT idoriginal, titulodocumento, empresaid, fechaaprobacion, estado 
                FROM documentosvigentes 
                ORDER BY estado ASC, idoriginal ASC';
        $stmt = $pdo->query($sql);
    }
    $documentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error en la consulta: " . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Control de Versiones y Distribución</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="contenedor">
    
    <div class="header-sistema">
        <div>
            <h1>Control de Versiones y Distribución</h1>
            <span style="color: #64748b; font-size: 14px;">Repositorio Documental - Destinado a: Alpha - Producción</span>
        </div>
    </div>

    <form method="GET" action="index.php" class="busqueda-container">
        <input type="text" name="buscar" class="input-buscar" placeholder="Buscar por nombre del archivo..." value="<?php echo htmlspecialchars($busqueda); ?>">
        <button type="submit" class="btn-azul"><i class="bi bi-search"></i> Buscar</button>
        <?php if ($busqueda !== ''): ?>
            <a href="index.php" class="btn-gris">Limpiar</a>
        <?php endif; ?>
    </form>

    <?php if (count($documentos) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th style="width: 10%;">CÓDIGO</th>
                    <th style="width: 40%;">NOMBRE DEL ARCHIVO</th>
                    <th style="width: 15%;">EMPRESA</th>
                    <th style="width: 15%;">ESTADO</th>
                    <th style="width: 20%;">ACCIONES DEL FILE-SERVER</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($documentos as $row): ?>
                    <tr>
                        <td><strong>ISO-<?php echo htmlspecialchars($row['idoriginal']); ?></strong></td>
                        <td>
                            <i class="bi bi-file-earmark-pdf-fill" style="color: #dc3545; font-size: 16px; margin-right: 5px;"></i> 
                            <?php echo htmlspecialchars($row['titulodocumento']); ?>.pdf
                        </td>
                        <td><?php echo ($row['empresaid'] == 1) ? 'Empresa 1' : 'Empresa 2'; ?></td>
                        <td>
                            <?php if (strtolower($row['estado']) === 'vigente'): ?>
                                <span class="badge badge-vigente">Vigente</span>
                            <?php else: ?>
                                <span class="badge badge-obsoleto">Obsoleto</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="acciones-grupo">
                                <a href="visor.php?id=<?php echo $row['idoriginal']; ?>" class="action-icon" title="Ver Documental">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="#" class="action-icon" title="Descargar">
                                    <i class="bi bi-download"></i>
                                </a>
                                <a href="#modalSugerencia-<?php echo $row['idoriginal']; ?>" class="action-icon" title="Editar / Sugerencia">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="#modalEmergencia-<?php echo $row['idoriginal']; ?>" class="action-icon" title="Emitir Emergencia Crítica" style="color: #dc3545; border-color: #fce8e6;">
                                    <i class="bi bi-exclamation-triangle"></i>
                                </a>
                            </div>
                        </td>
                    </tr>

                    <div id="modalEmergencia-<?php echo $row['idoriginal']; ?>" class="modal-overlay">
                        <div class="modal-box">
                            <a href="#" class="modal-close">&times;</a>
                            <div class="modal-header" style="color: #dc3545;">
                                <i class="bi bi-exclamation-triangle-fill"></i> Emergencia Crítica
                            </div>
                            <p style="font-size: 13px; color: #4b5563; margin-bottom: 5px;">
                                Documento: <strong>ISO-<?php echo $row['idoriginal']; ?> - <?php echo htmlspecialchars($row['titulodocumento']); ?></strong>
                            </p>
                            
                            <form action="procesar_emergencia.php" method="POST">
                                <input type="hidden" name="id_documento" value="<?php echo $row['idoriginal']; ?>">
                                <input type="hidden" name="tipo_reporte" value="emergencia">
                                <textarea class="textarea-emergencia" name="descripcion" placeholder="Escribe detalladamente el motivo de la emergencia o paro de línea aquí..." required></textarea>
                                <button type="submit" class="btn-transmitir" style="background-color: #dc3545;">Enviar Transmisión Crítica</button>
                            </form>
                        </div>
                    </div>

                    <div id="modalSugerencia-<?php echo $row['idoriginal']; ?>" class="modal-overlay">
                        <div class="modal-box">
                            <a href="#" class="modal-close">&times;</a>
                            <div class="modal-header" style="color: #ff9800;">
                                <i class="bi bi-pencil-square"></i> Sugerencia de Cambio
                            </div>
                            <p style="font-size: 13px; color: #4b5563; margin-bottom: 5px;">
                                Documento: <strong>ISO-<?php echo $row['idoriginal']; ?> - <?php echo htmlspecialchars($row['titulodocumento']); ?></strong>
                            </p>
                            
                            <form action="procesar_emergencia.php" method="POST">
                                <input type="hidden" name="id_documento" value="<?php echo $row['idoriginal']; ?>">
                                <input type="hidden" name="tipo_reporte" value="sugerencia">
                                <textarea class="textarea-emergencia" name="descripcion" placeholder="Escribe aquí las correcciones sugeridas para que las revise Odeth..." required></textarea>
                                <button type="submit" class="btn-transmitir" style="background-color: #ff9800;">Enviar Sugerencia</button>
                            </form>
                        </div>
                    </div>

                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align: center; color: #64748b; padding: 20px;">No se encontraron documentos vigentes coincidiendo con la búsqueda.</p>
    <?php endif; ?>
</div>

</body>
</html>