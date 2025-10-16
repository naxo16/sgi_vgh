<?php

namespace App\Controllers;

class MigrationController extends BaseController
{
    /**
     * Ajusta el stock de los insumos basándose en las labores existentes
     * Este es un script de migración que solo debe ejecutarse una vez
     */
    public function ajustarStockExistente()
    {
        $db = \Config\Database::connect();
        
        echo "<h2>Ajustando stock de insumos basándose en labores existentes...</h2>";
        
        // Obtener todos los insumos que se han usado en labores
        $insumosUsados = $db->query('
            SELECT 
                li.id_insumo,
                i.nombre_insumo,
                i.stock as stock_actual,
                SUM(li.cantidad) as cantidad_total_usada
            FROM labores_insumos li
            JOIN insumos i ON i.id_insumo = li.id_insumo
            GROUP BY li.id_insumo, i.nombre_insumo, i.stock
        ')->getResultArray();
        
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>Insumo</th><th>Stock Actual</th><th>Cantidad Usada</th><th>Nuevo Stock</th><th>Acción</th></tr>";
        
        foreach ($insumosUsados as $insumo) {
            $nuevoStock = $insumo['stock_actual'] - $insumo['cantidad_total_usada'];
            
            echo "<tr>";
            echo "<td>{$insumo['nombre_insumo']}</td>";
            echo "<td>{$insumo['stock_actual']}</td>";
            echo "<td>{$insumo['cantidad_total_usada']}</td>";
            echo "<td style='color: " . ($nuevoStock < 0 ? 'red' : 'green') . "'>{$nuevoStock}</td>";
            
            if ($nuevoStock >= 0) {
                // Actualizar el stock
                $db->table('insumos')
                   ->where('id_insumo', $insumo['id_insumo'])
                   ->update(['stock' => $nuevoStock]);
                
                // Registrar movimientos históricos
                $labores = $db->query('
                    SELECT li.cantidad, l.id_sector, l.tipo_labor, l.fecha_labor, p.nombre_completo
                    FROM labores_insumos li
                    JOIN labores l ON l.id_labor = li.id_labor
                    JOIN personal p ON p.id_personal = l.id_personal
                    WHERE li.id_insumo = ?
                ', [$insumo['id_insumo']])->getResultArray();
                
                foreach ($labores as $labor) {
                    $db->table('movimientos_insumos_stock')->insert([
                        'id_insumo' => $insumo['id_insumo'],
                        'id_sector' => $labor['id_sector'],
                        'tipo_movimiento' => 'salida',
                        'cantidad' => $labor['cantidad'],
                        'fecha_movimiento' => $labor['fecha_labor'],
                        'motivo' => 'Uso en labor (histórico): ' . $labor['tipo_labor'],
                        'responsable' => $labor['nombre_completo']
                    ]);
                }
                
                echo "<td style='color: green'>✓ Ajustado y registrado</td>";
            } else {
                echo "<td style='color: red'>✗ Stock insuficiente (se requiere ajuste manual)</td>";
            }
            echo "</tr>";
        }
        
        echo "</table>";
        echo "<br><h3 style='color: green'>✓ Migración completada</h3>";
        echo "<p><a href='/labores'>Volver a Labores</a> | <a href='/insumos'>Ver Insumos</a></p>";
    }
}
