<?php
defined('APP_ACCESO') or exit;
requerir_rol(['miembro', 'admin', 'recepcion']);
$cuenta = usuario_actual();
$alcance = ' WHERE 1=1';
$parametros = [];
if ($cuenta->getRol() === 'miembro') {
    $alcance = ' WHERE r.id_miembro = ?';
    $parametros[] = $cuenta->getMiembroId();
}
$columnas = 'SELECT r.codigo, m.nombre AS miembro, e.nombre AS espacio, r.fecha, r.inicio, r.fin, r.estado, r.tipo_uso ';
$origen = ' FROM reservas r JOIN miembros m USING(id_miembro) JOIN espacios e USING(id_espacio) JOIN tipos_espacio t USING(id_tipo) ';
