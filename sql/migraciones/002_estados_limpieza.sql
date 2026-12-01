-- Aplicar una vez a una base cospace creada antes de este cambio.
-- La instalación nueva con schema.sql y seed.sql ya lo incluye.

-- 1) Estados de los registros semilla del docente: pendiente y check-in realizado.
ALTER TABLE reservas
    MODIFY estado ENUM('pendiente','confirmada','check-in','cancelada') NOT NULL DEFAULT 'confirmada';

UPDATE reservas SET estado = CASE codigo
    WHEN 'CS-8803' THEN 'pendiente'
    WHEN 'CS-8804' THEN 'check-in'
    WHEN 'CS-8805' THEN 'cancelada'
END
WHERE codigo IN ('CS-8803','CS-8804','CS-8805');

-- 2) Cambio del Hito 2: bloque libre para limpieza entre reservas de la misma sala (minutos, configurable).
ALTER TABLE reglas_reserva
    ADD COLUMN limpieza_minutos INT NOT NULL DEFAULT 60,
    ADD CONSTRAINT reglas_reserva_chk_3 CHECK (limpieza_minutos >= 0);

-- Después de esta migración, volver a cargar sql/procedimientos.sql (DROP de los cuatro procedimientos antes).
SELECT codigo, estado FROM reservas ORDER BY codigo;
