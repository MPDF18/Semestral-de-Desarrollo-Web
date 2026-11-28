<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/clases/Validador.php';
require_once __DIR__ . '/clases/Miembro.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('secundaria_formulario.php');
}
requerir_rol(['admin']);

$planes = datos()['planes'];
$valores = [
    'nombre'   => limpiar(isset($_POST['nombre']) ? $_POST['nombre'] : ''),
    'apellido' => limpiar(isset($_POST['apellido']) ? $_POST['apellido'] : ''),
    'correo'   => limpiar(isset($_POST['correo']) ? $_POST['correo'] : ''),
    'telefono' => limpiar(isset($_POST['telefono']) ? $_POST['telefono'] : ''),
    'plan'     => limpiar(isset($_POST['plan']) ? $_POST['plan'] : ''),
];

$v = new Validador();
if (!csrf_valido()) {
    $v->agregarError('general', MENSAJE_CSRF);
}
foreach (['nombre' => 'Nombre', 'apellido' => 'Apellido'] as $campo => $etiqueta) {
    $v->requerido($campo, $valores[$campo], $etiqueta);
    $v->longitud($campo, $valores[$campo], 2, 40, $etiqueta);
    $v->nombre($campo, $valores[$campo], $etiqueta);
}
$v->requerido('correo', $valores['correo'], 'Correo electrónico');
$v->longitud('correo', $valores['correo'], 5, 80, 'Correo electrónico');
$v->correo('correo', $valores['correo']);
if ($v->getError('correo') === '') {
    foreach (miembros_todos() as $existente) {
        if (strcasecmp($existente['correo'], $valores['correo']) === 0) {
            $v->agregarError('correo', 'Ya existe un miembro con ese correo.');
            break;
        }
    }
}
if ($valores['telefono'] !== '') {
    $v->patron('telefono', $valores['telefono'], '/^[0-9+\- ]{7,15}$/', 'El teléfono solo admite números, espacios, + y guion (7 a 15 caracteres).');
}
$v->requerido('plan', $valores['plan'], 'Plan');
$v->enLista('plan', $valores['plan'], array_keys($planes), 'Plan');

if ($v->hayErrores()) {
    $errores = $v->getErrores();
    require __DIR__ . '/secundaria_formulario.php';
    exit;
}

$todos = miembros_todos();
$nuevoId = max(array_keys($todos)) + 1;
$miembro = new Miembro($nuevoId, $valores['nombre'], $valores['apellido'], $valores['correo'], '', $valores['plan']);
$miembro->setTelefono($valores['telefono']);
$_SESSION['miembros_nuevos'][$nuevoId] = $miembro->comoArreglo();

$titulo = 'Miembro registrado';
$descripcion = 'Confirmación del registro de un miembro en CoSpace.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Miembro registrado</h1>
        <p class="eq01-exito" role="status">El miembro se registró correctamente.</p>
        <dl class="eq01-datos">
            <dt>Número</dt>
            <dd><?= e($miembro->getId()) ?></dd>
            <dt>Nombre</dt>
            <dd><?= e($miembro->nombreCompleto()) ?></dd>
            <dt>Correo</dt>
            <dd><?= e($miembro->getCorreo()) ?></dd>
            <dt>Teléfono</dt>
            <dd><?= e($miembro->getTelefono() !== '' ? $miembro->getTelefono() : '—') ?></dd>
            <dt>Plan</dt>
            <dd><?= e($planes[$miembro->getPlan()]) ?></dd>
        </dl>
        <p><a href="secundaria_formulario.php">Volver a miembros</a></p>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
