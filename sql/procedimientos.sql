DELIMITER //
CREATE PROCEDURE sp_crear_reserva(IN actor VARCHAR(80), IN miembro INT, IN espacio INT, IN dia DATE, IN desde TIME, IN hasta TIME, IN uso VARCHAR(32), IN cantidad INT, IN observacion VARCHAR(200))
BEGIN
 DECLARE siguiente, usuario_id, titular, capacidad_max, bloque, limite, minutos, usados, limpieza INT;
 DECLARE abre, cierra TIME;
 DECLARE rol, categoria VARCHAR(50);
 DECLARE codigo_nuevo CHAR(7);
 DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
 START TRANSACTION;
 SELECT ultimo_codigo+1, apertura,cierre,bloque_minutos,max_minutos_dia,limpieza_minutos INTO siguiente,abre,cierra,bloque,limite,limpieza FROM reglas_reserva WHERE id=1 FOR UPDATE;
 SELECT u.id_usuario,u.id_miembro,r.nombre INTO usuario_id,titular,rol FROM usuarios u JOIN roles r USING(id_rol) WHERE u.usuario=actor;
 IF usuario_id IS NULL OR rol NOT IN ('administrador','recepcion','miembro') OR (rol='miembro' AND NOT (titular <=> miembro)) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Acceso denegado.'; END IF;
 SELECT e.capacidad,t.nombre INTO capacidad_max,categoria FROM espacios e JOIN tipos_espacio t USING(id_tipo) WHERE e.id_espacio=espacio;
 SET minutos=TIMESTAMPDIFF(MINUTE,TIMESTAMP(dia,desde),TIMESTAMP(dia,hasta));
 IF capacidad_max IS NULL OR cantidad NOT BETWEEN 1 AND capacidad_max OR minutos<=0 OR dia>CURRENT_DATE+INTERVAL 90 DAY OR TIMESTAMP(dia,desde)<=NOW() OR uso NOT IN ('reunión','trabajo individual','evento') THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Revisa la capacidad, el uso, la fecha y el horario.'; END IF;
 IF categoria='Sala de reuniones' THEN
 SELECT COALESCE(SUM(TIMESTAMPDIFF(MINUTE,TIMESTAMP(fecha,inicio),TIMESTAMP(fecha,fin))),0) INTO usados FROM reservas JOIN espacios USING(id_espacio) JOIN tipos_espacio t USING(id_tipo) WHERE id_miembro=miembro AND fecha=dia AND estado<>'cancelada' AND t.nombre=categoria;
 IF desde<abre OR hasta>cierra OR MOD(TIME_TO_SEC(TIMEDIFF(desde,abre)),bloque*60)<>0 OR MOD(minutos,bloque)<>0 OR usados+minutos>limite THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='El horario supera las reglas de la sala.'; END IF;
 END IF;
 IF EXISTS(SELECT 1 FROM reservas WHERE id_espacio=espacio AND fecha=dia AND estado<>'cancelada' AND inicio<hasta AND fin>desde) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='El espacio ya está reservado en ese horario.'; END IF;
 -- Cambio del Hito 2: entre dos reservas de la misma sala debe quedar un bloque libre para limpieza.
 IF categoria='Sala de reuniones' AND limpieza>0 AND EXISTS(SELECT 1 FROM reservas WHERE id_espacio=espacio AND fecha=dia AND estado<>'cancelada' AND inicio<ADDTIME(hasta,SEC_TO_TIME(limpieza*60)) AND ADDTIME(fin,SEC_TO_TIME(limpieza*60))>desde) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Entre dos reservas de la misma sala debe quedar 1 hora libre para limpieza.'; END IF;
 IF siguiente>9999 THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Se agotaron los códigos de reserva.'; END IF;
 UPDATE reglas_reserva SET ultimo_codigo=siguiente WHERE id=1;
 SET codigo_nuevo=CONCAT('CS-',LPAD(siguiente,4,'0'));
 INSERT INTO reservas(codigo,id_miembro,id_espacio,fecha,inicio,fin,tipo_uso,personas,notas) VALUES(codigo_nuevo,miembro,espacio,dia,desde,hasta,uso,cantidad,observacion);
 INSERT INTO auditoria(id_usuario,accion,tabla,id_registro) VALUES(usuario_id,'insertar','reservas',LAST_INSERT_ID());
 COMMIT;
 SELECT codigo_nuevo AS codigo;
END//
DELIMITER ;

DELIMITER //
CREATE PROCEDURE sp_horas_por_uso(IN desde DATE, IN hasta DATE)
READS SQL DATA
BEGIN
    SELECT tipo_uso, SUM(TIMESTAMPDIFF(MINUTE,TIMESTAMP(fecha,inicio),TIMESTAMP(fecha,fin))) AS minutos
    FROM reservas
    WHERE fecha BETWEEN desde AND hasta AND estado<>'cancelada'
    GROUP BY tipo_uso
    ORDER BY tipo_uso;
END//
DELIMITER ;
DELIMITER //
CREATE PROCEDURE sp_editar_reserva(IN objetivo CHAR(7), IN actor VARCHAR(80), IN miembro INT, IN espacio INT, IN dia DATE, IN desde TIME, IN hasta TIME, IN uso VARCHAR(32), IN cantidad INT, IN observacion VARCHAR(200))
BEGIN
 DECLARE registro, propietario INT; DECLARE situacion VARCHAR(20); DECLARE siguiente, usuario_id, titular, capacidad_max, bloque, limite, minutos, usados, limpieza INT;
 DECLARE abre, cierra TIME;
 DECLARE rol, categoria VARCHAR(50);
 DECLARE codigo_nuevo CHAR(7);
 DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
 START TRANSACTION;
 SELECT ultimo_codigo+1, apertura,cierre,bloque_minutos,max_minutos_dia,limpieza_minutos INTO siguiente,abre,cierra,bloque,limite,limpieza FROM reglas_reserva WHERE id=1 FOR UPDATE;
 SELECT u.id_usuario,u.id_miembro,r.nombre INTO usuario_id,titular,rol FROM usuarios u JOIN roles r USING(id_rol) WHERE u.usuario=actor;
 IF usuario_id IS NULL OR rol NOT IN ('administrador','recepcion','miembro') OR (rol='miembro' AND NOT (titular <=> miembro)) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Acceso denegado.'; END IF;
 SELECT id_reserva,id_miembro,estado INTO registro,propietario,situacion FROM reservas WHERE codigo=objetivo FOR UPDATE;
 IF registro IS NULL OR situacion NOT IN ('pendiente','confirmada') OR (rol='miembro' AND NOT(titular <=> propietario)) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Reserva no disponible.'; END IF;
 SELECT e.capacidad,t.nombre INTO capacidad_max,categoria FROM espacios e JOIN tipos_espacio t USING(id_tipo) WHERE e.id_espacio=espacio;
 SET minutos=TIMESTAMPDIFF(MINUTE,TIMESTAMP(dia,desde),TIMESTAMP(dia,hasta));
 IF capacidad_max IS NULL OR cantidad NOT BETWEEN 1 AND capacidad_max OR minutos<=0 OR dia>CURRENT_DATE+INTERVAL 90 DAY OR TIMESTAMP(dia,desde)<=NOW() OR uso NOT IN ('reunión','trabajo individual','evento') THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Revisa la capacidad, el uso, la fecha y el horario.'; END IF;
 IF categoria='Sala de reuniones' THEN
 SELECT COALESCE(SUM(TIMESTAMPDIFF(MINUTE,TIMESTAMP(fecha,inicio),TIMESTAMP(fecha,fin))),0) INTO usados FROM reservas JOIN espacios USING(id_espacio) JOIN tipos_espacio t USING(id_tipo) WHERE id_miembro=miembro AND fecha=dia AND id_reserva<>registro AND estado<>'cancelada' AND t.nombre=categoria;
 IF desde<abre OR hasta>cierra OR MOD(TIME_TO_SEC(TIMEDIFF(desde,abre)),bloque*60)<>0 OR MOD(minutos,bloque)<>0 OR usados+minutos>limite THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='El horario supera las reglas de la sala.'; END IF;
 END IF;
 IF EXISTS(SELECT 1 FROM reservas WHERE id_espacio=espacio AND fecha=dia AND id_reserva<>registro AND estado<>'cancelada' AND inicio<hasta AND fin>desde) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='El espacio ya está reservado en ese horario.'; END IF;
 -- Cambio del Hito 2: entre dos reservas de la misma sala debe quedar un bloque libre para limpieza.
 IF categoria='Sala de reuniones' AND limpieza>0 AND EXISTS(SELECT 1 FROM reservas WHERE id_espacio=espacio AND fecha=dia AND id_reserva<>registro AND estado<>'cancelada' AND inicio<ADDTIME(hasta,SEC_TO_TIME(limpieza*60)) AND ADDTIME(fin,SEC_TO_TIME(limpieza*60))>desde) THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Entre dos reservas de la misma sala debe quedar 1 hora libre para limpieza.'; END IF;
 UPDATE reservas SET id_miembro=miembro,id_espacio=espacio,fecha=dia,inicio=desde,fin=hasta,tipo_uso=uso,personas=cantidad,notas=observacion WHERE id_reserva=registro;
 INSERT INTO auditoria(id_usuario,accion,tabla,id_registro) VALUES(usuario_id,'actualizar','reservas',registro);
 COMMIT;
 SELECT objetivo AS codigo;
END//
CREATE PROCEDURE sp_cerrar_reserva(IN actor VARCHAR(80), IN objetivo CHAR(7), IN operacion VARCHAR(20))
BEGIN
 DECLARE registro, propietario, titular, usuario_id, bloqueo INT;
 DECLARE rol,situacion VARCHAR(30);
 DECLARE EXIT HANDLER FOR SQLEXCEPTION BEGIN ROLLBACK; RESIGNAL; END;
 START TRANSACTION;
 SELECT id INTO bloqueo FROM reglas_reserva WHERE id=1 FOR UPDATE;
 SELECT u.id_usuario,u.id_miembro,r.nombre INTO usuario_id,titular,rol FROM usuarios u JOIN roles r USING(id_rol) WHERE u.usuario=actor;
 SELECT id_reserva,id_miembro,estado INTO registro,propietario,situacion FROM reservas WHERE codigo=objetivo FOR UPDATE;
 IF registro IS NULL OR usuario_id IS NULL OR operacion IS NULL OR operacion NOT IN ('cancelar','eliminar') OR rol NOT IN ('administrador','recepcion','miembro') OR (rol='miembro' AND NOT(titular <=> propietario)) OR (operacion='eliminar' AND rol<>'administrador') THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Operación no permitida.'; END IF;
 IF operacion='cancelar' THEN
   IF situacion NOT IN ('pendiente','confirmada') THEN SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Solo se pueden cancelar reservas pendientes o confirmadas.'; END IF;
   UPDATE reservas SET estado='cancelada' WHERE id_reserva=registro;
 ELSE
   DELETE FROM reservas WHERE id_reserva=registro;
 END IF;
 INSERT INTO auditoria(id_usuario,accion,tabla,id_registro) VALUES(usuario_id,operacion,'reservas',registro);
 COMMIT;
END//
DELIMITER ;

