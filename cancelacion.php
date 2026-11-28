<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
requerir_rol(['miembro', 'admin']);

$errores = isset($errores) ? $errores : [];
$valores = isset($valores) ? $valores : [];
// Si llega ?codigo=XX-0000 por GET solo se usa para rellenar el formulario (no cambia datos).
if (!isset($valores['codigo'])) {
    $valores['codigo'] = strtoupper(limpiar(isset($_GET['codigo']) ? $_GET['codigo'] : ''));
}
$fila = preg_match('/^[A-Z]{2}-[0-9]{4}$/', $valores['codigo']) ? buscar_reserva($valores['codigo']) : null;
$bloqueHoras = reglas()['bloque_horas'];

$titulo = 'Cancelar reserva';
$descripcion = 'Consulta y cancela una reserva en CoSpace.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Cancelar reserva</h1>
        <?php if ($fila): ?>
        <section class="eq01-seccion">
            <h2>Datos de la reserva</h2>
            <dl class="eq01-datos">
                <dt>Código</dt>
                <dd><?= e($fila['codigo']) ?></dd>
                <dt>Espacio</dt>
                <dd><?= e(nombre_espacio($fila['espacio'])) ?></dd>
                <dt>Fecha</dt>
                <dd><?= e(formatear_fecha($fila['fecha'])) ?></dd>
                <dt>Horario</dt>
                <dd><?= e($fila['bloque']) ?> a <?= e(minutos_a_hora(hora_a_minutos($fila['bloque']) + $bloqueHoras * 60)) ?></dd>
                <dt>Estado</dt>
                <dd><?= e(ucfirst($fila['estado'])) ?></dd>
            </dl>
        </section>
        <?php endif; ?>
        <section class="eq01-seccion">
            <h2>Cancelar reserva</h2>
            <?= mostrar_errores($errores) ?>
            <form id="eq01-form-cancelar" action="procesar_cancelacion.php" method="post" class="eq01-formulario" novalidate>
                <?= csrf_campo() ?>
                <fieldset>
                    <legend>Confirmar cancelación</legend>

                    <label for="eq01-codigo-cancelar">Código de la reserva (2 letras, guion y 4 números):</label>
                    <input type="text" id="eq01-codigo-cancelar" name="codigo" value="<?= valor_anterior($valores, 'codigo') ?>" maxlength="7" placeholder="CS-0101" required>
                    <?= error_campo($errores, 'codigo') ?>

                    <label for="eq01-motivo">Motivo de la cancelación:</label>
                    <select id="eq01-motivo" name="motivo" required>
                        <option value="">Seleccione…</option>
                        <?php foreach (datos()['motivos_cancelacion'] as $clave => $texto): ?>
                            <option value="<?= e($clave) ?>"<?= seleccionado($valores, 'motivo', $clave) ?>><?= e($texto) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= error_campo($errores, 'motivo') ?>

                    <label for="eq01-comentario">Comentario (opcional):</label>
                    <textarea id="eq01-comentario" name="comentario" rows="3" maxlength="200"><?= valor_anterior($valores, 'comentario') ?></textarea>
                    <?= error_campo($errores, 'comentario') ?>

                    <label for="eq01-confirmar">
                        <input type="checkbox" id="eq01-confirmar" name="confirmar" value="si"<?= seleccionado($valores, 'confirmar', 'si') ? ' checked' : '' ?> required>
                        Entiendo que el espacio quedará libre para otras personas.
                    </label>
                    <?= error_campo($errores, 'confirmar') ?>

                    <button type="submit" class="eq01-boton">Cancelar reserva</button>
                </fieldset>
            </form>
            <p><a href="principal_listado.php">Volver a reservas</a></p>
        </section>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
