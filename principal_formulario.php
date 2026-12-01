<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
requerir_rol(['miembro', 'admin', 'recepcion']);

$errores = isset($errores) ? $errores : [];
$valores = isset($valores) ? $valores : [];
$db = conexion_local();
$miembros = $db->query('SELECT id_miembro,nombre FROM miembros ORDER BY nombre')->fetchAll(PDO::FETCH_KEY_PAIR);
$espacios = $db->query('SELECT id_espacio,nombre,capacidad FROM espacios ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC);
$usuario = usuario_actual();
$esAdmin = $usuario->getRol() !== 'miembro';
$hoy = date('Y-m-d');
$maxFecha = date('Y-m-d', strtotime('+90 days'));
$objetivo = $objetivo ?? limpiar($_GET['editar'] ?? '');
if ($objetivo !== '' && !$errores) {
    require_once __DIR__.'/includes/consulta_reservas.php';
    $q = $db->prepare("SELECT r.id_miembro miembro,r.id_espacio espacio,r.fecha,LEFT(r.inicio,5) inicio,LEFT(r.fin,5) fin,r.tipo_uso uso,r.personas,r.notas " . $origen . $alcance . " AND r.codigo=? AND r.estado IN ('pendiente','confirmada')");
    $q->execute(array_merge($parametros,[$objetivo]));
    $valores=$q->fetch(PDO::FETCH_ASSOC);
    if (!$valores) { http_response_code(404); exit('Reserva no disponible.'); }
}
$titulo = $objetivo === '' ? 'Nueva reserva' : 'Editar reserva';
$descripcion = 'Reserva un puesto, oficina, sala o la terraza de CoSpace.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1><?= e($titulo) ?></h1>
        <?= mostrar_errores($errores) ?>
        <form id="eq01-form-reserva" action="procesar_principal.php" method="post" class="eq01-formulario" novalidate>
            <?= csrf_campo() ?><input type="hidden" name="editar" value="<?= e($objetivo) ?>">
            <fieldset class="eq01-grupo">
                <legend>Datos de la reserva</legend>

                <?php if ($esAdmin): ?>
                <label for="eq01-miembro">Miembro:</label>
                <select id="eq01-miembro" name="miembro" required>
                    <option value="">Seleccione…</option>
                    <?php foreach ($miembros as $id => $nombre): ?>
                        <option value="<?= e($id) ?>"<?= seleccionado($valores, 'miembro', $id) ?>><?= e($nombre) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= error_campo($errores, 'miembro') ?>
                <?php endif; ?>

                <label for="eq01-espacio">Espacio:</label>
                <select id="eq01-espacio" name="espacio" required>
                    <option value="">Seleccione…</option>
                    <?php foreach ($espacios as $esp): ?>
                        <option value="<?= e($esp['id_espacio']) ?>"<?= seleccionado($valores,'espacio',$esp['id_espacio']) ?>><?= e($esp['nombre']) ?> (hasta <?= e($esp['capacidad']) ?>)</option>
                    <?php endforeach; ?>
                </select>
                <?= error_campo($errores, 'espacio') ?>

                <label for="eq01-fecha">Fecha:</label>
                <input type="date" id="eq01-fecha" name="fecha" value="<?= valor_anterior($valores, 'fecha') ?>" min="<?= e($hoy) ?>" max="<?= e($maxFecha) ?>" required>
                <?= error_campo($errores, 'fecha') ?>

                <label for="eq01-inicio">Hora de inicio</label>
                <input id="eq01-inicio" type="time" name="inicio" value="<?= valor_anterior($valores,'inicio') ?>" required>
                <label for="eq01-fin">Hora de fin</label>
                <input id="eq01-fin" type="time" name="fin" value="<?= valor_anterior($valores,'fin') ?>" required>
                <label for="eq01-uso">Tipo de uso</label>
                <select id="eq01-uso" name="uso" required>
                <?php foreach (['reunión','trabajo individual','evento'] as $uso): ?>
                    <option<?= seleccionado($valores,'uso',$uso) ?>><?= e($uso) ?></option>
                <?php endforeach; ?>
                </select>
                <label for="eq01-personas">Número de personas:</label>
                <input type="number" id="eq01-personas" name="personas" min="1" max="20" value="<?= valor_anterior($valores, 'personas', '1') ?>" required>
                <?= error_campo($errores, 'personas') ?>

                <label for="eq01-notas">Notas (opcional):</label>
                <textarea id="eq01-notas" name="notas" rows="3" maxlength="200"><?= valor_anterior($valores, 'notas') ?></textarea>
                <?= error_campo($errores, 'notas') ?>
            </fieldset>
            <button type="submit" class="eq01-boton">Guardar reserva</button>
            <p><a href="principal_listado.php">Volver a reservas</a></p>
        </form>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>


