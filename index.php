<?php
// Incluimos la conexión que ya configuramos
require_once 'conexion.php';

// Consulta a la base de datos (todo en minúsculas)
$query = "SELECT idoriginal, titulodocumento, rutaarchivo, empresaid, fechaaprobacion FROM documentosvigentes";
$stmt = $pdo->prepare($query);
$stmt->execute();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Consultas - Rosalinda</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #2c3e50; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #2980b9; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .btn-ver { background-color: #27ae60; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .btn-ver:hover { background-color: #219150; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #7f8c8d; }
    </style>
</head>
<body>

<div class="container">
    <h1>📄 Documentos Vigentes Disponibles</h1>
    <p>Bienvenida al Sistema de Gestión Documental. A continuación se muestran los manuales aprobados:</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título del Documento</th>
                <th>Empresa</th>
                <th>Fecha Aprobación</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['idoriginal']); ?></td>
                    <td><?php echo htmlspecialchars($row['titulodocumento']); ?></td>
                    <td>Empresa <?php echo htmlspecialchars($row['empresaid']); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($row['fechaaprobacion'])); ?></td>
                    <td>
                        <a href="visor.php?id=<?php echo $row['idoriginal']; ?>" class="btn-ver">Ver Documento</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="footer">
        Proyecto Integrador - Rosalinda | Materias: BD, Web y Virtualización
    </div>
</div>

</body>
</html>