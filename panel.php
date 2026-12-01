<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
requerir_rol(['admin']);

$errores = isset($errores) ? $errores : [];
$r = reglas();
$valores = isset($valores) ? $valores : $r;
$db = conexion_local();
$confirmadas = (int) $db->query("SELECT COUNT(*) FROM reservas WHERE estado='confirmada'")->fetchColumn();
$totalMiembros = (int) $db->query('SELECT COUNT(*) FROM miembros')->fetchColumn();
$deHoy = $db->query("SELECT r.codigo, m.nombre AS miembro, e.nombre AS espacio, LEFT(r.inicio,5) AS inicio, LEFT(r.fin,5) AS fin, r.estado
    FROM reservas r JOIN miembros m USING (id_miembro) JOIN espacios e USING (id_espacio)
    WHERE r.fecha = CURRENT_DATE AND r.estado <> 'cancelada' ORDER BY r.inicio")->fetchAll(PDO::FETCH_ASSOC);

$titulo = 'Panel de administración';
$descripcion = 'Panel de administración de CoSpace.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Panel de administración</h1>
        <section class="eq01-seccion">
            <h2>Resumen</h2>
            <ul>
                <li>Reservas confirmadas: <strong><?= e($confirmadas) ?></strong></li>
                <li>Miembros registrados: <strong><?= e($totalMiembros) ?></strong></li>
                <li>Reservas de hoy: <strong><?= e(count($deHoy)) ?></strong></li>
            </ul>
        </section>
        <section class="eq01-seccion">
            <h2>Gestión de reservas</h2>
            <ul>
                <li><a href="principal_listado.php">Ver todas las reservas</a></li>
                <li><a href="principal_formulario.php">Crear nueva reserva</a></li>
                <li><a href="secundaria_formulario.php">Gestionar miembros</a></li>
            </ul>
        </section>
        <section class="eq01-seccion">
            <h2>Reservas de hoy</h2>
            <table class="eq01-tabla">
                <caption>Reservas programadas para hoy</caption>
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Miembro</th>
                        <th scope="col">Espacio</th>
                        <th scope="col">Horario</th>
                        <th scope="col">Estado</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($deHoy as $res): ?>
                    <tr>
                        <td><?= e($res['codigo']) ?></td>
                        <td><?= e($res['miembro']) ?></td>
                        <td><?= e($res['espacio']) ?></td>
                        <td><?= e($res['inicio']) ?> – <?= e($res['fin']) ?></td>
                        <td><?= e(etiqueta_estado($res['estado'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$deHoy): ?>
                    <tr><td colspan="5">No hay reservas para hoy.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </section>
        <section class="eq01-seccion">
            <h2>Configuración</h2>
            <?= mostrar_errores($errores) ?>
            <form action="procesar_panel.php" method="post" class="eq01-formulario" novalidate>
                <?= csrf_campo() ?>
                <fieldset>
                    <legend>Reglas de reserva de salas</legend>
                    <label for="eq01-bloque">Duración del bloque (horas, de 1 a 4):</label>
                    <input type="number" id="eq01-bloque" name="bloque_horas" min="1" max="4" value="<?= valor_anterior($valores, 'bloque_horas') ?>" required>
                    <?= error_campo($errores, 'bloque_horas') ?>
                    <label for="eq01-hora-inicio">Hora de apertura:</label>
                    <input type="time" id="eq01-hora-inicio" name="apertura" value="<?= valor_anterior($valores, 'apertura') ?>" required>
                    <?= error_campo($errores, 'apertura') ?>
                    <label for="eq01-hora-fin">Hora de cierre:</label>
                    <input type="time" id="eq01-hora-fin" name="cierre" value="<?= valor_anterior($valores, 'cierre') ?>" required>
                    <?= error_campo($errores, 'cierre') ?>
                    <label for="eq01-max-horas">Máximo de horas por miembro al día (de 1 a 12):</label>
                    <input type="number" id="eq01-max-horas" name="max_horas_dia" min="1" max="12" value="<?= valor_anterior($valores, 'max_horas_dia') ?>" required>
                    <?= error_campo($errores, 'max_horas_dia') ?>
                    <label for="eq01-limpieza">Tiempo libre para limpieza entre reservas de una sala (minutos, de 0 a 240):</label>
                    <input type="number" id="eq01-limpieza" name="limpieza_minutos" min="0" max="240" step="15" value="<?= valor_anterior($valores, 'limpieza_minutos') ?>" required>
                    <?= error_campo($errores, 'limpieza_minutos') ?>
                </fieldset>
                <fieldset>
                    <legend>Opciones de configuración</legend>
                    <label for="eq01-zona">Zona horaria:</label>
                    <select id="eq01-zona" name="zona">
                        <option value="utc"<?= seleccionado($valores, 'zona', 'utc') ?>>UTC</option>
                        <option value="local"<?= seleccionado($valores, 'zona', 'local') ?>>Local</option>
                    </select>
                    <?= error_campo($errores, 'zona') ?>
                    <label for="eq01-idioma">Idioma de la interfaz:</label>
                    <select id="eq01-idioma" name="idioma">
                        <option value="es"<?= seleccionado($valores, 'idioma', 'es') ?>>Español</option>
                        <option value="en"<?= seleccionado($valores, 'idioma', 'en') ?>>Inglés</option>
                    </select>
                    <?= error_campo($errores, 'idioma') ?>
                    <button type="submit">Guardar cambios</button>
                </fieldset>
            </form>
        </section>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
