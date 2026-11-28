<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/clases/Validador.php';
require_once __DIR__ . '/clases/Reserva.php';

// Solo se acepta POST: si alguien abre esta URL escribiéndola, vuelve al formulario.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('principal_formulario.php');
}
requerir_rol(['miembro', 'admin']);

$d = datos();
$r = reglas();
$usuario = usuario_actual();
$esAdmin = $usuario->getRol() === 'admin';

$valores = [
    'miembro'  => limpiar(isset($_POST['miembro']) ? $_POST['miembro'] : ''),
    'espacio'  => limpiar(isset($_POST['espacio']) ? $_POST['espacio'] : ''),
    'fecha'    => limpiar(isset($_POST['fecha']) ? $_POST['fecha'] : ''),
    'bloque'   => limpiar(isset($_POST['bloque']) ? $_POST['bloque'] : ''),
    'personas' => limpiar(isset($_POST['personas']) ? $_POST['personas'] : ''),
    'notas'    => limpiar(isset($_POST['notas']) ? $_POST['notas'] : ''),
];

$v = new Validador();
if (!csrf_valido()) {
    $v->agregarError('general', MENSAJE_CSRF);
}

// Miembro: el administrador elige de la lista; un miembro solo reserva para sí mismo.
$miembros = miembros_todos();
if ($esAdmin) {
    $v->requerido('miembro', $valores['miembro'], 'Miembro');
    $v->enLista('miembro', $valores['miembro'], array_map('strval', array_keys($miembros)), 'Miembro');
    $miembroId = (int) $valores['miembro'];
} else {
    $miembroId = $usuario->getMiembroId();
}

// Espacio (lista blanca)
$v->requerido('espacio', $valores['espacio'], 'Espacio');
$v->enLista('espacio', $valores['espacio'], array_keys($d['espacios']), 'Espacio');

// Fecha: real, no pasada y dentro de los próximos 90 días
$v->requerido('fecha', $valores['fecha'], 'Fecha');
$v->fecha('fecha', $valores['fecha'], 'Fecha');
$v->fechaEntre('fecha', $valores['fecha'], date('Y-m-d'), date('Y-m-d', strtotime('+90 days')), 'Fecha');

// Bloque horario: debe ser uno de los bloques que permiten las reglas de negocio
$v->requerido('bloque', $valores['bloque'], 'Bloque horario');
$v->enLista('bloque', $valores['bloque'], array_keys(bloques_validos()), 'Bloque horario');

// Personas: entero y dentro de la capacidad del espacio
$v->requerido('personas', $valores['personas'], 'Número de personas');
$v->enteroEnRango('personas', $valores['personas'], 1, 20, 'Número de personas');
if ($v->getError('espacio') === '' && $v->getError('personas') === '') {
    $capacidad = $d['espacios'][$valores['espacio']]['capacidad'];
    $v->enteroEnRango('personas', $valores['personas'], 1, $capacidad, 'Número de personas');
}
if ($valores['notas'] !== '') {
    $v->longitud('notas', $valores['notas'], 1, 200, 'Notas');
}

// Un bloque que ya pasó hoy no se puede reservar
if (!$v->hayErrores() && $valores['fecha'] === date('Y-m-d') && hora_a_minutos($valores['bloque']) <= hora_a_minutos(date('H:i'))) {
    $v->agregarError('bloque', 'Ese bloque horario ya comenzó o terminó hoy. Elige uno posterior.');
}

// Regla de negocio y disponibilidad (solo si lo anterior es válido)
if (!$v->hayErrores()) {
    $espacio = $d['espacios'][$valores['espacio']];
    // 1) El espacio no puede estar ya reservado en ese bloque
    foreach (reservas_todas() as $existente) {
        if ($existente['estado'] === 'confirmada' && $existente['espacio'] === $valores['espacio']
            && $existente['fecha'] === $valores['fecha'] && $existente['bloque'] === $valores['bloque']) {
            $v->agregarError('bloque', 'Ese espacio ya está reservado en ese horario. Elige otro bloque u otro espacio.');
            break;
        }
    }
    // 2) Salas de reuniones: máximo de horas por miembro al día
    if (!$v->hayErrores() && $espacio['tipo'] === 'sala') {
        $usadas = horas_salas_del_dia($miembroId, $valores['fecha']);
        if ($usadas + $r['bloque_horas'] > $r['max_horas_dia']) {
            $v->agregarError('bloque', 'Con esta reserva superarías el máximo de ' . $r['max_horas_dia']
                . ' horas diarias en salas de reuniones (ya tienes ' . $usadas . ').');
        }
    }
}

if ($v->hayErrores()) {
    $errores = $v->getErrores();
    require __DIR__ . '/principal_formulario.php';
    exit;
}

// Todo es válido: se crea el objeto y se guarda en la sesión de demostración.
$reserva = new Reserva(siguiente_codigo(), $miembroId, $valores['espacio'], $valores['fecha'], $valores['bloque'], 1);
$reserva->setPersonas((int) $valores['personas'], $d['espacios'][$valores['espacio']]['capacidad']);
$reserva->setNotas($valores['notas']);
$_SESSION['reservas_nuevas'][] = $reserva->comoArreglo();

$titulo = 'Reserva confirmada';
$descripcion = 'Confirmación de la reserva realizada en CoSpace.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Reserva confirmada</h1>
        <p class="eq01-exito" role="status">Tu reserva se registró correctamente.</p>
        <dl class="eq01-datos">
            <dt>Código</dt>
            <dd><?= e($reserva->getCodigo()) ?></dd>
            <dt>Miembro</dt>
            <dd><?= e(nombre_miembro($reserva->getMiembroId())) ?></dd>
            <dt>Espacio</dt>
            <dd><?= e(nombre_espacio($reserva->getEspacio())) ?></dd>
            <dt>Fecha</dt>
            <dd><?= e(formatear_fecha($reserva->getFecha())) ?></dd>
            <dt>Horario</dt>
            <dd><?= e($reserva->getBloque()) ?> a <?= e($reserva->horaFin($r['bloque_horas'])) ?></dd>
            <dt>Personas</dt>
            <dd><?= e($reserva->getPersonas()) ?></dd>
            <?php if ($reserva->getNotas() !== ''): ?>
            <dt>Notas</dt>
            <dd><?= e($reserva->getNotas()) ?></dd>
            <?php endif; ?>
        </dl>
        <p><a href="principal_detalle.php?codigo=<?= e(urlencode($reserva->getCodigo())) ?>">Ver detalle</a> · <a href="principal_listado.php">Ir al listado</a></p>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
