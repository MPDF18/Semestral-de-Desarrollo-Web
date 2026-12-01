<?php
define('APP_ACCESO',true);
require __DIR__.'/includes/funciones.php';
require_once __DIR__.'/clases/Validador.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Allow: POST'); http_response_code(405); exit; }
requerir_rol(['admin','recepcion']);
if (!csrf_valido()) { http_response_code(403); exit('Formulario expirado.'); }
$id=filter_var($_POST['id'] ?? 0,FILTER_VALIDATE_INT,['options'=>['min_range'=>0]]);
if ($id===false) { http_response_code(400); exit('Identificador inválido.'); }
$borrar=($_POST['accion'] ?? '')==='eliminar';
if ($borrar) { requerir_rol(['admin']); }
$valores=[];
foreach (['nombre','correo','telefono','plan'] as $campo) { $valores[$campo]=trim(is_string($_POST[$campo] ?? null) ? $_POST[$campo] : ''); }
$v=new Validador();
if (!$borrar) {
    $v->longitud('nombre',$valores['nombre'],2,100,'Nombre');
    $v->requerido('nombre',$valores['nombre'],'Nombre');
    if ($valores['correo']!=='' || !$id) {
        $v->correo('correo',$valores['correo']);
        $v->longitud('correo',$valores['correo'],5,80,'Correo');
    }
    if ($valores['telefono']!=='') { $v->patron('telefono',$valores['telefono'],'/^[0-9+ -]{7,15}$/','Teléfono inválido.'); }
    if ($valores['plan']!=='' || !$id) { $v->enLista('plan',$valores['plan'],array_keys(datos()['planes']),'Plan'); }
}
$errores=$v->getErrores();
if (!$errores) {
    $db=conexion_local();
    try {
        $db->beginTransaction();
        if ($id || $borrar) {
            $q=$db->prepare('SELECT id_miembro FROM miembros WHERE id_miembro=? FOR UPDATE');
            $q->execute([$id]);
            if (!$q->fetchColumn()) { $db->rollBack(); http_response_code(404); exit('Miembro no disponible.'); }
        }
        if ($borrar) {
            $db->prepare('DELETE FROM miembros WHERE id_miembro=?')->execute([$id]);
            $accion='eliminar';
        } else {
            $args=[$valores['nombre'],$valores['correo'] ?: null,$valores['telefono'],$valores['plan'] ?: null];
            if ($id) {
                $args[]=$id;
                $db->prepare('UPDATE miembros SET nombre=?,correo=?,telefono=?,plan=? WHERE id_miembro=?')->execute($args);
                $accion='actualizar';
            } else {
                $db->prepare('INSERT INTO miembros(nombre,correo,telefono,plan) VALUES(?,?,?,?)')->execute($args);
                $id=(int)$db->lastInsertId();
                $accion='insertar';
            }
        }
        $db->prepare("INSERT INTO auditoria(id_usuario,accion,tabla,id_registro) SELECT id_usuario,?,'miembros',? FROM usuarios WHERE usuario=?")->execute([$accion,$id,usuario_actual()->getUsuario()]);
        $db->commit();
        aviso('Operación completada.');
        redirigir('secundaria_formulario.php');
    } catch (PDOException $e) {
        if ($db->inTransaction()) { $db->rollBack(); }
        error_log($e->getMessage());
        $codigo=$e->errorInfo[1] ?? 0;
        $errores['general']=match ($codigo) {
            1451, 1217=>'El miembro tiene reservas o una cuenta asociada. Se conserva su ficha.',
            1062=>'Este correo ya pertenece a otro miembro.',
            default=>'No se pudo guardar el cambio.'
        };
        if ($borrar) { http_response_code(409); exit(e($errores['general'])); }
    }
}
require __DIR__.'/secundaria_formulario.php';
