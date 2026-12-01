<?php
define('APP_ACCESO',true);
require_once __DIR__.'/includes/funciones.php';
require_once __DIR__.'/clases/Validador.php';
requerir_rol(['miembro','recepcion','admin']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirigir('principal_formulario.php'); }
$objetivo = limpiar($_POST['editar'] ?? '');
$cuenta = usuario_actual();
$valores = [];
foreach (['miembro','espacio','fecha','inicio','fin','uso','personas','notas'] as $campo) {
    $valores[$campo] = limpiar($_POST[$campo] ?? '');
}
$miembro = $cuenta->getRol() === 'miembro' ? $cuenta->getMiembroId() : $valores['miembro'];
$v = new Validador();
$v->fecha('fecha',$valores['fecha'],'Fecha');
$v->enteroEnRango('personas',$valores['personas'],1,20,'Personas');
$v->longitud('notas',$valores['notas'],0,200,'Notas');
$v->enLista('uso',$valores['uso'],['reunión','trabajo individual','evento'],'Tipo de uso');
foreach (['inicio','fin'] as $campo) {
    if (!preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/D',$valores[$campo])) {
        $v->agregarError($campo,'Introduce una hora válida.');
    }
}
if (!ctype_digit((string)$miembro) || !ctype_digit($valores['espacio'])) {
    $v->agregarError('general','Selecciona el miembro y el espacio.');
}
if (!csrf_valido()) { $v->agregarError('general',MENSAJE_CSRF); }
$errores = $v->getErrores();
if (!$errores) {
    try {
                $sql = $objetivo === '' ? 'CALL sp_crear_reserva(?,?,?,?,?,?,?,?,?)' : 'CALL sp_editar_reserva(?,?,?,?,?,?,?,?,?,?)';
        $q = conexion_local()->prepare($sql);
        $args = [$cuenta->getUsuario(),$miembro,$valores['espacio'],$valores['fecha'],$valores['inicio'],$valores['fin'],$valores['uso'],$valores['personas'],$valores['notas']]; if ($objetivo !== '') { array_unshift($args,$objetivo); } $q->execute($args);
        $codigo = $q->fetchColumn();
        $q->closeCursor();
        redirigir('principal_detalle.php?codigo='.rawurlencode($codigo));
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errores['general'] = $e->getCode() === '45000' ? $e->errorInfo[2] : 'No se pudo registrar la reserva.';
    }
}
require __DIR__.'/principal_formulario.php';

