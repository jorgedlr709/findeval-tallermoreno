<?php
session_start();
// Descarga de presupuestos generados por el taller
include_once __DIR__ . '/config.php';

if (empty($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$archivo = $_GET['f'] ?? 'PRES-2026-001.txt';

// Validar el nombre y la extensión
if (!is_string($archivo) ||
    !preg_match('/\A[A-Za-z0-9_-]+\.(txt|pdf)\z/', $archivo)) {
    http_response_code(400);
    exit('Archivo no valido');
}

// Comprobar la ubicación real del archivo
$directorio = realpath(RUTA_PRESUPUESTOS);
$ruta = realpath(RUTA_PRESUPUESTOS . '/' . $archivo);

if ($directorio === false ||
    $ruta === false ||
    dirname($ruta) !== $directorio ||
    !is_file($ruta) ||
    !is_readable($ruta)) {
    http_response_code(404);
    exit('Presupuesto no encontrado');
}

// Establecer el tipo de contenido
$extension = pathinfo($archivo, PATHINFO_EXTENSION);

if ($extension === 'pdf') {
    header('Content-Type: application/pdf');
} else {
    header('Content-Type: text/plain; charset=UTF-8');
}

readfile($ruta);
