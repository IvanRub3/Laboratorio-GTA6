<?php
require_once 'includes/config.php';
include 'includes/datos.php';

// Recoger datos del formulario
$nombre       = trim($_POST['nombre'] ?? '');
$dificultad   = trim($_POST['dificultad'] ?? '');
$protagonista = trim($_POST['protagonista'] ?? '');
$comentario   = trim($_POST['comentario'] ?? '');

// Validación básica (incluye el campo comentario de la Mejora 4)
if (empty($nombre) || empty($dificultad) || empty($protagonista) || empty($comentario)) {
    header('Location: index.php?error=' . urlencode('Todos los campos son obligatorios'));
    exit;
}

// Si todo es válido, redirigir a resultados con los parámetros por GET
$parametros = http_build_query([
    'nombre'       => $nombre,
    'dificultad'   => $dificultad,
    'protagonista' => $protagonista,
    'comentario'   => $comentario
]);

header('Location: resultados.php?' . $parametros);
exit;