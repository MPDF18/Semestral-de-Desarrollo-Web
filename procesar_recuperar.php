<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/clases/Validador.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('recuperar.php');
}

$valores = ['email' => limpiar(isset($_POST['email']) ? $_POST['email'] : '')];
$v = new Validador();
if (!csrf_valido()) {
    $v->agregarError('general', MENSAJE_CSRF);
}
$v->requerido('email', $valores['email'], 'Correo electrónico');
$v->longitud('email', $valores['email'], 5, 80, 'Correo electrónico');
$v->correo('email', $valores['email']);

if ($v->hayErrores()) {
    $errores = $v->getErrores();
    require __DIR__ . '/recuperar.php';
    exit;
}

// En el Hito #2 no se envían correos. La respuesta es la misma exista o no la cuenta.
$titulo = 'Recuperar contraseña';
$descripcion = 'Solicitud de recuperación de contraseña recibida.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Solicitud recibida</h1>
        <p class="eq01-exito" role="status">Si <strong><?= e($valores['email']) ?></strong> pertenece a una cuenta, recibirás instrucciones para restablecer tu contraseña.</p>
        <p><a href="login.php">Volver a iniciar sesión</a></p>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
