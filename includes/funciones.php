<?php
defined('APP_ACCESO') or exit('Acceso denegado');

// Funciones propias y reutilizables de CoSpace (Hito #2).

// ---------- Configuración general ----------
// Los errores técnicos se guardan en el registro del servidor y no se muestran al usuario.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
date_default_timezone_set('America/Panama');

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: same-origin');
}

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

set_exception_handler(function ($excepcion) {
    error_log('CoSpace: ' . $excepcion->getMessage());
    http_response_code(500);
    echo 'Ocurrió un error inesperado. Inténtalo de nuevo más tarde.';
});

// ---------- Texto y salida segura ----------

// Escapa un dato antes de escribirlo en pantalla (protege contra XSS).
function e($dato)
{
    return htmlspecialchars((string) $dato, ENT_QUOTES, 'UTF-8');
}

// Limpia un dato recibido: solo acepta texto, quita espacios y caracteres de control.
function limpiar($dato)
{
    if (!is_string($dato)) {
        return '';
    }
    $dato = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $dato);
    return trim($dato === null ? '' : $dato);
}

// Devuelve el valor anterior de un campo para repoblar el formulario (ya escapado).
function valor_anterior($valores, $campo, $porDefecto = '')
{
    return e(isset($valores[$campo]) ? $valores[$campo] : $porDefecto);
}

// Marca como seleccionada una opción de select / radio / checkbox.
function seleccionado($valores, $campo, $opcion)
{
    return (isset($valores[$campo]) && (string) $valores[$campo] === (string) $opcion) ? ' selected' : '';
}

// Imprime la lista de errores de un formulario (mensajes ya escritos para el usuario).
function mostrar_errores($errores)
{
    if (empty($errores)) {
        return '';
    }
    $html = '<div class="eq01-errores" role="alert"><p><strong>Revisa los siguientes datos:</strong></p><ul>';
    foreach ($errores as $mensaje) {
        $html .= '<li>' . e($mensaje) . '</li>';
    }
    return $html . '</ul></div>';
}

// Mensaje de error junto a un campo concreto.
function error_campo($errores, $campo)
{
    if (!isset($errores[$campo])) {
        return '';
    }
    return '<span class="eq01-error" id="error-' . e($campo) . '">' . e($errores[$campo]) . '</span>';
}

// ---------- Fechas y horas ----------

function formatear_fecha($fecha)
{
    $d = DateTime::createFromFormat('Y-m-d', (string) $fecha);
    if (!$d || $d->format('Y-m-d') !== $fecha) {
        return '';
    }
    $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto',
              'septiembre', 'octubre', 'noviembre', 'diciembre'];
    return $d->format('j') . ' de ' . $meses[(int) $d->format('n') - 1] . ' de ' . $d->format('Y');
}

function formatear_fecha_corta($fecha)
{
    $d = DateTime::createFromFormat('Y-m-d', (string) $fecha);
    return $d ? $d->format('d/m/Y') : '';
}

function hora_a_minutos($hora)
{
    list($h, $m) = explode(':', $hora);
    return ((int) $h) * 60 + (int) $m;
}

function minutos_a_hora($minutos)
{
    return sprintf('%02d:%02d', intdiv($minutos, 60), $minutos % 60);
}

// ---------- Navegación ----------

// Redirige a una página fija del sistema (nunca a una URL recibida del usuario).
function redirigir($destino)
{
    header('Location: ' . $destino);
    exit;
}

// Guarda un aviso que se mostrará una sola vez en la siguiente página.
function aviso($mensaje)
{
    $_SESSION['aviso'] = $mensaje;
}

// Texto que se muestra para cada estado de la reserva.
function etiqueta_estado($estado)
{
    $etiquetas = ['pendiente' => 'Pendiente', 'confirmada' => 'Confirmada',
                  'check-in' => 'Check-in realizado', 'cancelada' => 'Cancelada'];
    return isset($etiquetas[$estado]) ? $etiquetas[$estado] : ucfirst((string) $estado);
}

// ---------- Datos de demostración ----------

function datos()
{
    static $datos = null;
    if ($datos === null) {
        $datos = require __DIR__ . '/../config/datos_demo.php';
    }
    return $datos;
}

// Reglas de reserva: se leen de la tabla reglas_reserva (las mismas que aplican los procedimientos).
// Zona e idioma son preferencias de la sesión.
function reglas()
{
    $reglas = datos()['reglas'];
    $reglas['limpieza_minutos'] = 60;
    $fila = conexion_local()->query("SELECT LEFT(apertura,5) apertura, LEFT(cierre,5) cierre, bloque_minutos, max_minutos_dia, limpieza_minutos FROM reglas_reserva WHERE id=1")->fetch(PDO::FETCH_ASSOC);
    if ($fila) {
        $reglas['apertura'] = $fila['apertura'];
        $reglas['cierre'] = $fila['cierre'];
        $reglas['bloque_horas'] = intdiv((int) $fila['bloque_minutos'], 60);
        $reglas['max_horas_dia'] = intdiv((int) $fila['max_minutos_dia'], 60);
        $reglas['limpieza_minutos'] = (int) $fila['limpieza_minutos'];
    }
    if (isset($_SESSION['preferencias']) && is_array($_SESSION['preferencias'])) {
        $reglas = array_merge($reglas, $_SESSION['preferencias']);
    }
    return $reglas;
}

// Horas de inicio permitidas según las reglas (bloques desde la apertura hasta el cierre).
function bloques_validos()
{
    $r = reglas();
    $paso = $r['bloque_horas'] * 60;
    $fin = hora_a_minutos($r['cierre']);
    $bloques = [];
    for ($t = hora_a_minutos($r['apertura']); $t + $paso <= $fin; $t += $paso) {
        $bloques[minutos_a_hora($t)] = minutos_a_hora($t) . ' – ' . minutos_a_hora($t + $paso);
    }
    return $bloques;
}

function usuarios_todos()
{
    $registrados = isset($_SESSION['usuarios_nuevos']) ? $_SESSION['usuarios_nuevos'] : [];
    return array_merge(datos()['usuarios'], $registrados);
}

function miembros_todos()
{
    $nuevos = isset($_SESSION['miembros_nuevos']) ? $_SESSION['miembros_nuevos'] : [];
    return datos()['miembros'] + $nuevos;
}

// Todas las reservas (demo + las creadas en esta sesión), con la cancelación aplicada.
function reservas_todas()
{
    $nuevas = isset($_SESSION['reservas_nuevas']) ? $_SESSION['reservas_nuevas'] : [];
    $canceladas = isset($_SESSION['reservas_canceladas']) ? $_SESSION['reservas_canceladas'] : [];
    $todas = array_merge(datos()['reservas'], $nuevas);
    foreach ($todas as $i => $reserva) {
        if (in_array($reserva['codigo'], $canceladas, true)) {
            $todas[$i]['estado'] = 'cancelada';
        }
    }
    usort($todas, function ($a, $b) {
        return strcmp($a['fecha'] . $a['bloque'], $b['fecha'] . $b['bloque']);
    });
    return $todas;
}

function buscar_reserva($codigo)
{
    foreach (reservas_todas() as $reserva) {
        if (strcasecmp($reserva['codigo'], $codigo) === 0) {
            return $reserva;
        }
    }
    return null;
}

function nombre_miembro($id)
{
    $m = miembros_todos();
    return isset($m[$id]) ? $m[$id]['nombre'] . ' ' . $m[$id]['apellido'] : 'Miembro desconocido';
}

function nombre_espacio($id)
{
    $e = datos()['espacios'];
    return isset($e[$id]) ? $e[$id]['nombre'] : 'Espacio desconocido';
}

function siguiente_codigo()
{
    $max = 0;
    foreach (reservas_todas() as $r) {
        $max = max($max, (int) substr($r['codigo'], 3));
    }
    return 'CS-' . sprintf('%04d', $max + 1);
}

// Horas que un miembro ya tiene reservadas en salas de reuniones ese día.
function horas_salas_del_dia($miembroId, $fecha)
{
    $horas = 0;
    $espacios = datos()['espacios'];
    foreach (reservas_todas() as $r) {
        if ($r['miembro_id'] === $miembroId && $r['fecha'] === $fecha && $r['estado'] === 'confirmada'
            && isset($espacios[$r['espacio']]) && $espacios[$r['espacio']]['tipo'] === 'sala') {
            $horas += reglas()['bloque_horas'];
        }
    }
    return $horas;
}

// ---------- Paginación ----------

// Devuelve los elementos de la página pedida. La página se valida: valores raros pasan a 1.
function paginar($elementos, $porPagina, $paginaPedida)
{
    $total = count($elementos);
    $paginas = max(1, (int) ceil($total / $porPagina));
    $pagina = filter_var($paginaPedida, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($pagina === false) {
        $pagina = 1;
    }
    $pagina = min($pagina, $paginas);
    return [
        'items'   => array_slice($elementos, ($pagina - 1) * $porPagina, $porPagina),
        'pagina'  => $pagina,
        'paginas' => $paginas,
        'total'   => $total,
    ];
}

// ---------- Sesión y roles ----------

function usuario_actual()
{
    if (empty($_SESSION['usuario'])) {
        return null;
    }
    return buscar_cuenta_local($_SESSION['usuario']);
}

// Rol simulado: visitante, miembro o admin. El menú cambia según este valor.
function rol_actual()
{
    $u = usuario_actual();
    return $u ? $u->getRol() : 'visitante';
}

// Exige haber iniciado sesión (y, opcionalmente, uno de los roles dados).
function requerir_rol($roles = ['miembro', 'admin'])
{
    $rol = rol_actual();
    if ($rol === 'visitante') {
        aviso('Debes iniciar sesión para entrar a esa página.');
        redirigir('login.php');
    }
    if (!in_array($rol, $roles, true)) {
        aviso('Tu rol no tiene permiso para entrar a esa página.');
        redirigir('index.php');
    }
}

// ---------- CSRF (bonus) ----------

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_campo()
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valido()
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && is_string($_POST['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

const MENSAJE_CSRF = 'El formulario expiró o no es válido. Vuelve a cargar la página e inténtalo de nuevo.';

function conexion_local()
{
    static $db;
    if ($db === null) {
        $ruta = getenv('COSPACE_CONFIG') ?: __DIR__ . '/../config/config.php';
        $cfg = require $ruta;
        $db = new PDO('mysql:host=' . $cfg['host'] . ';dbname=' . $cfg['bd'] . ';charset=utf8mb4',
            $cfg['usuario'], $cfg['clave'], [PDO::ATTR_EMULATE_PREPARES => false, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    }
    return $db;
}

function buscar_cuenta_local($identificador)
{
    require_once __DIR__ . '/../clases/Usuario.php';
    $consulta = conexion_local()->prepare('SELECT u.usuario, u.correo, u.clave_hash, u.id_miembro, COALESCE(m.nombre, u.usuario) AS nombre, r.nombre AS rol FROM usuarios u JOIN roles r USING (id_rol) LEFT JOIN miembros m USING (id_miembro) WHERE u.usuario = ? OR u.correo = ?');
    $consulta->execute([$identificador, $identificador]);
    $fila = $consulta->fetch(PDO::FETCH_ASSOC);
    return $fila ? new Usuario($fila['usuario'], $fila['nombre'], $fila['correo'], $fila['clave_hash'], $fila['rol'] === 'administrador' ? 'admin' : $fila['rol'], $fila['id_miembro']) : null;
}


