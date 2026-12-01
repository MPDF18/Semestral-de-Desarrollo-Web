<?php
define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/includes/consulta_reservas.php';
$codigo = strtoupper(limpiar($_GET['codigo'] ?? ''));
$consulta = conexion_local()->prepare($columnas . $origen . $alcance . ' AND r.codigo = ?');
$parametros[] = $codigo;
$consulta->execute($parametros);
$reserva = $consulta->fetch(PDO::FETCH_ASSOC);
if (!$reserva) {
    http_response_code(404);
}
$titulo = 'Detalle de la reserva';
$descripcion = 'Datos de la reserva';
require __DIR__ . '/includes/encabezado.php';
?>
<main class="eq01-contenido" id="contenido">
<h1>Detalle de la reserva</h1>
<?php if ($reserva): ?>
<dl class="eq01-datos">
<?php foreach (['codigo'=>'Código','miembro'=>'Miembro','espacio'=>'Espacio','fecha'=>'Fecha','inicio'=>'Inicio','fin'=>'Fin','tipo_uso'=>'Tipo de uso','estado'=>'Estado'] as $campo=>$etiqueta): ?>
<dt><?= e($etiqueta) ?></dt><dd><?= e($campo === 'estado' ? etiqueta_estado($reserva[$campo]) : $reserva[$campo]) ?></dd>
<?php endforeach; ?>
</dl>
<?php if (in_array($reserva['estado'], ['pendiente','confirmada'], true)): ?>
<a href="principal_formulario.php?editar=<?= e($codigo) ?>">Editar reserva</a>
<a href="cancelacion.php?codigo=<?= e($codigo) ?>">Cancelar reserva</a>
<?php endif; ?>
<?php if ($cuenta->getRol()==='admin'): ?>
<a href="cancelacion.php?codigo=<?= e($codigo) ?>&amp;accion=eliminar">Eliminar reserva</a>
<?php endif; ?>
<?php else: ?><p>Reserva no disponible.</p><?php endif; ?>
<a href="principal_listado.php">Volver al listado</a>
</main>
<?php require __DIR__ . '/includes/pie.php'; ?>

