<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/clases/Miembro.php';
requerir_rol(['admin']);

$errores = isset($errores) ? $errores : [];
$valores = isset($valores) ? $valores : [];
$planes = datos()['planes'];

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
                        <th scope="col">Horas del mes</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach (miembros_todos() as $id => $datosMiembro):
                    $m = Miembro::desdeArreglo($id, $datosMiembro); ?>
                    <tr>
                        <td><?= e($m->getId()) ?></td>
                        <td><?= e($m->nombreCompleto()) ?></td>
                        <td><?= e($m->getCorreo()) ?></td>
                        <td><?= e($m->getTelefono() !== '' ? $m->getTelefono() : '—') ?></td>
                        <td><?= e(isset($planes[$m->getPlan()]) ? $planes[$m->getPlan()] : $m->getPlan()) ?></td>
                        <td><?= e($m->getHorasMes()) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>
        <section class="eq01-seccion">
            <h2>Registrar un miembro</h2>
            <?= mostrar_errores($errores) ?>
            <form action="procesar_secundaria.php" method="post" class="eq01-formulario" novalidate>
                <?= csrf_campo() ?>
                <fieldset>
                    <legend>Datos del miembro</legend>
                    <label for="eq01-m-nombre">Nombre:</label>
                    <input type="text" id="eq01-m-nombre" name="nombre" value="<?= valor_anterior($valores, 'nombre') ?>" maxlength="40" required>
                    <?= error_campo($errores, 'nombre') ?>
                    <label for="eq01-m-apellido">Apellido:</label>
                    <input type="text" id="eq01-m-apellido" name="apellido" value="<?= valor_anterior($valores, 'apellido') ?>" maxlength="40" required>
                    <?= error_campo($errores, 'apellido') ?>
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
                    <button type="submit">Registrar miembro</button>
                </fieldset>
            </form>
        </section>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
