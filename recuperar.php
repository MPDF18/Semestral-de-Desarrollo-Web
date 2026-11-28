<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
$errores = isset($errores) ? $errores : [];
$valores = isset($valores) ? $valores : [];
$titulo = 'Recuperar contraseña';
$descripcion = 'Recuperar contraseña para acceder a tu cuenta.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Recuperar contraseña</h1>
        <?= mostrar_errores($errores) ?>
        <form action="procesar_recuperar.php" method="post" class="eq01-formulario" novalidate>
            <?= csrf_campo() ?>
            <fieldset>
                <legend>Recupera tu contraseña</legend>
                <label for="eq01-email">Correo electrónico:</label>
                <input type="email" id="eq01-email" name="email" value="<?= valor_anterior($valores, 'email') ?>" maxlength="80" autocomplete="email" required>
                <button type="submit">Enviar enlace de recuperación</button>
                <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a>.</p>
            </fieldset>
        </form>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
