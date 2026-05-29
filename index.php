<?php
// Incluimos la conexión que ya tienes lista
require_once 'conexion.php';

// 1. Lógica del buscador: Si el usuario escribió algo, lo guardamos en una variable
$busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

try {
    // 2. Si hay una búsqueda, filtramos por el título del documento; si no, traemos todo
    if ($busqueda !== '') {
        $sql = 'SELECT idoriginal, titulodocumento, empresaid, fechaaprobacion 
                FROM documentosvigentes 
                WHERE titulodocumento ILIKE :busqueda 
                ORDER BY idoriginal ASC';
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['busqueda' => '%' . $busqueda . '%']);
    } else {
        $sql = 'SELECT idoriginal, titulodocumento, empresaid, fechaaprobacion 
                FROM documentosvigentes 
                ORDER BY idoriginal ASC';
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
    <title>Gestión de Consultas - Rosalinda</title>
    <style>
        :root {
            --azul-google: #1a73e8;
            --azul-hover: #1557b0;
            --gris-claro: #f8f9fa;
            --blanco: #ffffff;
            --texto-principal: #202124;
            --verde-exito: #2ea44f;
        }

        body {
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background-color: var(--gris-claro);
            color: var(--texto-principal);
            margin: 0;
            padding: 40px;
        }

        .contenedor {
            max-width: 1000px;
            margin: 0 auto;
            background: var(--blanco);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 28px;
            text-align: center;
        }

        .bienvenida {
            color: #5f6368;
            font-size: 16px;
            margin-bottom: 30px;
        }

        /* --- Estilos del Buscador --- */
        .busqueda-container {
            display: flex;
            gap: 12px;
            margin-bottom: 30px;
        }

        input[type="text"] {
            flex: 1;
            padding: 12px 20px;
            border: 1px solid #dadce0;
            border-radius: 12px;
            font-size: 16px;
            transition: 0.3s;
        }

        input[type="text"]:focus {
            border-color: var(--azul-google);
            outline: none;
        }

        button, .btn-limpiar {
            padding: 12px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        button {
            background-color: var(--azul-google);
            color: white;
        }

        button:hover {
            background-color: var(--azul-hover);
        }

        .btn-limpiar {
            background-color: #f1f3f4;
            color: #3c4043;
        }

        .btn-limpiar:hover {
            background-color: #e8eaed;
        }

        /* --- Tabla Estilizada --- */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            text-align: left;
            padding: 15px;
            background-color: #2980b9;
            color: white;
            font-size: 15px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eaeded;
            font-size: 15px;
        }

        tr:nth-child(even) {
            background-color: #fcfcfc;
        }

        .btn-ver {
            background-color: var(--verde-exito);
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            display: inline-block;
        }

        .btn-ver:hover {
            opacity: 0.9;
        }

        .no-resultados {
            text-align: center;
            padding: 40px;
            color: #70757a;
            font-size: 16px;
        }

        .pie-pagina {
            text-align: center;
            margin-top: 40px;
            font-size: 12px;
            color: #9aa0a6;
        }
    </style>
</head>
<body>

<div class="contenedor">
    <h1>📄 Documentos Vigentes Disponibles</h1>
    <p class="bienvenida">Bienvenida al Sistema de Gestión Documental. A continuación se muestran los manuales aprobados:</p>

    <form method="GET" action="index.php" class="busqueda-container">
        <input type="text" name="buscar" placeholder="Buscar por título del documento..." value="<?php echo htmlspecialchars($busqueda); ?>">
        <button type="submit">Buscar</button>
        <?php if ($busqueda !== ''): ?>
            <a href="index.php" class="btn-limpiar">Limpiar filtro</a>
        <?php endif; ?>
    </form>

    <?php if (count($documentos) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th style="width: 8%;">ID</th>
                    <th style="width: 40%;">Título del Documento</th>
                    <th style="width: 15%;">Empresa</th>
                    <th style="width: 22%;">Fecha Aprobación</th>
                    <th style="width: 15%;">Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($documentos as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['idoriginal']); ?></td>
                        <td><?php echo htmlspecialchars($row['titulodocumento']); ?></td>
                        <td>
                            <?php echo ($row['empresaid'] == 1) ? 'Empresa 1' : 'Empresa 2'; ?>
                        </td>
                        <td>
                            <?php 
                                // Formato bonito de fecha
                                $fecha = new DateTime($row['fechaaprobacion']);
                                echo $fecha->format('d/m/Y H:i'); 
                            ?>
                        </td>
                        <td>
                            <a href="visor.php?id=<?php echo $row['idoriginal']; ?>" class="btn-ver">Ver Documento</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="no-resultados">
            No se encontraron documentos vigentes que coincidan con "<strong><?php echo htmlspecialchars($busqueda); ?></strong>".
        </div>
    <?php endif; ?>

    <div class="pie-pagina">
        Proyecto Integrador - Rosalinda | Materias: BD, Web y Virtualización
    </div>
</div>

</body>
</html>