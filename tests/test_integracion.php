<?php
require_once '/var/www/tallermoreno/db.php';

$correctas = 0;
$fallidas = 0;

function comprobar($nombre, $resultado) {
    global $correctas, $fallidas;

    if ($resultado) {
        echo "[OK] $nombre\n";
        $correctas++;
    } else {
        echo "[ERROR] $nombre\n";
        $fallidas++;
    }
}

echo "PRUEBAS DE INTEGRACION - TALLER MORENO\n\n";

// Comprobar la conexion
comprobar('Conexion con MySQL', mysqli_ping($conn));

// Comprobar las tablas
$tablas = ['personal', 'clientes', 'citas'];

foreach ($tablas as $tabla) {
    $resultado = mysqli_query($conn, "SHOW TABLES LIKE '$tabla'");
    comprobar("Existe tabla $tabla",
        mysqli_num_rows($resultado) === 1);
}

// Comprobar los registros
$resultado = mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM personal");
$fila = mysqli_fetch_assoc($resultado);
comprobar('Existen usuarios', $fila['total'] > 0);

$resultado = mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM clientes");
$fila = mysqli_fetch_assoc($resultado);
comprobar('Existen clientes', $fila['total'] > 0);

$resultado = mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM citas");
$fila = mysqli_fetch_assoc($resultado);
comprobar('Existen citas', $fila['total'] > 0);

// Comprobar la relacion entre citas y clientes
$resultado = mysqli_query($conn,
    "SELECT c.id, cl.nombre
     FROM citas c
     JOIN clientes cl ON cl.id = c.cliente_id");

comprobar('Relacion entre citas y clientes',
    mysqli_num_rows($resultado) > 0);

mysqli_close($conn);

echo "\nRESULTADOS FINALES\n";
echo "Pruebas correctas: $correctas\n";
echo "Pruebas fallidas: $fallidas\n";
echo "Total: " . ($correctas + $fallidas) . "\n";

exit($fallidas > 0 ? 1 : 0);
