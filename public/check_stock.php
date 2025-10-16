<?php
require '../vendor/autoload.php';

$db = \Config\Database::connect();

// Verificar stock actual
$insumo = $db->query('SELECT id_insumo, nombre_insumo, stock FROM insumos WHERE id_insumo = 3')->getRowArray();
echo "Stock actual de {$insumo['nombre_insumo']}: {$insumo['stock']} pares\n\n";

// Verificar labores que usan este insumo
$laboresInsumos = $db->query('
    SELECT li.id_labor, li.cantidad, l.fecha_labor, l.tipo_labor 
    FROM labores_insumos li
    JOIN labores l ON l.id_labor = li.id_labor
    WHERE li.id_insumo = 3
    ORDER BY l.fecha_labor DESC
')->getResultArray();

echo "Labores que usan este insumo:\n";
foreach ($laboresInsumos as $li) {
    echo "- Labor #{$li['id_labor']}: {$li['tipo_labor']} ({$li['fecha_labor']}) - Cantidad: {$li['cantidad']} pares\n";
}

// Verificar movimientos registrados
$movimientos = $db->query('
    SELECT * FROM movimientos_insumos_stock 
    WHERE id_insumo = 3 
    ORDER BY fecha_movimiento DESC
')->getResultArray();

echo "\nMovimientos registrados:\n";
if (empty($movimientos)) {
    echo "No hay movimientos registrados\n";
} else {
    foreach ($movimientos as $mov) {
        echo "- {$mov['tipo_movimiento']}: {$mov['cantidad']} ({$mov['fecha_movimiento']}) - {$mov['motivo']}\n";
    }
}
