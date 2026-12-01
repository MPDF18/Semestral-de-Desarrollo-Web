<?php
defined('APP_ACCESO') or exit('Acceso denegado');
// Menú según el rol del usuario: visitante, miembro o admin.
$rolMenu = rol_actual();
$paginaActual = basename($_SERVER['SCRIPT_NAME']);

$opciones = [
    ['index.php', 'Inicio', ['visitante', 'miembro', 'admin']],
    ['principal_listado.php', 'Reservas', ['miembro', 'admin', 'recepcion']],
    ['principal_formulario.php', 'Nueva reserva', ['miembro', 'admin', 'recepcion']],
    ['secundaria_formulario.php', 'Miembros', ['admin', 'recepcion']],
    ['reporte_horas.php', 'Reporte de horas', ['admin', 'recepcion']],
    ['panel.php', 'Panel', ['admin']],
    ['perfil.php', 'Mi perfil', ['miembro', 'admin']],
    ['login.php', 'Iniciar sesión', ['visitante']],
    ['registro.php', 'Registrarse', ['visitante']],
];
?>
        <nav class="eq01-menu" aria-label="Menú principal">
            <ul>
<?php foreach ($opciones as $op): ?>
<?php if (in_array($rolMenu, $op[2], true)): ?>
                <li><a href="<?= e($op[0]) ?>"<?= $paginaActual === $op[0] ? ' aria-current="page"' : '' ?>><?= e($op[1]) ?></a></li>
<?php endif; ?>
<?php endforeach; ?>
<?php if ($rolMenu !== 'visitante'): ?>
                <li>
                    <form action="procesar_logout.php" method="post" class="eq01-form-salir">
                        <?= csrf_campo() ?>
                        <button type="submit">Cerrar sesión</button>
                    </form>
                </li>
<?php endif; ?>
            </ul>
        </nav>



