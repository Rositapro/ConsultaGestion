-- =========================================================================
-- PROYECTO FINAL INTEGRADOR - MÓDULO DE CONSULTA Y REPORTES
-- Alumna: Rosalinda Cedillo Osornio
-- Materia: Taller de Base de Datos
-- Estándar: Todo en minúsculas para compatibilidad nativa con PostgreSQL
-- =========================================================================

-- 1. ELIMINACIÓN DE TABLAS EN CASO DE EXISTIR (Para reconstrucción limpia)
DROP TABLE IF EXISTS sugerenciasemergencias CASCADE;
DROP TABLE IF EXISTS logsconsultas CASCADE;
DROP TABLE IF EXISTS documento CASCADE;

-- 2. TABLA PRINCIPAL DE DOCUMENTOS (PascalCase para la Tabla)
CREATE TABLE Documento (
    iddocumento INT PRIMARY KEY,               -- El mismo ID único que te enviará Odeth desde .NET
    titulodocumento VARCHAR(150) NOT NULL,     -- camelCase para los atributos
    codigo VARCHAR(50) NOT NULL,
    version INT NOT NULL,
    rutaarchivo VARCHAR(255) NOT NULL,
    fechapublicacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    empresaid INT NOT NULL,                    -- Mapeo Multi-empresa (1 = Automotriz, 2 = Farmacéutica)
    estado VARCHAR(20) DEFAULT 'Vigente'       -- Control Clave: 'Vigente' u 'Obsoleto'
);

-- 3. TABLA DE AUDITORÍA Y TRAZABILIDAD (Logs de Consulta)
CREATE TABLE LogsConsultas (
    idlog SERIAL PRIMARY KEY,
    iddocumento INT NOT NULL,
    nombreusuario VARCHAR(100) DEFAULT 'Rosalinda (Prueba)',
    rolusuario VARCHAR(50) DEFAULT 'Operario Planta',
    fechaconsulta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    accion VARCHAR(50) DEFAULT 'Consultar',    -- 'Consultar' o 'Descargar'
    FOREIGN KEY (iddocumento) REFERENCES Documento(iddocumento) ON DELETE CASCADE
);

-- 4. TABLA DE SUGERENCIAS Y EMERGENCIAS CRÍTICAS (Ventana Flotante / Modal)
CREATE TABLE SugerenciasEmergencias (
    idsugerencia SERIAL PRIMARY KEY,
    iddocumento INT NOT NULL,
    tiporeporte VARCHAR(30) NOT NULL,          -- 'Sugerencia de Cambio' o 'Emergencia Crítica'
    comentario TEXT NOT NULL,
    nombreusuario VARCHAR(100) DEFAULT 'Rosalinda (Prueba)',
    fechaenvio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (iddocumento) REFERENCES Documento(iddocumento) ON DELETE CASCADE
);

-- =========================================================================
-- REGISTROS SEMILLA (Datos de prueba para visualizar Vigentes y Obsoletos)
-- =========================================================================

INSERT INTO Documento (iddocumento, titulodocumento, codigo, version, rutaarchivo, empresaid, estado) VALUES
(101, 'Manual de Identidad Institucional', 'ISO-9000-IDE', 2, 'archivos/manual_identidad_v2.pdf', 1, 'Vigente'),
(102, 'Bitácora de Mantenimiento Preventivo', 'ISO-14001-MAN', 1, 'archivos/bitacora_manto_v1.pdf', 1, 'Vigente'),
(103, 'Programa de Capacitación Ambiental', 'ISO-14001-CAP', 1, 'archivos/capacitacion_v1.pdf', 1, 'Vigente'),
(104, 'Plan de Gestión Ambiental', 'ISO-14001-AMB', 3, 'archivos/gestion_ambiental_v3.pdf', 2, 'Vigente'),
(105, 'Política de Seguridad de la Información', 'ISO-9000-SEG', 1, 'archivos/seguridad_info_v1.pdf', 2, 'Vigente'),
-- Documentos que ya pasaron a la historia (Historial de Obsoletos)
(201, 'Manual de Identidad Institucional (Obsoleto)', 'ISO-9000-IDE', 1, 'archivos/manual_identidad_v1.pdf', 1, 'Obsoleto'),
(202, 'Plan de Gestión Ambiental (Archivo Viejo)', 'ISO-14001-AMB', 2, 'archivos/gestion_ambiental_v2.pdf', 2, 'Obsoleto'),
(203, 'Plan de Gestión Ambiental (Histórico)', 'ISO-14001-AMB', 1, 'archivos/gestion_ambiental_v1.pdf', 2, 'Obsoleto');