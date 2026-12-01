-- Aplicar una vez a la versión de reservas anterior a tipo_uso.
-- La instalación nueva con schema.sql ya incluye este cambio.
ALTER TABLE reservas
    ADD COLUMN tipo_uso ENUM('reunión', 'trabajo individual', 'evento')
    NOT NULL DEFAULT 'reunión';

-- Evidencia del valor asignado a las filas que ya existían.
SELECT tipo_uso, COUNT(*) AS reservas_tras_alter
FROM reservas GROUP BY tipo_uso;

-- Clasificación acordada para los dos ejemplos que cambian de uso.
UPDATE reservas
SET tipo_uso = CASE codigo
    WHEN 'CS-8803' THEN 'evento'
    WHEN 'CS-8804' THEN 'trabajo individual'
END
WHERE codigo IN ('CS-8803', 'CS-8804') AND tipo_uso = 'reunión';
