<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';
require_once __DIR__ . '/clases/Validador.php';
require_once __DIR__ . '/includes/consulta_reservas.php';

// Búsqueda y filtro por GET. Todo lo recibido se valida y nunca modifica datos.
$tipos = conexion_local()->query("SELECT nombre, nombre FROM tipos_espacio")->fetchAll(PDO::FETCH_KEY_PAIR);

$buscar = limpiar(isset($_GET['buscar']) ? $_GET['buscar'] : '');
$tipo = limpiar(isset($_GET['tipo']) ? $_GET['tipo'] : '');
$desde = limpiar(isset($_GET['desde']) ? $_GET['desde'] : '');
$hasta = limpiar(isset($_GET['hasta']) ? $_GET['hasta'] : '');

$v = new Validador();
if ($buscar !== '') {
    $v->longitud('buscar', $buscar, 1, 80, 'Buscar');
}
if ($tipo !== '') {
    $v->enLista('tipo', $tipo, array_keys($tipos), 'Tipo de espacio');
}
if ($desde !== '') {
    $v->fecha('desde', $desde, 'Fecha desde');
}
if ($hasta !== '') {
    $v->fecha('hasta', $hasta, 'Fecha hasta');
}
if ($desde !== '' && $hasta !== '' && !$v->hayErrores() && $desde > $hasta) {
    $v->agregarError('hasta', 'La fecha «hasta» no puede ser anterior a la fecha «desde».');
}
$errores = $v->getErrores();
// Un filtro con error se ignora; los demás siguen funcionando.
if (isset($errores['buscar'])) { $buscar = ''; }
if (isset($errores['tipo'])) { $tipo = ''; }
if (isset($errores['desde']) || isset($errores['hasta'])) { $desde = ''; $hasta = ''; }

$where = $alcance;
$params = $parametros;
foreach (['r.fecha >= ?' => $desde, 'r.fecha <= ?' => $hasta, 't.nombre = ?' => $tipo] as $condicion => $valor) {
    if ($valor !== null && $valor !== '') {
        $where .= ' AND ' . $condicion;
        $params[] = $valor;
    }
}
if ($buscar !== '') {
    $where .= ' AND (LOCATE(?, m.nombre) > 0 OR LOCATE(?, CONVERT(r.codigo USING utf8mb4)) > 0)';
    $params[] = $buscar;
    $params[] = $buscar;
}
$count = conexion_local()->prepare('SELECT COUNT(*) ' . $origen . $where);
$count->execute($params);
$total = (int)$count->fetchColumn();
$paginas = max(1, (int)ceil($total / 5));
$pagina = min($paginas, max(1, (int)($_GET['pagina'] ?? 1)));
$query = conexion_local()->prepare($columnas . $origen . $where . ' ORDER BY r.fecha, r.inicio, r.codigo LIMIT ? OFFSET ?');
foreach ($params as $i => $valor) {
    $query->bindValue($i + 1, $valor);
}
$query->bindValue(count($params) + 1, 5, PDO::PARAM_INT);
$query->bindValue(count($params) + 2, ($pagina - 1) * 5, PDO::PARAM_INT);
$query->execute();
$pag = ['total' => $total, 'paginas' => $paginas, 'pagina' => $pagina, 'items' => $query->fetchAll(PDO::FETCH_ASSOC)];
$filtrosActivos = array_filter(['buscar' => $buscar, 'tipo' => $tipo, 'desde' => $desde, 'hasta' => $hasta], 'strlen');


function enlace_pagina($filtros, $n)
{
    return 'principal_listado.php?' . http_build_query($filtros + ['pagina' => $n]);
}

$titulo = 'Reservas';
$descripcion = 'Listado de reservas de CoSpace con búsqueda por miembro o código y filtro por tipo de espacio y fechas.';
require_once __DIR__ . '/includes/encabezado.php';
?>
    <main class="eq01-contenido" id="contenido">
        <h1>Reservas</h1>
        <?= mostrar_errores($errores) ?>
        <section class="eq01-seccion">
            <h2>Buscar y filtrar</h2>
            <div class="eq01-filtros">
                <!-- Formulario GET 1: búsqueda por miembro o código -->
                <form action="principal_listado.php" method="get" class="eq01-formulario">
                    <fieldset>
                        <legend>Búsqueda</legend>
                        <label for="eq01-buscar">Miembro o código de reserva:</label>
                        <input type="search" id="eq01-buscar" name="buscar" value="<?= e($buscar) ?>" placeholder="Ej. Juan Pérez o CS-0101" maxlength="80">
                        <?php foreach (['tipo' => $tipo, 'desde' => $desde, 'hasta' => $hasta] as $k => $val): ?>
                            <?php if ($val !== ''): ?><input type="hidden" name="<?= e($k) ?>" value="<?= e($val) ?>"><?php endif; ?>
                        <?php endforeach; ?>
                        <button type="submit" class="eq01-boton">Buscar</button>
                    </fieldset>
                </form>
                <!-- Formulario GET 2: filtro combinado por tipo de espacio y rango de fechas -->
                <form action="principal_listado.php" method="get" class="eq01-formulario">
                    <fieldset>
                        <legend>Filtro</legend>
                        <label for="eq01-filtro">Tipo de espacio:</label>
                        <select id="eq01-filtro" name="tipo">
                            <option value="">Todos</option>
                            <?php foreach ($tipos as $clave => $nombre): ?>
                                <option value="<?= e($clave) ?>"<?= $tipo === $clave ? ' selected' : '' ?>><?= e($nombre) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <label for="eq01-desde">Desde:</label>
                        <input type="date" id="eq01-desde" name="desde" value="<?= e($desde) ?>">
                        <label for="eq01-hasta">Hasta:</label>
                        <input type="date" id="eq01-hasta" name="hasta" value="<?= e($hasta) ?>">
                        <?php if ($buscar !== ''): ?><input type="hidden" name="buscar" value="<?= e($buscar) ?>"><?php endif; ?>
                        <button type="submit" class="eq01-boton">Filtrar</button>
                    </fieldset>
                </form>
            </div>
            <?php if ($filtrosActivos): ?>
                <p><a href="principal_listado.php">Quitar filtros</a></p>
            <?php endif; ?>
        </section>
        <section class="eq01-seccion">
            <h2>Todas las reservas</h2>
            <table class="eq01-tabla">
                <caption>Reservas registradas en CoSpace (<?= e($pag['total']) ?> en total)</caption>
                <thead>
                    <tr>
                        <th scope="col">Código</th>
                        <th scope="col">Miembro</th>
                        <th scope="col">Espacio</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Horario</th>
                        <th scope="col">Estado</th>
                        <th scope="col">Acción</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($pag['items'] as $fila):
                     ?>
                    <tr>
                        <td><?= e($fila['codigo']) ?></td>
                        <td><?= e($fila['miembro']) ?></td>
                        <td><?= e($fila['espacio']) ?></td>
                        <td><time datetime="<?= e($fila['fecha']) ?>"><?= e(formatear_fecha_corta($fila['fecha'])) ?></time></td>
                        <td><?= e($fila['inicio']) ?> – <?= e($fila['fin']) ?></td>
                        <td class="<?= $fila['estado'] === 'cancelada' ? 'eq01-estado-cancelada' : '' ?>"><?= e(etiqueta_estado($fila['estado'])) ?></td>
                        <td><a href="principal_detalle.php?codigo=<?= e(urlencode($fila['codigo'])) ?>">Ver detalle</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$pag['items']): ?>
                    <tr><td colspan="7">No hay reservas que coincidan con tu búsqueda.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
            <nav class="eq01-paginacion" aria-label="Paginación">
                <?php if ($pag['pagina'] > 1): ?>
                    <a href="<?= e(enlace_pagina($filtrosActivos, $pag['pagina'] - 1)) ?>">&laquo; Anterior</a>
                <?php endif; ?>
                <span class="eq01-actual">Página <?= e($pag['pagina']) ?> de <?= e($pag['paginas']) ?></span>
                <?php if ($pag['pagina'] < $pag['paginas']): ?>
                    <a href="<?= e(enlace_pagina($filtrosActivos, $pag['pagina'] + 1)) ?>">Siguiente &raquo;</a>
                <?php endif; ?>
            </nav>
        </section>
    </main>
<?php require_once __DIR__ . '/includes/pie.php'; ?>

