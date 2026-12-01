<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/clases/Validador.php';
require_once __DIR__ . '/clases/Usuario.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('login.php');
}

$valores = ['usuario' => limpiar(isset($_POST['usuario']) ? $_POST['usuario'] : '')];
$contrasena = (isset($_POST['contrasena']) && is_string($_POST['contrasena'])) ? $_POST['contrasena'] : '';

$v = new Validador();
if (!csrf_valido()) {
    $v->agregarError('general', MENSAJE_CSRF);
}
$v->requerido('usuario', $valores['usuario'], 'Usuario o correo');
$v->longitud('usuario', $valores['usuario'], 1, 80, 'Usuario o correo');
$v->requerido('contrasena', $contrasena, 'Contraseña');

// Freno simple contra adivinar contraseñas: 5 intentos fallidos bloquean 60 segundos.
$bloqueadoHasta = isset($_SESSION['bloqueo_login']) ? $_SESSION['bloqueo_login'] : 0;
if ($bloqueadoHasta > time()) {
    $v->agregarError('general', 'Demasiados intentos fallidos. Espera un minuto e inténtalo de nuevo.');
}

if (!$v->hayErrores()) {
    $usuario = buscar_cuenta_local($valores['usuario']);
    // Siempre el mismo mensaje: no se revela si el usuario existe.
    if ($usuario === null || !$usuario->verificarContrasena($contrasena)) {
        $_SESSION['intentos_login'] = (isset($_SESSION['intentos_login']) ? $_SESSION['intentos_login'] : 0) + 1;
        if ($_SESSION['intentos_login'] >= 5) {
            $_SESSION['bloqueo_login'] = time() + 60;
            $_SESSION['intentos_login'] = 0;
        }
        $v->agregarError('general', 'Usuario o contraseña incorrectos.');
    }
}

if ($v->hayErrores()) {
    $errores = $v->getErrores();
    require __DIR__ . '/login.php';
    exit;
}

$auditar = conexion_local()->prepare("INSERT INTO auditoria(id_usuario,accion,tabla,id_registro)
    SELECT id_usuario,'login','usuarios',id_usuario FROM usuarios WHERE usuario=?");
$auditar->execute([$usuario->getUsuario()]);
if ($auditar->rowCount() !== 1) { throw new RuntimeException('Cuenta no disponible.'); }
session_regenerate_id(true);
unset($_SESSION['intentos_login'], $_SESSION['bloqueo_login']);
$_SESSION['usuario'] = $usuario->getUsuario();
aviso('Bienvenido, ' . $usuario->getNombre() . '.');
if ($usuario->getRol() === 'recepcion') { redirigir('principal_listado.php'); }
redirigir($usuario->getRol() === 'admin' ? 'panel.php' : 'perfil.php');



