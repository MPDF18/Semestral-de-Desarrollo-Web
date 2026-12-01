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
$v->requerido('contrasena', $contrasena, 'Contraseña');
$v->contrasena('contrasena', $contrasena);
$v->requerido('contrasena2', $contrasena2, 'Repite la contraseña');
$v->coincide('contrasena2', $contrasena, $contrasena2, 'Las contraseñas no coinciden.');

if ($v->hayErrores()) {
    $errores = $v->getErrores();
    require __DIR__ . '/registro.php';
    exit;
}

$nombreCompleto = $valores['nombre'].' '.$valores['apellido'];
$hash = password_hash($contrasena, PASSWORD_DEFAULT);
$db = conexion_local();
try {
    $db->beginTransaction();
    $db->prepare("INSERT INTO miembros(nombre,correo,plan) VALUES(?,?,'flexible')")
       ->execute([$nombreCompleto,$valores['email']]);
    $miembroId = (int)$db->lastInsertId();
    $db->prepare("INSERT INTO usuarios(usuario,correo,clave_hash,id_miembro,id_rol) VALUES(?,?,?,?,(SELECT id_rol FROM roles WHERE nombre='miembro'))")
       ->execute([$valores['usuario'],$valores['email'],$hash,$miembroId]);
    $usuarioId = (int)$db->lastInsertId();
    $auditar = $db->prepare("INSERT INTO auditoria(id_usuario,accion,tabla,id_registro) VALUES(?,'insertar',?,?)");
    $auditar->execute([$usuarioId,'usuarios',$usuarioId]);
    $auditar->execute([$usuarioId,'miembros',$miembroId]);
    $db->commit();
} catch (PDOException $e) {
    if ($db->inTransaction()) { $db->rollBack(); }
    error_log('CoSpace registro: '.$e->getMessage());
    $errores = ['general'=>($e->errorInfo[1] ?? 0) == 1062
        ? 'El correo o el usuario ya está registrado.'
        : 'No se pudo completar el registro.'];
    require __DIR__.'/registro.php';
    exit;
}
$titulo = 'Registro completado';
$descripcion = 'Confirmación del registro de un nuevo usuario en CoSpace.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Registro completado</h1>
        <p class="eq01-exito" role="status">Tu cuenta fue creada correctamente.</p>
        <dl class="eq01-datos">
            <dt>Nombre</dt>
            <dd><?= e($nombreCompleto) ?></dd>
            <dt>Correo electrónico</dt>
            <dd><?= e($valores['email']) ?></dd>
            <dt>Usuario</dt>
            <dd><?= e($valores['usuario']) ?></dd>
        </dl>
        <p><a href="login.php">Inicia sesión</a> para reservar tu espacio.</p>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>

