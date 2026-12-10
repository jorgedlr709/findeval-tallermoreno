<?php
require_once __DIR__ . '/../tarifas.php';

$correctas = 0;
$fallidas = 0;

function comprobar($nombre, $esperado, $resultado) {
    global $correctas, $fallidas;

    if (abs($esperado - $resultado) < 0.00001) {
        echo "[OK] $nombre\n";
        $correctas++;
    } else {
        echo "[ERROR] $nombre\n";
        echo "Esperado: $esperado\n";
        echo "Obtenido: $resultado\n";
        $fallidas++;
    }
}

echo "PRUEBAS UNITARIAS - TALLER MORENO\n\n";

// Pruebas de tarifas base
comprobar('Tarifa revision', 45, tarifa_por_tipo('revision'));
comprobar('Tarifa frenos', 90, tarifa_por_tipo('frenos'));
comprobar('Tarifa emision', 35, tarifa_por_tipo('emision'));
comprobar('Tarifa diagnostico', 55, tarifa_por_tipo('diagnostico'));
comprobar('Tarifa desconocida', 0, tarifa_por_tipo('desconocido'));

// Pruebas de calculo de precios
comprobar('Revision con 60 minutos', 73, calcular_precio('revision', 60));
comprobar('Minutos negativos', 45, calcular_precio('revision', -30));
comprobar('Fidelidad de 2 anios', 73, calcular_precio('revision', 60, 2));
comprobar('Fidelidad de 3 anios', 65.70, calcular_precio('revision', 60, 3));
comprobar('Redondeo del precio', 54.33, calcular_precio('revision', 20));

echo "\nRESULTADOS FINALES\n";
echo "Pruebas correctas: $correctas\n";
echo "Pruebas fallidas: $fallidas\n";
echo "Total: " . ($correctas + $fallidas) . "\n";

exit($fallidas > 0 ? 1 : 0);
