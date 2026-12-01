<?php
defined('APP_ACCESO') or exit('Acceso denegado');
// Encabezado común: cada página define $titulo y $descripcion antes de incluirlo.
require_once __DIR__ . '/funciones.php';
$titulo = isset($titulo) ? $titulo : 'CoSpace';
$descripcion = isset($descripcion) ? $descripcion : 'CoSpace, coworking con reserva de espacios en línea.';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($descripcion) ?>">
    <title><?= e($titulo) ?> | CoSpace</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <a class="eq01-saltar" href="#contenido">Saltar al contenido</a>
    <header class="eq01-encabezado">
        <img src="img/logo.png" alt="Logo de CoSpace" width="100" height="100" class="eq01-logo">
        <?php require_once __DIR__ . '/menu.php'; ?>
    </header>
    <?php if (!empty($_SESSION['aviso'])): ?>
        <p class="eq01-aviso eq01-aviso-global" role="status"><?= e($_SESSION['aviso']) ?></p>
        <?php unset($_SESSION['aviso']); ?>
    <?php endif; ?>
