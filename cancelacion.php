<?php
define('APP_ACCESO',true);
require __DIR__.'/includes/funciones.php';
require __DIR__.'/includes/consulta_reservas.php';
$codigo=limpiar($_GET['codigo'] ?? '');
$accion=($_GET['accion'] ?? '')==='eliminar' ? 'eliminar' : 'cancelar';
if ($accion==='eliminar') { requerir_rol(['admin']); }
$q=conexion_local()->prepare($columnas . $origen . $alcance . ' AND r.codigo=?');
$q->execute(array_merge($parametros,[$codigo]));
$fila=$q->fetch(PDO::FETCH_ASSOC);
if (!$fila) { http_response_code(404); exit('Reserva no disponible.'); }
$titulo=ucfirst($accion).' reserva';
$descripcion=$titulo;
require __DIR__.'/includes/encabezado.php';
?>
<main id="contenido" class="eq01-contenido"><h1><?= e($titulo) ?></h1>
<p>¿Confirmas que deseas <?= e($accion) ?> la reserva <?= e($codigo) ?> de <?= e($fila['miembro']) ?>?</p>
<form method="post" action="procesar_cancelacion.php">
<?= csrf_campo() ?>
<input type="hidden" name="codigo" value="<?= e($codigo) ?>">
<input type="hidden" name="accion" value="<?= e($accion) ?>">
<button type="submit">Confirmar</button>
<a href="principal_detalle.php?codigo=<?= e($codigo) ?>">Volver al detalle</a>
</form></main>
<?php require __DIR__.'/includes/pie.php'; ?>
