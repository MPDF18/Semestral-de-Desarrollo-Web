<?php
define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/clases/Validador.php';
requerir_rol(['recepcion','admin']);
$desde = limpiar($_GET['desde'] ?? '');
$hasta = limpiar($_GET['hasta'] ?? '');
$consultado = isset($_GET['desde']) || isset($_GET['hasta']);
$v = new Validador();
$filas = [];
if ($consultado) {
    foreach (['desde'=>$desde,'hasta'=>$hasta] as $campo=>$fecha) {
        $v->requerido($campo,$fecha,'Fecha');
        $v->fecha($campo,$fecha,'Fecha');
    }
    if (!$v->hayErrores() && $desde > $hasta) {
        $v->agregarError('hasta','La fecha final debe ser igual o posterior a la inicial.');
    }
    if (!$v->hayErrores()) {
        $consulta = conexion_local()->prepare('CALL sp_horas_por_uso(?,?)');
        $consulta->execute([$desde,$hasta]);
        $filas = $consulta->fetchAll(PDO::FETCH_ASSOC);
        $consulta->closeCursor();
    }
}
function duracion_reporte($minutos) {
    return sprintf('%d h %02d min',intdiv((int)$minutos,60),$minutos % 60);
}
$titulo = 'Reporte de horas';
$descripcion = 'Horas de reservas confirmadas por tipo de uso.';
require __DIR__.'/includes/encabezado.php';
?>
<main class="eq01-contenido" id="contenido">
<h1>Horas reservadas por tipo de uso</h1>
<?= mostrar_errores($v->getErrores()) ?>
<form class="eq01-formulario" method="get">
<label for="eq01-desde">Desde</label><input type="date" name="desde" id="eq01-desde" value="<?= e($desde) ?>" required>
<label for="eq01-hasta">Hasta</label><input type="date" name="hasta" id="eq01-hasta" value="<?= e($hasta) ?>" required>
<button type="submit">Consultar</button>
</form>
<?php if ($consultado && !$v->hayErrores()): ?>
<table class="eq01-tabla"><caption>Reservas confirmadas del <?= e($desde) ?> al <?= e($hasta) ?></caption>
<thead><tr><th scope="col">Tipo de uso</th><th scope="col">Horas reservadas</th></tr></thead>
<tbody>
<?php foreach ($filas as $fila): ?>
<tr><td><?= e($fila['tipo_uso']) ?></td><td><?= e(duracion_reporte($fila['minutos'])) ?></td></tr>
<?php endforeach; ?>
<?php if (!$filas): ?><tr><td colspan="2">Sin reservas confirmadas en este período.</td></tr><?php endif; ?>
</tbody><tfoot><tr><th scope="row">Total</th><td><?= e(duracion_reporte(array_sum(array_column($filas,'minutos')))) ?></td></tr></tfoot>
</table>
<?php endif; ?>
</main>
<?php require __DIR__.'/includes/pie.php'; ?>
