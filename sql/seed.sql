
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

INSERT INTO `miembros` (`id_miembro`, `nombre`) VALUES (1,'Julián Peña-Castañeda'),(2,'Ana María O\'Connor'),(3,'Estudio <b>Nova</b> & Cía.'),(4,'Ñandú Labs S.A.'),(5,'Valeria Ortega-Quiñones');

INSERT INTO `tipos_espacio` (`id_tipo`, `nombre`) VALUES (3,'Puesto flexible'),(1,'Sala de reuniones'),(2,'Terraza');

INSERT INTO `espacios` (`id_espacio`, `nombre`, `id_tipo`) VALUES (1,'Sala Cobre',1),(2,'Terraza Aurora',2),(3,'Puesto Flex 07',3);

INSERT INTO `reservas` (`id_reserva`, `codigo`, `id_miembro`, `id_espacio`, `fecha`, `inicio`, `fin`, `estado`, `tipo_uso`) VALUES (1,'CS-8801',1,1,'2026-12-01','09:00:00','10:00:00','confirmada','reunión'),(2,'CS-8802',2,1,'2026-12-01','10:00:00','11:00:00','confirmada','reunión'),(3,'CS-8803',3,2,'2026-12-03','15:00:00','19:00:00','pendiente','evento'),(4,'CS-8804',4,3,'2026-12-02','08:00:00','17:00:00','check-in','trabajo individual'),(5,'CS-8805',5,1,'2026-12-01','13:00:00','14:00:00','cancelada','reunión');
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


INSERT INTO roles (id_rol,nombre) VALUES (1,'miembro'),(2,'recepcion'),(3,'administrador');
INSERT INTO reglas_reserva (id,apertura,cierre,bloque_minutos,max_minutos_dia,ultimo_codigo,limpieza_minutos) VALUES (1,'08:00','20:00',60,240,8805,60);
UPDATE espacios SET capacidad=10 WHERE nombre='Sala Cobre';
UPDATE espacios SET capacidad=20 WHERE nombre='Terraza Aurora';
INSERT INTO usuarios(usuario,correo,clave_hash,id_rol,id_miembro) VALUES ('julian.demo','julian.demo@cospace.test','$2y$12$F9EXEPGqq9Od6gd6thJxce0m.1x7qhrFjj5cyMDX9RUqY/dd7KJVG',1,1);
INSERT INTO usuarios(usuario,correo,clave_hash,id_rol,id_miembro) VALUES ('recepcion.demo','recepcion.demo@cospace.test','$2y$12$6K5al5gfyLrqMHCN2pnvgOzHth7MVSSy8rtxzyjOFo1hwLiBXqSem',2,NULL);
INSERT INTO usuarios(usuario,correo,clave_hash,id_rol,id_miembro) VALUES ('admin.demo','admin.demo@cospace.test','$2y$12$izKOxIMYD1u4U/gwBTXyn.i/O/OoNY8BIR73vHH/OI7RPpFEXC3te',3,NULL);
