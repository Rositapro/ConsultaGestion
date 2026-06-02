<?php
// index.php
require_once 'conexion.php'; 

// 1. Simulamos que el usuario logueado pertenece a la Empresa con ID 1
$empresaid = 1; 

// 2. Obtener filtros de la URL (si el usuario seleccionó algo en el buscador)
$idiso = isset($_GET['idiso']) ? $_GET['idiso'] : '';
$estado = isset($_GET['estado']) ? $_GET['estado'] : '';

// 3. Consulta SQL con JOIN a la tabla 'iso'
// Filtramos siempre por empresaid para mantener la seguridad multi-tenencia
$sql = "SELECT d.iddocumento, d.titulodocumento, d.codigo, d.version, i.nombreiso, d.estado 
        FROM documento d
        JOIN iso i ON d.idiso = i.idiso
        WHERE d.empresaid = $empresaid";

// 4. Agregar filtros dinámicos a la consulta
if (!empty($idiso)) {
    $sql .= " AND d.idiso = " . intval($idiso);
}
if (!empty($estado)) {
    $sql .= " AND d.estado = '" . pg_escape_string($estado) . "'";
}

$resultado = pg_query($conexion, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión Documental</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">
    <h2 class="mb-4">Documentos de la Empresa</h2>

    <form method="GET" class="row g-3 mb-4 align-items-center">
        <div class="col-auto">
            <select name="idiso" class="form-select">
                <option value="">-- Filtrar por ISO --</option>
                <option value="1" <?php if($idiso == '1') echo 'selected'; ?>>ISO-9001</option>
                <option value="2" <?php if($idiso == '2') echo 'selected'; ?>>ISO-14001</option>
                <option value="3" <?php if($idiso == '3') echo 'selected'; ?>>ISO-27001</option>
            </select>
        </div>
        <div class="col-auto">
            <select name="estado" class="form-select">
                <option value="">-- Estado --</option>
                <option value="vigente" <?php if($estado == 'vigente') echo 'selected'; ?>>Vigente</option>
                <option value="obsoleto" <?php if($estado == 'obsoleto') echo 'selected'; ?>>Obsoleto</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Buscar</button>
            <a href="index.php" class="btn btn-secondary">Limpiar</a>
        </div>
    </form>

    <table class="table table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Código</th>
                <th>Título</th>
                <th>Versión</th>
                <th>ISO</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($fila = pg_fetch_assoc($resultado)): ?>
            <tr>
                <td><?php echo htmlspecialchars($fila['codigo']); ?></td>
                <td><?php echo htmlspecialchars($fila['titulodocumento']); ?></td>
                <td><?php echo htmlspecialchars($fila['version']); ?></td>
                <td><?php echo htmlspecialchars($fila['nombreiso']); ?></td>
                <td>
                    <span class="badge <?php echo ($fila['estado'] == 'vigente') ? 'bg-success' : 'bg-danger'; ?>">
                        <?php echo ucfirst($fila['estado']); ?>
                    </span>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>