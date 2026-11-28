<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
$errores = isset($errores) ? $errores : [];
$valores = isset($valores) ? $valores : [];
$titulo = 'Iniciar sesión';
$descripcion = 'Iniciar sesión en CoSpace para gestionar tus espacios de trabajo.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Iniciar sesión</h1>
        <?= mostrar_errores($errores) ?>
        <form action="procesar_login.php" method="post" class="eq01-formulario" novalidate>
            <?= csrf_campo() ?>
            <fieldset>
                <legend>Acceso a tu cuenta</legend>
                <label for="eq01-usuario">Usuario o correo electrónico:</label>
                <input type="text" id="eq01-usuario" name="usuario" value="<?= valor_anterior($valores, 'usuario') ?>" maxlength="80" autocomplete="username" required>
                <label for="eq01-contrasena">Contraseña:</label>
                <input type="password" id="eq01-contrasena" name="contrasena" maxlength="72" autocomplete="current-password" required>
                <button type="submit">Iniciar sesión</button>
                <p>¿No tienes una cuenta? <a href="registro.php">Regístrate aquí</a>.</p>
                <p>¿Olvidaste tu contraseña? <a href="recuperar.php">Recupérala aquí</a>.</p>
            </fieldset>
        </form>
        <aside class="eq01-aviso">
            <p><strong>Usuarios de demostración</strong> (proyecto sin base de datos):</p>
            <ul>
                <li>Administrador: <code>admin</code> / <code>Admin2026!</code></li>
                <li>Miembro: <code>jperez</code> / <code>Miembro2026!</code></li>
            </ul>
        </aside>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
