<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/clases/Reserva.php';

// El código llega por GET (solo lectura). Se valida el formato antes de buscarlo.
$codigo = strtoupper(limpiar(isset($_GET['codigo']) ? $_GET['codigo'] : ''));
$reserva = null;
$mensaje = '';
if ($codigo === '' || !preg_match('/^[A-Z]{2}-[0-9]{4}$/', $codigo)) {
    $mensaje = 'El código de reserva no tiene un formato válido (2 letras, guion y 4 números, por ejemplo CS-0101).';
} else {
    $fila = buscar_reserva($codigo);
    if ($fila === null) {
        $mensaje = 'No encontramos una reserva con ese código.';
    } else {
        $reserva = Reserva::desdeArreglo($fila);
    }
}
$bloqueHoras = reglas()['bloque_horas'];
$rol = rol_actual();
$u = usuario_actual();
$puedeCancelar = $reserva && $reserva->getEstado() === 'confirmada' && $u
    && ($rol === 'admin' || $u->getMiembroId() === $reserva->getMiembroId());

$titulo = 'Detalle de reserva';
$descripcion = 'Detalle de una reserva de CoSpace: espacio, fecha, horario y estado.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Detalle de la reserva</h1>
        <?php if ($reserva): ?>
        <article class="eq01-reserva">
            <h2>Reserva <abbr title="Código de reserva"><?= e($reserva->getCodigo()) ?></abbr></h2>
            <dl class="eq01-datos">
                <dt>Miembro</dt>
                <dd><?= e(nombre_miembro($reserva->getMiembroId())) ?></dd>
                <dt>Espacio</dt>
                <dd><?= e(nombre_espacio($reserva->getEspacio())) ?></dd>
                <dt>Fecha</dt>
                <dd><time datetime="<?= e($reserva->getFecha()) ?>"><?= e(formatear_fecha($reserva->getFecha())) ?></time></dd>
                <dt>Horario</dt>
                <dd><time datetime="<?= e($reserva->getBloque()) ?>"><?= e($reserva->getBloque()) ?></time> a <time datetime="<?= e($reserva->horaFin($bloqueHoras)) ?>"><?= e($reserva->horaFin($bloqueHoras)) ?></time></dd>
                <dt>Personas</dt>
                <dd><?= e($reserva->getPersonas()) ?></dd>
                <?php if ($reserva->getNotas() !== ''): ?>
                <dt>Notas</dt>
                <dd><?= e($reserva->getNotas()) ?></dd>
                <?php endif; ?>
                <dt>Estado</dt>
                <dd><strong><?= e(ucfirst($reserva->getEstado())) ?></strong></dd>
            </dl>
        </article>
        <?php else: ?>
        <p class="eq01-errores" role="alert"><?= e($mensaje) ?></p>
        <?php endif; ?>
        <section class="eq01-seccion">
            <h2>Opciones</h2>
            <ul>
                <?php if ($puedeCancelar): ?>
                <li><a href="cancelacion.php?codigo=<?= e(urlencode($reserva->getCodigo())) ?>">Cancelar esta reserva</a></li>
                <?php endif; ?>
                <li><a href="principal_listado.php">Volver al listado</a></li>
            </ul>
        </section>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
