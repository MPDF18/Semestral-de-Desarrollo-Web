<?php
define('APP_ACCESO',true);
require __DIR__.'/includes/funciones.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Allow: POST'); http_response_code(405); exit; }
requerir_rol(['admin','recepcion','miembro']);
if (!csrf_valido()) { http_response_code(403); exit('Formulario expirado.'); }
$accion=limpiar($_POST['accion'] ?? '');
if ($accion==='eliminar') { requerir_rol(['admin']); }
$q=conexion_local()->prepare('CALL sp_cerrar_reserva(?,?,?)');
try {
    $q->execute([usuario_actual()->getUsuario(),limpiar($_POST['codigo'] ?? ''),$accion]);
    $q->closeCursor();
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(409);
    exit('No fue posible completar la operación.');
}
aviso('Operación completada.');
redirigir('principal_listado.php');
