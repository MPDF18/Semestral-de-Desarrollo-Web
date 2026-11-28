<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
requerir_rol(['miembro', 'admin']);

$errores = isset($errores) ? $errores : [];
$valores = isset($valores) ? $valores : [];
$d = datos();
$r = reglas();
$usuario = usuario_actual();
$esAdmin = $usuario->getRol() === 'admin';
$hoy = date('Y-m-d');
$maxFecha = date('Y-m-d', strtotime('+90 days'));
$miembroActual = $esAdmin ? (isset($valores['miembro']) ? (int) $valores['miembro'] : 0) : $usuario->getMiembroId();
$horasHoy = $miembroActual ? horas_salas_del_dia($miembroActual, $hoy) : 0;

$titulo = 'Nueva reserva';
$descripcion = 'Reserva un puesto, oficina, sala o la terraza de CoSpace.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Nueva reserva</h1>
        <p class="eq01-aviso">Reservas en bloques de <?= e($r['bloque_horas']) ?> hora(s), de <?= e($r['apertura']) ?> a <?= e($r['cierre']) ?>. Máximo <?= e($r['max_horas_dia']) ?> horas por día en salas de reuniones.</p>
        <?php if (!$esAdmin): ?>
        <p class="eq01-aviso">Horas de sala usadas hoy: <strong><?= e($horasHoy) ?> de <?= e($r['max_horas_dia']) ?></strong>.</p>
        <?php endif; ?>
        <?= mostrar_errores($errores) ?>
        <form id="eq01-form-reserva" action="procesar_principal.php" method="post" class="eq01-formulario" novalidate>
            <?= csrf_campo() ?>
            <fieldset class="eq01-grupo">
                <legend>Datos de la reserva</legend>

                <?php if ($esAdmin): ?>
                <label for="eq01-miembro">Miembro:</label>
                <select id="eq01-miembro" name="miembro" required>
                    <option value="">Seleccione…</option>
                    <?php foreach (miembros_todos() as $id => $m): ?>
                        <option value="<?= e($id) ?>"<?= seleccionado($valores, 'miembro', $id) ?>><?= e($m['nombre'] . ' ' . $m['apellido']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= error_campo($errores, 'miembro') ?>
                <?php endif; ?>

                <label for="eq01-espacio">Espacio:</label>
                <select id="eq01-espacio" name="espacio" required>
                    <option value="">Seleccione…</option>
                    <?php foreach ($d['tipos'] as $clave => $nombreTipo): ?>
                    <optgroup label="<?= e($nombreTipo) ?>">
                        <?php foreach ($d['espacios'] as $id => $esp): ?>
                            <?php if ($esp['tipo'] === $clave): ?>
                            <option value="<?= e($id) ?>"<?= seleccionado($valores, 'espacio', $id) ?>><?= e($esp['nombre']) ?> (hasta <?= e($esp['capacidad']) ?>)</option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </optgroup>
                    <?php endforeach; ?>
                </select>
                <?= error_campo($errores, 'espacio') ?>

                <label for="eq01-fecha">Fecha:</label>
                <input type="date" id="eq01-fecha" name="fecha" value="<?= valor_anterior($valores, 'fecha') ?>" min="<?= e($hoy) ?>" max="<?= e($maxFecha) ?>" required>
                <?= error_campo($errores, 'fecha') ?>

                <label for="eq01-bloque-horario">Bloque horario:</label>
                <select id="eq01-bloque-horario" name="bloque" required>
                    <option value="">Seleccione…</option>
                    <?php foreach (bloques_validos() as $inicio => $texto): ?>
                        <option value="<?= e($inicio) ?>"<?= seleccionado($valores, 'bloque', $inicio) ?>><?= e($texto) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= error_campo($errores, 'bloque') ?>

                <label for="eq01-personas">Número de personas:</label>
                <input type="number" id="eq01-personas" name="personas" min="1" max="20" value="<?= valor_anterior($valores, 'personas', '1') ?>" required>
                <?= error_campo($errores, 'personas') ?>

                <label for="eq01-codigo">Código de reserva (lo asigna el sistema):</label>
                <input type="text" id="eq01-codigo" value="<?= e(siguiente_codigo()) ?>" readonly aria-readonly="true">

                <label for="eq01-notas">Notas (opcional):</label>
                <textarea id="eq01-notas" name="notas" rows="3" maxlength="200"><?= valor_anterior($valores, 'notas') ?></textarea>
                <?= error_campo($errores, 'notas') ?>
            </fieldset>
            <button type="submit" class="eq01-boton">Reservar</button>
            <p><a href="principal_listado.php">Volver a reservas</a></p>
        </form>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
