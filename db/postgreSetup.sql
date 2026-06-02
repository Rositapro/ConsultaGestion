-- 1. ELIMINACIÓN DE TABLAS (Orden estricto por dependencias)
DROP TABLE IF EXISTS logsconsultas CASCADE;
DROP TABLE IF EXISTS sugerenciasemergencias CASCADE;
DROP TABLE IF EXISTS documento CASCADE;
DROP TABLE IF EXISTS iso CASCADE;
DROP TABLE IF EXISTS empresa CASCADE;

-- 2. TABLA DE EMPRESAS (La base de tu multi-tenencia)
CREATE TABLE empresa (
    empresaid SERIAL PRIMARY KEY,
    nombreempresa VARCHAR(100) NOT NULL
);

-- 3. TABLA DE ISOs
CREATE TABLE iso (
    idiso SERIAL PRIMARY KEY,
    nombreiso VARCHAR(50) NOT NULL,
    descripcion TEXT
);

-- 4. TABLA DE DOCUMENTOS (Relacionada con empresa e iso)
CREATE TABLE documento (
    iddocumento SERIAL PRIMARY KEY,
    titulodocumento VARCHAR(150) NOT NULL,
    codigo VARCHAR(50) NOT NULL,
    version INT NOT NULL,
    rutaarchivo VARCHAR(255) NOT NULL,
    empresaid INT NOT NULL REFERENCES empresa(empresaid),
    idiso INT NOT NULL REFERENCES iso(idiso),
    estado VARCHAR(20) DEFAULT 'vigente'
);

-- 5. INSERTAR DATOS INICIALES
-- Insertamos las empresas
INSERT INTO empresa (nombreempresa) VALUES ('Empresa A'), ('Empresa B');

-- Insertamos las ISOs
INSERT INTO iso (nombreiso, descripcion) VALUES 
('ISO-9001', 'Gestión de Calidad'),
('ISO-14001', 'Gestión Ambiental'),
('ISO-27001', 'Seguridad de la Información');

-- Insertamos documentos
INSERT INTO documento (titulodocumento, codigo, version, rutaarchivo, empresaid, idiso, estado) VALUES 
('Manual de Calidad', 'ISO-9001-01', 1, 'archivos/manual.pdf', 1, 1, 'vigente'),
('Política Ambiental', 'ISO-14001-01', 1, 'archivos/ambiental.pdf', 1, 2, 'vigente'),
('Plan de Seguridad', 'ISO-27001-01', 1, 'archivos/seguridad.pdf', 2, 3, 'vigente');