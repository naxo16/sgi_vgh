<?php
require __DIR__ . '/../vendor/autoload.php';

echo "=== TEST: VERIFICAR ESTRUCTURA INSUMOS EN EDITAR ===\n\n";

// Conectar a BD
$db = \Config\Database::connect();

// 1. Obtener una labor con insumos
echo "1. Buscando labor con insumos...\n";
$query = $db->query("
    SELECT l.id_labor, l.fecha_labor, l.tipo_labor, COUNT(li.id_insumo) as cant_insumos
    FROM labores l
    LEFT JOIN labores_insumos li ON l.id_labor = li.id_labor
    GROUP BY l.id_labor, l.fecha_labor, l.tipo_labor
    HAVING COUNT(li.id_insumo) > 0
    LIMIT 1
");

$labor = $query->getRowArray();

if (!$labor) {
    echo "   ⚠️  No hay labores con insumos. Buscando cualquier labor...\n";
    $labor = $db->query("SELECT * FROM labores LIMIT 1")->getRowArray();
    $labor['cant_insumos'] = 0;
}

echo "   Labor ID: {$labor['id_labor']}\n";
echo "   Tipo: {$labor['tipo_labor']}\n";
echo "   Insumos: {$labor['cant_insumos']}\n\n";

// 2. Obtener insumos de la labor usando el modelo
echo "2. Obteniendo insumos con LaborInsumoModel...\n";

$laborInsumoModel = new \App\Models\LaborInsumoModel();
$insumos = $laborInsumoModel->getInsumosPorLabor($labor['id_labor']);

echo "   Insumos encontrados: " . count($insumos) . "\n";

if (count($insumos) > 0) {
    echo "\n   Estructura del primer insumo:\n";
    $primerInsumo = $insumos[0];
    foreach ($primerInsumo as $campo => $valor) {
        echo "   - $campo: $valor\n";
    }
    
    // Verificar que tenga los campos necesarios
    $camposNecesarios = ['insumo_id', 'cantidad_utilizada', 'nombre_insumo', 'unidad_medida', 'stock_actual'];
    echo "\n   Verificando campos necesarios:\n";
    foreach ($camposNecesarios as $campo) {
        if (array_key_exists($campo, $primerInsumo)) {
            echo "   ✅ $campo: presente\n";
        } else {
            echo "   ❌ $campo: FALTA\n";
        }
    }
} else {
    echo "   ⚠️  No hay insumos asociados a esta labor\n";
}

// 3. Verificar tabla labores_insumos directamente
echo "\n3. Consultando tabla labores_insumos directamente...\n";
$queryDirecta = $db->query("
    SELECT li.*, i.nombre_insumo, i.unidad, i.stock
    FROM labores_insumos li
    JOIN insumos i ON i.id_insumo = li.id_insumo
    WHERE li.id_labor = {$labor['id_labor']}
");

$insumosDirectos = $queryDirecta->getResultArray();
echo "   Insumos encontrados: " . count($insumosDirectos) . "\n";

if (count($insumosDirectos) > 0) {
    echo "\n   Estructura del primer insumo (consulta directa):\n";
    foreach ($insumosDirectos[0] as $campo => $valor) {
        echo "   - $campo: $valor\n";
    }
}

echo "\n=== FIN ===\n";
