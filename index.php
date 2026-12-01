<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
$titulo = 'Inicio';
$descripcion = 'CoSpace: reserva puestos de trabajo y salas de reuniones en nuestro coworking.';
require_once __DIR__ . '/includes/encabezado.php';
$r = reglas();
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Bienvenido a CoSpace</h1>
        <p>En CoSpace ofrecemos un espacio de trabajo flexible y colaborativo para profesionales y empresas. Reserva tu puesto de trabajo o sala de reuniones de manera sencilla y eficiente.</p>
        <figure class="eq01-figura">
            <img src="img/plano.png" alt="Plano de CoSpace con 3 oficinas privadas, 2 salas de reuniones, 20 puestos flexibles, recepción y terraza" width="800" height="450">
            <figcaption>Distribución de los espacios reservables de CoSpace.</figcaption>
        </figure>
        <section class="eq01-seccion">
            <h2>Servicios</h2>
            <ul>
                <li>Puestos de trabajo compartidos</li>
                <li>Salas de reuniones equipadas</li>
                <li>Oficinas privadas</li>
                <li>Terraza para compartir</li>
            </ul>
        </section>
        <section class="eq01-seccion">
            <h2>Cómo funciona</h2>
            <ol>
                <li><a href="registro.php">Regístrate</a> en nuestra plataforma.</li>
                <li>Explora los <a href="principal_listado.php">espacios y reservas</a> disponibles.</li>
                <li>Realiza tu reserva en línea.</li>
                <li>Disfruta de tu espacio de trabajo.</li>
            </ol>
            <p class="eq01-aviso">Las salas de reuniones se reservan en bloques de <?= e($r['bloque_horas']) ?> hora(s), de <?= e($r['apertura']) ?> a <?= e($r['cierre']) ?>, con un máximo de <?= e($r['max_horas_dia']) ?> horas por miembro al día. Entre dos reservas de la misma sala quedan <?= e($r['limpieza_minutos']) ?> minutos libres para limpieza.</p>
        </section>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
