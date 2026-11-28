<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/clases/Validador.php';
require_once __DIR__ . '/clases/Usuario.php';
require_once __DIR__ . '/clases/Miembro.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('registro.php');
}

$valores = [
    'nombre'   => limpiar(isset($_POST['nombre']) ? $_POST['nombre'] : ''),
    'apellido' => limpiar(isset($_POST['apellido']) ? $_POST['apellido'] : ''),
    'email'    => limpiar(isset($_POST['email']) ? $_POST['email'] : ''),
    'usuario'  => limpiar(isset($_POST['usuario']) ? $_POST['usuario'] : ''),
];
// Las contraseñas no se recortan ni se devuelven al formulario.
$contrasena = (isset($_POST['contrasena']) && is_string($_POST['contrasena'])) ? $_POST['contrasena'] : '';
$contrasena2 = (isset($_POST['contrasena2']) && is_string($_POST['contrasena2'])) ? $_POST['contrasena2'] : '';

$v = new Validador();
if (!csrf_valido()) {
    $v->agregarError('general', MENSAJE_CSRF);
}
foreach (['nombre' => 'Nombre', 'apellido' => 'Apellido'] as $campo => $etiqueta) {
    $v->requerido($campo, $valores[$campo], $etiqueta);
    $v->longitud($campo, $valores[$campo], 2, 40, $etiqueta);
    $v->nombre($campo, $valores[$campo], $etiqueta);
}
$v->requerido('email', $valores['email'], 'Correo electrónico');
$v->longitud('email', $valores['email'], 5, 80, 'Correo electrónico');
$v->correo('email', $valores['email']);
$v->requerido('usuario', $valores['usuario'], 'Usuario');
$v->usuario('usuario', $valores['usuario']);
if ($v->getError('usuario') === '') {
    foreach (array_keys(usuarios_todos()) as $existente) {
        if (strcasecmp($existente, $valores['usuario']) === 0) {
            $v->agregarError('usuario', 'Ese nombre de usuario ya está en uso. Elige otro.');
            break;
        }
    }
}
$v->requerido('contrasena', $contrasena, 'Contraseña');
$v->contrasena('contrasena', $contrasena);
$v->requerido('contrasena2', $contrasena2, 'Repite la contraseña');
$v->coincide('contrasena2', $contrasena, $contrasena2, 'Las contraseñas no coinciden.');

if ($v->hayErrores()) {
    $errores = $v->getErrores();
    require __DIR__ . '/registro.php';
    exit;
}

// Se crea el miembro y el usuario. Solo se guarda el hash de la contraseña.
$todos = miembros_todos();
$miembroId = max(array_keys($todos)) + 1;
$miembro = new Miembro($miembroId, $valores['nombre'], $valores['apellido'], $valores['email'], '', 'flexible');
$_SESSION['miembros_nuevos'][$miembroId] = $miembro->comoArreglo();

$nuevo = new Usuario($valores['usuario'], $miembro->nombreCompleto(), $valores['email'], '', 'miembro', $miembroId);
$nuevo->setContrasena($contrasena);
$_SESSION['usuarios_nuevos'][$valores['usuario']] = $nuevo->comoArreglo();

$titulo = 'Registro completado';
$descripcion = 'Confirmación del registro de un nuevo usuario en CoSpace.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Registro completado</h1>
        <p class="eq01-exito" role="status">Tu cuenta fue creada correctamente.</p>
        <dl class="eq01-datos">
            <dt>Nombre</dt>
            <dd><?= e($nuevo->getNombre()) ?></dd>
            <dt>Correo electrónico</dt>
            <dd><?= e($nuevo->getCorreo()) ?></dd>
            <dt>Usuario</dt>
            <dd><?= e($nuevo->getUsuario()) ?></dd>
        </dl>
        <p><a href="login.php">Inicia sesión</a> para reservar tu espacio.</p>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
