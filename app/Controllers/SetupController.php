<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class SetupController extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function crearTablaMovimientos()
    {
        echo "<!DOCTYPE html><html><head><title>Crear Tabla Movimientos</title>";
        echo "<style>body{font-family:Arial;padding:20px;} .success{color:green;} .error{color:red;} pre{background:#f5f5f5;padding:10px;border:1px solid #ddd;}</style>";
        echo "</head><body><h1>Creación de Tabla movimientos_insumos_stock</h1>";

        try {
            echo "<p class='success'>✓ Conexión exitosa a PostgreSQL (usando CodeIgniter)</p>";
            
            echo "<h2>Ejecutando SQL:</h2>";
            
            // Crear tabla
            $sql = "
                CREATE TABLE IF NOT EXISTS movimientos_insumos_stock (
                    id_movimiento SERIAL PRIMARY KEY,
                    id_insumo INTEGER NOT NULL,
                    id_sector INTEGER,
                    tipo_movimiento VARCHAR(10) NOT NULL CHECK (tipo_movimiento IN ('entrada', 'salida')),
                    cantidad NUMERIC(10, 2) NOT NULL,
                    fecha_movimiento DATE NOT NULL DEFAULT CURRENT_DATE,
                    motivo VARCHAR(255),
                    responsable VARCHAR(100),
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    
                    CONSTRAINT fk_movimiento_insumo FOREIGN KEY (id_insumo) 
                        REFERENCES insumos(id_insumo) ON DELETE CASCADE,
                    CONSTRAINT fk_movimiento_sector FOREIGN KEY (id_sector) 
                        REFERENCES sectores(id_sector) ON DELETE SET NULL
                )
            ";
            
            try {
                $this->db->query($sql);
                echo "<p class='success'>✓ Tabla creada correctamente</p>";
            } catch (\Exception $e) {
                if (strpos($e->getMessage(), 'already exists') !== false) {
                    echo "<p style='color:orange;'>⚠ Tabla ya existe (continuando...)</p>";
                } else {
                    throw $e;
                }
            }
            
            // Crear índices
            $this->db->query("CREATE INDEX IF NOT EXISTS idx_movimientos_fecha ON movimientos_insumos_stock(fecha_movimiento)");
            $this->db->query("CREATE INDEX IF NOT EXISTS idx_movimientos_insumo ON movimientos_insumos_stock(id_insumo)");
            $this->db->query("CREATE INDEX IF NOT EXISTS idx_movimientos_tipo ON movimientos_insumos_stock(tipo_movimiento)");
            echo "<p class='success'>✓ Índices creados correctamente</p>";
            
            // Insertar datos de ejemplo
            $insertados = 0;
            
            $inserts = [
                "INSERT INTO movimientos_insumos_stock (id_insumo, id_sector, tipo_movimiento, cantidad, fecha_movimiento, motivo, responsable) 
                 VALUES (1, 1, 'salida', 10, CURRENT_DATE - INTERVAL '5 days', 'Consumo en viñedo', 'Juan Pérez')",
                
                "INSERT INTO movimientos_insumos_stock (id_insumo, id_sector, tipo_movimiento, cantidad, fecha_movimiento, motivo, responsable) 
                 VALUES (2, 2, 'salida', 20, CURRENT_DATE - INTERVAL '10 days', 'Limpieza de bodegas', 'María González')",
                
                "INSERT INTO movimientos_insumos_stock (id_insumo, id_sector, tipo_movimiento, cantidad, fecha_movimiento, motivo, responsable) 
                 VALUES (3, 1, 'salida', 5, CURRENT_DATE - INTERVAL '15 days', 'Empaque de uvas', 'Pedro Silva')",
                
                "INSERT INTO movimientos_insumos_stock (id_insumo, tipo_movimiento, cantidad, fecha_movimiento, motivo, responsable) 
                 VALUES (1, 'entrada', 100, CURRENT_DATE - INTERVAL '20 days', 'Compra mensual', 'Bodega')",
                
                "INSERT INTO movimientos_insumos_stock (id_insumo, tipo_movimiento, cantidad, fecha_movimiento, motivo, responsable) 
                 VALUES (2, 'entrada', 200, CURRENT_DATE - INTERVAL '25 days', 'Compra mensual', 'Bodega')",
                
                "INSERT INTO movimientos_insumos_stock (id_insumo, tipo_movimiento, cantidad, fecha_movimiento, motivo, responsable) 
                 VALUES (3, 'entrada', 50, CURRENT_DATE - INTERVAL '28 days', 'Compra mensual', 'Bodega')"
            ];
            
            foreach ($inserts as $insertSql) {
                try {
                    $this->db->query($insertSql);
                    $insertados++;
                } catch (\Exception $e) {
                    // Ignorar errores de duplicados
                }
            }
            
            echo "<p class='success'>✓ Insertados $insertados movimientos de ejemplo</p>";
            
            echo "<hr><h2>Verificación:</h2>";
            
            // Verificar que la tabla existe
            $check = $this->db->query("SELECT COUNT(*) as count FROM information_schema.tables WHERE table_name = 'movimientos_insumos_stock'")->getRow();
            
            if ($check->count > 0) {
                echo "<p class='success'>✓ Tabla 'movimientos_insumos_stock' creada correctamente</p>";
                
                // Contar registros
                $rows = $this->db->query("SELECT COUNT(*) as total FROM movimientos_insumos_stock")->getRow();
                echo "<p>📊 Total de movimientos: <strong>{$rows->total}</strong></p>";
                
                // Mostrar algunos registros
                $movimientos = $this->db->query("
                    SELECT m.*, i.nombre_insumo, s.nombre_sector
                    FROM movimientos_insumos_stock m
                    JOIN insumos i ON i.id_insumo = m.id_insumo
                    LEFT JOIN sectores s ON s.id_sector = m.id_sector
                    ORDER BY m.fecha_movimiento DESC
                    LIMIT 10
                ")->getResultArray();
                
                if (count($movimientos) > 0) {
                    echo "<h3>Últimos movimientos registrados:</h3>";
                    echo "<table border='1' cellpadding='8' style='border-collapse:collapse;'>";
                    echo "<tr style='background:#f0f0f0;'><th>ID</th><th>Insumo</th><th>Sector</th><th>Tipo</th><th>Cantidad</th><th>Fecha</th><th>Motivo</th></tr>";
                    
                    foreach ($movimientos as $mov) {
                        $color = $mov['tipo_movimiento'] === 'entrada' ? '#e7f3ff' : '#fff3e7';
                        echo "<tr style='background:$color;'>";
                        echo "<td>{$mov['id_movimiento']}</td>";
                        echo "<td>" . htmlspecialchars($mov['nombre_insumo']) . "</td>";
                        echo "<td>" . htmlspecialchars($mov['nombre_sector'] ?? '-') . "</td>";
                        echo "<td><strong>" . strtoupper($mov['tipo_movimiento']) . "</strong></td>";
                        echo "<td>{$mov['cantidad']}</td>";
                        echo "<td>{$mov['fecha_movimiento']}</td>";
                        echo "<td>" . htmlspecialchars($mov['motivo'] ?? '-') . "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                }
                
                // Calcular valor consumido últimos 30 días
                $consumo = $this->db->query("
                    SELECT 
                        SUM(i.precio_unitario * m.cantidad) as total,
                        COUNT(*) as cantidad_movimientos
                    FROM movimientos_insumos_stock m
                    JOIN insumos i ON i.id_insumo = m.id_insumo
                    WHERE m.tipo_movimiento = 'salida'
                    AND m.fecha_movimiento >= CURRENT_DATE - INTERVAL '30 days'
                ")->getRow();
                
                if ($consumo && $consumo->total > 0) {
                    $totalFormateado = '$' . number_format($consumo->total, 0, ',', '.');
                    echo "<p class='success'>💰 <strong>Valor consumido últimos 30 días:</strong> $totalFormateado</p>";
                    echo "<p>📦 <strong>Movimientos de salida:</strong> {$consumo->cantidad_movimientos}</p>";
                }
                
            } else {
                echo "<p class='error'>✗ La tabla no fue creada</p>";
            }
            
            echo "<hr>";
            echo "<p class='success'><strong>✓ Proceso completado exitosamente</strong></p>";
            echo "<p><a href='" . base_url('dashboard') . "' style='padding:10px 20px;background:#28a745;color:white;text-decoration:none;border-radius:5px;'>← Volver al Dashboard</a></p>";
            
        } catch (\Exception $e) {
            echo "<p class='error'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
            echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
        }

        echo "</body></html>";
    }
}
