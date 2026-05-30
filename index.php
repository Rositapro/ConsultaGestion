<?php
// 1. INICIAR SESIÓN: Esto debe ir en la línea 1, antes de cualquier otra cosa
session_start();

// 2. FILTRO DE SEGURIDAD: Si no hay un usuario registrado en la sesión, lo mandamos al Login
if (!isset($_SESSION['nombreusuario'])) {
    header("Location: login.php");
    exit();
}

require 'conexion.php';

// Determinar la vista actual
$vista = isset($_GET['vista']) ? $_GET['vista'] : 'vigentes';
$estadoFiltro = ($vista === 'obsoletos') ? 'obsoleto' : 'vigente'; 

// Manejar el buscador
$busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

try {
    // Consulta SQL a la tabla documento
    $sql = "SELECT iddocumento, titulodocumento, codigo, version, rutaarchivo, fechapublicacion, estado 
            FROM documento 
            WHERE estado = :estado";
    
    if ($busqueda !== '') {
        $sql .= " AND titulodocumento ILIKE :busqueda";
    }
    
    $sql .= " ORDER BY iddocumento ASC";

    $stmt = $pdo->prepare($sql);
    
    $stmt->bindParam(':estado', $estadoFiltro);
    if ($busqueda !== '') {
        $termino = "%" . $busqueda . "%";
        $stmt->bindParam(':busqueda', $termino);
    }
    
    $stmt->execute();
    $documentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error en la consulta: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control de Versiones y Distribución</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>

<div class="contenedor">
    <div style="display: flex; justify-content: space-between; align-items: center; font-size: 14px; color: #5f6368; margin-bottom: 20px; background-color: #f8f9fa; padding: 10px 15px; border-radius: 8px;">
        <div>
            1. Dashboard / 2. Inicio
        </div>
        <div style="font-weight: bold; color: #1a73e8; display: flex; align-items: center; gap: 8px;">
            <i class="bi bi-person-circle" style="font-size: 18px;"></i>
            Usuario: <?php echo htmlspecialchars($_SESSION['nombreusuario']); ?>
        </div>
    </div>

    <h1>Control de Versiones y Distribución</h1>
    <p style="color: #5f6368; font-size: 16px; margin-bottom: 30px;">
        Repositorio Documental - Destinado a: Alpha - Procesos e Ingeniería
    </p>

    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f1f3f4; padding-bottom: 10px; margin-bottom: 20px;">
        
        <div class="pestañas" style="display: flex; gap: 20px; font-weight: bold; font-size: 16px;">
            <a href="?vista=vigentes" style="text-decoration: none; padding-bottom: 10px; color: <?= $vista === 'vigentes' ? '#1a73e8' : '#5f6368' ?>; border-bottom: <?= $vista === 'vigentes' ? '3px solid #1a73e8' : 'none' ?>;">
                Vigentes
            </a>
            <a href="?vista=obsoletos" style="text-decoration: none; padding-bottom: 10px; color: <?= $vista === 'obsoletos' ? '#1a73e8' : '#5f6368' ?>; border-bottom: <?= $vista === 'obsoletos' ? '3px solid #1a73e8' : 'none' ?>;">
                Historial Obsoletos
            </a>
        </div>

        <form action="index.php" method="GET" style="display: flex; gap: 10px;">
            <input type="hidden" name="vista" value="<?= htmlspecialchars($vista) ?>">
            <input type="text" name="buscar" placeholder="Buscar documento..." value="<?= htmlspecialchars($busqueda) ?>" style="padding: 8px 12px; border: 1px solid #dadce0; border-radius: 8px; outline: none;">
            <button type="submit" style="padding: 8px 16px; background-color: #1a73e8; color: white; border: none; border-radius: 8px; cursor: pointer;">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>

    <table style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="color: #5f6368; font-size: 12px; border-bottom: 1px solid #dadce0;">
                <th style="padding: 15px 10px;">CÓDIGO</th>
                <th style="padding: 15px 10px;">NOMBRE DEL ARCHIVO</th>
                <th style="padding: 15px 10px;">VERSIÓN</th>
                <th style="padding: 15px 10px;">ACCIONES</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($documentos) > 0): ?>
                <?php foreach ($documentos as $doc): ?>
                    <tr style="border-bottom: 1px solid #f1f3f4;">
                        <td style="padding: 15px 10px; color: #5f6368;">
                            <?= htmlspecialchars($doc['codigo']) ?>
                        </td>
                        <td style="padding: 15px 10px;">
                            <i class="bi bi-file-earmark-pdf-fill" style="color: #ea4335; font-size: 18px; margin-right: 8px;"></i>
                            <?= htmlspecialchars($doc['titulodocumento']) ?> 
                            <span style="font-size: 12px; color: #70757a; margin-left: 5px;">
                                <?= htmlspecialchars(basename($doc['rutaarchivo'])) ?>
                            </span>
                        </td>
                        <td style="padding: 15px 10px; color: #5f6368;">
                            v<?= htmlspecialchars($doc['version']) ?>
                        </td>
                        <td style="padding: 15px 10px; display: flex; gap: 8px;">
                            <a href="visor.php?id=<?= $doc['iddocumento'] ?>" style="color: #1a0dab; padding: 5px; text-decoration: none;" title="Ver Documento">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                            <a href="descargar.php?id=<?= $doc['iddocumento'] ?>" style="color: #1a0dab; padding: 5px; text-decoration: none;" title="Descargar PDF">
                                <i class="bi bi-download"></i>
                            </a>
                            <button onclick="abrirSugerencia(<?= $doc['iddocumento'] ?>)" style="background: none; border: 1px solid #dadce0; border-radius: 4px; cursor: pointer; padding: 5px;" title="Sugerencia de Cambio">
                                <i class="bi bi-pencil-fill"></i>
                            </button>
                            <button onclick="abrirEmergencia(<?= $doc['iddocumento'] ?>, '<?= htmlspecialchars($doc['titulodocumento']) ?>')" style="background: none; border: 1px solid #dadce0; border-radius: 4px; cursor: pointer; padding: 5px;" title="Emitir Emergencia Crítica">
                                <i class="bi bi-bell-fill"></i>
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 30px; color: #70757a;">
                        No se encontraron documentos en estado <?= htmlspecialchars($estadoFiltro) ?>.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div id="modalEmergencia" style="display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5);">
    <div style="background-color: #fff; margin: 15% auto; padding: 30px; border-radius: 12px; width: 40%; box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
        <h2 style="color: #ea4335; margin-top: 0;"><i class="bi bi-exclamation-triangle-fill"></i> Emitir Emergencia Crítica</h2>
        <p style="color: #5f6368;">Documento afectado: <strong id="nombreDocEmergencia" style="color: #202124;"></strong></p>
        
        <form action="api/emergencia.php" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
            <input type="hidden" name="idDocumento" id="idDocOculto">
            <textarea name="motivo" rows="5" placeholder="Describa a detalle el motivo de la emergencia o el error crítico encontrado..." style="padding: 15px; border-radius: 8px; border: 1px solid #dadce0; resize: vertical;" required></textarea>
            
            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" onclick="cerrarModal()" style="padding: 10px 20px; background-color: white; color: #5f6368; border: 1px solid #dadce0; border-radius: 8px; cursor: pointer;">Cancelar</button>
                <button type="submit" style="padding: 10px 20px; background-color: #ea4335; color: white; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">Enviar Transmisión</button>
            </div>
        </form>
    </div>
</div>

<script>
    function abrirEmergencia(id, nombre) {
        document.getElementById('modalEmergencia').style.display = 'block';
        document.getElementById('nombreDocEmergencia').innerText = nombre;
        document.getElementById('idDocOculto').value = id;
    }

    function cerrarModal() {
        document.getElementById('modalEmergencia').style.display = 'none';
    }

    function abrirSugerencia(id) {
        alert("En construcción: El módulo de sugerencia de edición se conectará con el endpoint de Odeth próximamente.");
    }

    window.onclick = function(event) {
        let modal = document.getElementById('modalEmergencia');
        if (event.target == modal) {
            cerrarModal();
        }
    }
</script>

</body>
</html>