<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/clases/Miembro.php';
requerir_rol(['miembro', 'admin']);

$usuario = usuario_actual();
$miembros = miembros_todos();
$miembro = ($usuario->getMiembroId() !== null && isset($miembros[$usuario->getMiembroId()]))
    ? Miembro::desdeArreglo($usuario->getMiembroId(), $miembros[$usuario->getMiembroId()])
    : null;
$planes = datos()['planes'];
$mias = [];
if ($miembro) {
    foreach (reservas_todas() as $res) {
        if ($res['miembro_id'] === $miembro->getId()) { $mias[] = $res; }
    }
}

$titulo = 'Mi perfil';
$descripcion = 'Gestiona tu perfil en CoSpace.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Mi perfil</h1>
        <section class="eq01-seccion">
            <h2>Información personal</h2>
            <dl class="eq01-datos">
                <dt>Nombre</dt>
                <dd><?= e($usuario->getNombre()) ?></dd>
                <dt>Correo electrónico</dt>
                <dd><?= e($usuario->getCorreo()) ?></dd>
                <dt>Usuario</dt>
                <dd><?= e($usuario->getUsuario()) ?></dd>
                <dt>Rol</dt>
                <dd><?= e($usuario->getRol() === 'admin' ? 'Administrador' : 'Miembro') ?></dd>
            </dl>
        </section>

        <?php if ($miembro): ?>
        <section class="eq01-seccion">
            <h2>Mi membresía</h2>
            <p>Plan: <strong><?= e(isset($planes[$miembro->getPlan()]) ? $planes[$miembro->getPlan()] : $miembro->getPlan()) ?></strong>. Horas usadas este mes: <strong><?= e($miembro->getHorasMes()) ?></strong>.</p>
        </section>

        <section class="eq01-seccion">
            <h2>Mis reservas</h2>
            <table class="eq01-tabla">
                <caption>Reservas a mi nombre</caption>
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Espacio</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Hora</th>
                        <th scope="col">Estado</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($mias as $res): ?>
                    <tr>
                        <td><a href="principal_detalle.php?codigo=<?= e(urlencode($res['codigo'])) ?>"><?= e($res['codigo']) ?></a></td>
                        <td><?= e(nombre_espacio($res['espacio'])) ?></td>
                        <td><?= e(formatear_fecha_corta($res['fecha'])) ?></td>
                        <td><?= e($res['bloque']) ?></td>
                        <td><?= e(ucfirst($res['estado'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$mias): ?>
                    <tr><td colspan="5">Todavía no tienes reservas.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </section>
        <?php endif; ?>

        <section class="eq01-seccion">
            <h2>Cuenta</h2>
            <ul>
                <li><a href="recuperar.php">Cambiar contraseña</a></li>
                <li><a href="cancelacion.php">Cancelar una reserva</a></li>
            </ul>
        </section>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
