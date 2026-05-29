-- 1. LIMPIEZA DE TABLAS VIEJAS (Por si acaso)
DROP TABLE IF EXISTS sugerenciasemergencias CASCADE;
DROP TABLE IF EXISTS logsconsultas CASCADE;
DROP TABLE IF EXISTS documentosvigentes CASCADE;

-- 2. TABLA DE DOCUMENTOS (Con la nueva columna "estado")
CREATE TABLE documentosvigentes (
    idoriginal INT PRIMARY KEY,
    titulodocumento VARCHAR(255) NOT NULL,
    empresaid INT NOT NULL,
    fechaaprobacion TIMESTAMP NOT NULL,
    rutaarchivo VARCHAR(255),
    estado VARCHAR(20) DEFAULT 'vigente' -- <-- Aquí guardaremos si es 'vigente' o 'obsoleto'
);

-- 3. TABLA DE LOGS / AUDITORÍA (Para registrar quién entra y qué ve)
CREATE TABLE logsconsultas (
    idlog SERIAL PRIMARY KEY,
    usuarioid INT NOT NULL,          -- El ID real que nos mandará Odeth en el login
    nombreusuario VARCHAR(100),      -- Nombre del empleado
    rolusuario VARCHAR(50),          -- Rol de producción, calidad, etc.
    iddocumento INT REFERENCES documentosvigentes(idoriginal),
    fechaacceso TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    accion VARCHAR(100) DEFAULT 'consultó documento'
);

-- 4. NUEVA TABLA: SUGERENCIAS Y EMERGENCIAS CRÍTICAS (Para tu ventana flotante)
CREATE TABLE sugerenciasemergencias (
    idsugerencia SERIAL PRIMARY KEY,
    iddocumento INT REFERENCES documentosvigentes(idoriginal),
    usuarioid INT NOT NULL,
    nombreusuario VARCHAR(100),
    descripcion TEXT NOT NULL,       -- Aquí se guarda lo que escriban en el cuadro de texto
    fechaenvio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tipo VARCHAR(30) DEFAULT 'emergencia crítica'
);

-- 5. DATOS DE PRUEBA (Para que tu tabla no aparezca vacía al iniciar)
INSERT INTO documentosvigentes (idoriginal, titulodocumento, empresaid, fechaaprobacion, rutaarchivo, estado) VALUES
(101, 'manual de operacion planta a', 1, '2026-05-12 19:02:00', 'manual_planta_a.pdf', 'vigente'),
(102, 'guia de higiene y seguridad', 2, '2026-05-12 19:02:00', 'guia_higiene.pdf', 'vigente');