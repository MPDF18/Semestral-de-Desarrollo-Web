<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
$errores = isset($errores) ? $errores : [];
$valores = isset($valores) ? $valores : [];
$titulo = 'Registro';
$descripcion = 'Regístrate en CoSpace para gestionar tus espacios de trabajo.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Registro de usuario</h1>
        <?= mostrar_errores($errores) ?>
        <form action="procesar_registro.php" method="post" class="eq01-formulario" novalidate>
            <?= csrf_campo() ?>
            <fieldset>
                <legend>Crear una nueva cuenta</legend>
                <label for="eq01-nombre">Nombre:</label>
                <input type="text" id="eq01-nombre" name="nombre" value="<?= valor_anterior($valores, 'nombre') ?>" maxlength="40" autocomplete="given-name" required>
                <?= error_campo($errores, 'nombre') ?>
                <label for="eq01-apellido">Apellido:</label>
                <input type="text" id="eq01-apellido" name="apellido" value="<?= valor_anterior($valores, 'apellido') ?>" maxlength="40" autocomplete="family-name" required>
                <?= error_campo($errores, 'apellido') ?>
                <label for="eq01-email">Correo electrónico:</label>
                <input type="email" id="eq01-email" name="email" value="<?= valor_anterior($valores, 'email') ?>" maxlength="80" autocomplete="email" required>
                <?= error_campo($errores, 'email') ?>
                <label for="eq01-usuario">Usuario:</label>
                <input type="text" id="eq01-usuario" name="usuario" value="<?= valor_anterior($valores, 'usuario') ?>" maxlength="20" autocomplete="username" required>
                <?= error_campo($errores, 'usuario') ?>
                <label for="eq01-contrasena">Contraseña (mínimo 8, con letras y números):</label>
                <input type="password" id="eq01-contrasena" name="contrasena" maxlength="72" autocomplete="new-password" required>
                <?= error_campo($errores, 'contrasena') ?>
                <label for="eq01-contrasena2">Repite la contraseña:</label>
                <input type="password" id="eq01-contrasena2" name="contrasena2" maxlength="72" autocomplete="new-password" required>
                <?= error_campo($errores, 'contrasena2') ?>
                <button type="submit">Registrarse</button>
                <p>¿Ya tienes una cuenta? <a href="login.php">Inicia sesión aquí</a>.</p>
            </fieldset>
        </form>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
