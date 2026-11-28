<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/clases/Validador.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('cancelacion.php');
}
requerir_rol(['miembro', 'admin']);
$usuario = usuario_actual();

$valores = [
    'codigo'     => strtoupper(limpiar(isset($_POST['codigo']) ? $_POST['codigo'] : '')),
    'motivo'     => limpiar(isset($_POST['motivo']) ? $_POST['motivo'] : ''),
    'comentario' => limpiar(isset($_POST['comentario']) ? $_POST['comentario'] : ''),
    'confirmar'  => limpiar(isset($_POST['confirmar']) ? $_POST['confirmar'] : ''),
];

$v = new Validador();
if (!csrf_valido()) {
    $v->agregarError('general', MENSAJE_CSRF);
}
$v->requerido('codigo', $valores['codigo'], 'Código de la reserva');
$v->patron('codigo', $valores['codigo'], '/^[A-Z]{2}-[0-9]{4}$/', 'El código debe tener 2 letras, un guion y 4 números, por ejemplo CS-0101.');
$v->requerido('motivo', $valores['motivo'], 'Motivo');
$v->enLista('motivo', $valores['motivo'], array_keys(datos()['motivos_cancelacion']), 'Motivo');
if ($valores['comentario'] !== '') {
    $v->longitud('comentario', $valores['comentario'], 1, 200, 'Comentario');
}
$v->enLista('confirmar', $valores['confirmar'], ['si'], 'Confirmación');
if ($v->getError('confirmar') !== '') {
    $v->agregarError('confirmar', 'Debes marcar la casilla para confirmar la cancelación.');
}

$fila = null;
if ($v->getError('codigo') === '') {
    $fila = buscar_reserva($valores['codigo']);
    if ($fila === null) {
        $v->agregarError('codigo', 'No encontramos una reserva con ese código.');
    } elseif ($usuario->getRol() !== 'admin' && $fila['miembro_id'] !== $usuario->getMiembroId()) {
        // Mensaje genérico: no se revela si la reserva existe para otra persona.
        $v->agregarError('codigo', 'No encontramos una reserva tuya con ese código.');
    } elseif ($fila['estado'] === 'cancelada') {
        $v->agregarError('codigo', 'Esa reserva ya estaba cancelada.');
    } elseif ($fila['fecha'] < date('Y-m-d')) {
        $v->agregarError('codigo', 'Solo se pueden cancelar reservas de hoy en adelante.');
    }
}

if ($v->hayErrores()) {
    $errores = $v->getErrores();
    require __DIR__ . '/cancelacion.php';
    exit;
}

$_SESSION['reservas_canceladas'][] = $fila['codigo'];
$motivos = datos()['motivos_cancelacion'];

$titulo = 'Reserva cancelada';
$descripcion = 'Confirmación de la cancelación de una reserva en CoSpace.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Reserva cancelada</h1>
        <p class="eq01-exito" role="status">La reserva <strong><?= e($fila['codigo']) ?></strong> fue cancelada y el espacio quedó libre.</p>
        <dl class="eq01-datos">
            <dt>Espacio</dt>
            <dd><?= e(nombre_espacio($fila['espacio'])) ?></dd>
            <dt>Fecha</dt>
            <dd><?= e(formatear_fecha($fila['fecha'])) ?></dd>
            <dt>Motivo</dt>
            <dd><?= e($motivos[$valores['motivo']]) ?></dd>
            <?php if ($valores['comentario'] !== ''): ?>
            <dt>Comentario</dt>
            <dd><?= e($valores['comentario']) ?></dd>
            <?php endif; ?>
        </dl>
        <p><a href="principal_listado.php">Volver al listado</a></p>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
