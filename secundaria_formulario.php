<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/clases/Miembro.php';
requerir_rol(['admin','recepcion']);

$errores = isset($errores) ? $errores : [];
$valores = isset($valores) ? $valores : [];
$planes = datos()['planes'];

$db = conexion_local();
$id = $id ?? (int)($_GET['editar'] ?? $_GET['eliminar'] ?? 0);
$confirmar = isset($_GET['eliminar']);
if ($confirmar) { requerir_rol(['admin']); }
if ($id && !$errores) {
    $q=$db->prepare('SELECT * FROM miembros WHERE id_miembro=?');
    $q->execute([$id]);
    $valores=$q->fetch(PDO::FETCH_ASSOC);
    if (!$valores) { http_response_code(404); exit('Miembro no disponible.'); }
}
$listado=$db->query("SELECT m.*, COALESCE(h.horas,0) AS horas FROM miembros m LEFT JOIN (SELECT id_miembro,SUM(TIMESTAMPDIFF(MINUTE,TIMESTAMP(fecha,inicio),TIMESTAMP(fecha,fin)))/60 AS horas FROM reservas WHERE estado='confirmada' AND EXTRACT(YEAR_MONTH FROM fecha)=EXTRACT(YEAR_MONTH FROM CURRENT_DATE) GROUP BY id_miembro) h USING(id_miembro) ORDER BY m.nombre");
$titulo = 'Miembros';
$descripcion = 'Registro y listado de miembros del coworking CoSpace.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Miembros</h1>
        <section class="eq01-seccion">
            <h2>Miembros registrados</h2>
            <table class="eq01-tabla">
                <caption>Miembros de CoSpace</caption>
                <thead>
                    <tr>
                        <th scope="col">N.º</th>
                        <th scope="col">Nombre</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Teléfono</th>
                        <th scope="col">Plan</th>
                        <th scope="col">Horas del mes</th><th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($listado as $fila): ?>
<tr>
<?php foreach (['id_miembro','nombre','correo','telefono','plan','horas'] as $campo): ?>
<td><?= e($fila[$campo] ?? '—') ?></td>
<?php endforeach; ?>
<td><a href="?editar=<?= e($fila['id_miembro']) ?>">Editar</a>
<?php if (rol_actual()==='admin'): ?><a href="?eliminar=<?= e($fila['id_miembro']) ?>">Eliminar</a><?php endif; ?></td></tr><?php endforeach; ?>
                </tbody>
            </table>
        </section>
        <section class="eq01-seccion">
            <h2><?= $confirmar ? 'Eliminar miembro' : ($id ? 'Editar miembro' : 'Registrar miembro') ?></h2>
            <?= mostrar_errores($errores) ?>
            <form action="procesar_secundaria.php" method="post" class="eq01-formulario" novalidate>
                <?= csrf_campo() ?>
<input type="hidden" name="id" value="<?= e($id) ?>">
<?php if ($confirmar): ?>
<p>¿Eliminar a <?= e($valores['nombre']) ?>?</p>
<button name="accion" value="eliminar">Confirmar eliminación</button>
<a href="secundaria_formulario.php">Volver</a>
<?php else: ?>
                <fieldset>
                    <legend>Datos del miembro</legend>
                    <label for="eq01-m-nombre">Nombre completo o razón social:</label>
                    <input type="text" id="eq01-m-nombre" name="nombre" value="<?= valor_anterior($valores, 'nombre') ?>" maxlength="100" required>
                    <?= error_campo($errores, 'nombre') ?>
                    <label for="eq01-m-correo">Correo electrónico:</label>
                    <input type="email" id="eq01-m-correo" name="correo" value="<?= valor_anterior($valores, 'correo') ?>" maxlength="80" required>
                    <?= error_campo($errores, 'correo') ?>
                    <label for="eq01-m-telefono">Teléfono (opcional):</label>
                    <input type="tel" id="eq01-m-telefono" name="telefono" value="<?= valor_anterior($valores, 'telefono') ?>" maxlength="15">
                    <?= error_campo($errores, 'telefono') ?>
                    <label for="eq01-m-plan">Plan:</label>
                    <select id="eq01-m-plan" name="plan" required>
                        <option value="">Seleccione…</option>
                        <?php foreach ($planes as $clave => $texto): ?>
                            <option value="<?= e($clave) ?>"<?= seleccionado($valores, 'plan', $clave) ?>><?= e($texto) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= error_campo($errores, 'plan') ?>
                    <button type="submit">Guardar miembro</button>
                </fieldset><?php endif; ?>
            </form>
        </section>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>

