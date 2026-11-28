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
    $todos = usuarios_todos();
    $usuario = null;
    // Se acepta el nombre de usuario o el correo (HU-01).
    foreach ($todos as $nombreUsuario => $datosUsuario) {
        if ($nombreUsuario === $valores['usuario'] || strcasecmp($datosUsuario['correo'], $valores['usuario']) === 0) {
            $usuario = Usuario::desdeArreglo($nombreUsuario, $datosUsuario);
            break;
        }
    }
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

session_regenerate_id(true);
unset($_SESSION['intentos_login'], $_SESSION['bloqueo_login']);
$_SESSION['usuario'] = $usuario->getUsuario();
aviso('Bienvenido, ' . $usuario->getNombre() . '.');
redirigir($usuario->getRol() === 'admin' ? 'panel.php' : 'perfil.php');
