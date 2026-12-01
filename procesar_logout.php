<?php
defined('APP_ACCESO') || define('APP_ACCESO', true);
require_once __DIR__ . '/includes/funciones.php';

// Cerrar sesión cambia el estado, por eso solo se acepta por POST con token.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valido()) {
    redirigir('index.php');
}
$_SESSION = [];
session_destroy();
session_start();
aviso('Cerraste sesión correctamente.');
redirigir('index.php');
