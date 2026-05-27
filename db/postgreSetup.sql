-- Creación de la Tabla de Documentos
CREATE TABLE IF NOT EXISTS documentosvigentes (
    idoriginal INT PRIMARY KEY,
    titulodocumento VARCHAR(200) NOT NULL,
    rutaarchivo VARCHAR(500) NOT NULL,
    empresaid INT NOT NULL,
    fechaaprobacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Creación de la Tabla de Auditoría
CREATE TABLE IF NOT EXISTS logsconsultas (
    idlog SERIAL PRIMARY KEY,
    iddocumento INT,
    usuarioconsulta VARCHAR(100),
    fechaconsulta TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_documento FOREIGN KEY (iddocumento) 
        REFERENCES documentosvigentes(idoriginal) ON DELETE CASCADE
);

-- Datos de Prueba
INSERT INTO documentosvigentes (idoriginal, titulodocumento, rutaarchivo, empresaid)
VALUES 
(101, 'manual de operacion planta a', 'archivos/manual_planta_a.pdf', 1),
(102, 'guia de higiene y seguridad', 'archivos/guia_seguridad.pdf', 2);