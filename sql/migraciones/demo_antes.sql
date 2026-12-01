-- Preparación de la demostración. Ejecutar solo en una base vacía de práctica.
CREATE TABLE reservas (
    id_reserva INT AUTO_INCREMENT PRIMARY KEY,
    codigo CHAR(7) NOT NULL UNIQUE,
    fecha DATE NOT NULL,
    inicio TIME NOT NULL,
    fin TIME NOT NULL,
    estado ENUM('confirmada','cancelada') NOT NULL DEFAULT 'confirmada'
);
INSERT INTO reservas (codigo, fecha, inicio, fin) VALUES
    ('CS-8801','2026-12-01','09:00','10:00'),
    ('CS-8802','2026-12-01','10:00','11:00'),
    ('CS-8803','2026-12-03','15:00','19:00'),
    ('CS-8804','2026-12-02','08:00','17:00'),
    ('CS-8805','2026-12-01','13:00','14:00');
