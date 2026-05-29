<?php
// Incluimos la conexión a la base de datos
include 'conexion.php';

// Capturamos el filtro de la URL. Si no viene ninguno por defecto mostramos los 'Vigente'
$filtroEstado = isset($_GET['estado']) ? $_GET['estado'] : 'Vigente';

// Validamos que solo entren estados válidos por seguridad
if ($filtroEstado !== 'Vigente' && $filtroEstado !== 'Obsoleto') {
    $filtroEstado = 'Vigente';
}

// Preparamos la consulta SQL filtrando por el estado seleccionado
// Usamos PascalCase para la tabla y camelCase para los campos según las reglas de tu profe
$sql = "SELECT idDocumento, titulo, codigo, version, fechaPublicacion, estado FROM Documento WHERE estado = :estado ORDER BY titulo ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute(['estado' => $filtroEstado]);
$documentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Gestión Documental - Módulo de Consulta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand { font-weight: bold; }
        .card { box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><i class="bi bi-shield-lock-fill me-2"></i>Gestión Documental Industria 4.0</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="row mb-3">
        <div class="col-md-6">
            <h2>Módulo de Consulta de Documentos</h2>
            <p class="text-muted">Mostrando actualmente: <strong>Doc. <?php echo $filtroEstado; ?>s</strong></p>
        </div>
        <div class="col-md-6 text-end align-self-center">
            <div class="btn-group" role="group" aria-label="Filtros de estado">
                <a href="index.php?estado=Vigente" class="btn <?php echo $filtroEstado == 'Vigente' ? 'btn-primary' : 'btn-outline-primary'; ?>">
                    <i class="bi bi-check-circle-fill me-1"></i> Ver Vigentes
                </a>
                <a href="index.php?estado=Obsoleto" class="btn <?php echo $filtroEstado == 'Obsoleto' ? 'btn-danger' : 'btn-outline-danger'; ?>">
                    <i class="bi bi-archive-fill me-1"></i> Historial Obsoletos
                </a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Código</th>
                        <th>Título del Documento</th>
                        <th>Versión</th>
                        <th>Fecha Publicación</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($documentos) > 0): ?>
                        <?php foreach ($documentos as $doc): ?>
                            <tr>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($doc['codigo']); ?></span></td>
                                <td><strong><?php echo htmlspecialchars($doc['titulo']); ?></strong></td>
                                <td>v<?php echo htmlspecialchars($doc['version']); ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($doc['fechaPublicacion'])); ?></td>
                                <td>
                                    <span class="badge <?php echo $doc['estado'] == 'Vigente' ? 'bg-success' : 'bg-danger'; ?>">
                                        <?php echo $doc['estado']; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="visor.php?id=<?php echo $doc['iddocumento']; ?>" class="btn btn-sm btn-outline-dark me-1" title="Visualizar">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <a href="descargar.php?id=<?php echo $doc['iddocumento']; ?>" class="btn btn-sm btn-outline-primary" title="Descargar">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-folder-x display-4 d-block mb-2"></i>
                                No hay documentos registrados como <?php echo strtolower($filtroEstado); ?>s.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer class="text-center py-4 text-muted mt-5 bg-white border-top">
    <small>Equipo: Rosalinda, Odeth y Carlos &copy; 2026</small>
</footer>

</body>
</html>