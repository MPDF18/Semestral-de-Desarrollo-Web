<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/clases/Validador.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('panel.php');
}
requerir_rol(['admin']);

$campos = ['bloque_horas', 'apertura', 'cierre', 'max_horas_dia', 'limpieza_minutos', 'zona', 'idioma'];
$valores = [];
foreach ($campos as $campo) {
    $valores[$campo] = limpiar(isset($_POST[$campo]) ? $_POST[$campo] : '');
}

$v = new Validador();
if (!csrf_valido()) {
    $v->agregarError('general', MENSAJE_CSRF);
}
$hora = '/^([01][0-9]|2[0-3]):[0-5][0-9]$/';
$v->requerido('bloque_horas', $valores['bloque_horas'], 'Duración del bloque');
$v->enteroEnRango('bloque_horas', $valores['bloque_horas'], 1, 4, 'Duración del bloque');
$v->requerido('apertura', $valores['apertura'], 'Hora de apertura');
$v->patron('apertura', $valores['apertura'], $hora, 'La hora de apertura no es válida (formato HH:MM).');
$v->requerido('cierre', $valores['cierre'], 'Hora de cierre');
$v->patron('cierre', $valores['cierre'], $hora, 'La hora de cierre no es válida (formato HH:MM).');
$v->requerido('max_horas_dia', $valores['max_horas_dia'], 'Máximo de horas por día');
$v->enteroEnRango('max_horas_dia', $valores['max_horas_dia'], 1, 12, 'Máximo de horas por día');
$v->requerido('limpieza_minutos', $valores['limpieza_minutos'], 'Tiempo de limpieza');
$v->enteroEnRango('limpieza_minutos', $valores['limpieza_minutos'], 0, 240, 'Tiempo de limpieza');
$v->enLista('zona', $valores['zona'], ['utc', 'local'], 'Zona horaria');
$v->enLista('idioma', $valores['idioma'], ['es', 'en'], 'Idioma');

if ($v->getError('apertura') === '' && $v->getError('cierre') === '' && $v->getError('bloque_horas') === '') {
    $duracion = hora_a_minutos($valores['cierre']) - hora_a_minutos($valores['apertura']);
    if ($duracion <= 0) {
        $v->agregarError('cierre', 'La hora de cierre debe ser posterior a la de apertura.');
    } elseif ($duracion < (int) $valores['bloque_horas'] * 60) {
        $v->agregarError('bloque_horas', 'El horario de atención es más corto que un bloque.');
    }
}

if ($v->hayErrores()) {
    $errores = $v->getErrores();
    require __DIR__ . '/panel.php';
    exit;
}

// Las reglas se guardan en MySQL para que los procedimientos de reserva las apliquen.
$guardar = conexion_local()->prepare('UPDATE reglas_reserva SET apertura=?, cierre=?, bloque_minutos=?, max_minutos_dia=?, limpieza_minutos=? WHERE id=1');
$guardar->execute([$valores['apertura'], $valores['cierre'], (int) $valores['bloque_horas'] * 60,
    (int) $valores['max_horas_dia'] * 60, (int) $valores['limpieza_minutos']]);
$_SESSION['preferencias'] = ['zona' => $valores['zona'], 'idioma' => $valores['idioma']];
aviso('Configuración guardada. Las nuevas reservas usarán estas reglas.');
redirigir('panel.php');
