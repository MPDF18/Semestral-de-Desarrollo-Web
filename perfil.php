<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/clases/Miembro.php';
requerir_rol(['miembro', 'admin']);

$usuario = usuario_actual();
$consulta = conexion_local()->prepare("SELECT r.codigo, e.nombre, r.fecha, r.inicio, r.fin FROM reservas r JOIN espacios e USING(id_espacio) WHERE r.id_miembro = ? ORDER BY r.fecha, r.inicio");
$consulta->execute([$usuario->getMiembroId()]);
$titulo = 'Mi perfil';
$descripcion = 'Reservas del miembro';
require __DIR__ . '/includes/encabezado.php';
?>
<main class="eq01-contenido"><h1><?= e($usuario->getNombre()) ?></h1>
<h2>Mis reservas</h2><ul>
<?php foreach ($consulta as $res): ?>
<li><?= e(implode(' · ', [$res['codigo'], $res['nombre'], $res['fecha'], $res['inicio'], $res['fin']])) ?></li>
<?php endforeach; ?>
</ul></main>
<?php require __DIR__ . '/includes/pie.php'; ?>

