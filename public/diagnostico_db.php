<?php
// Script de prueba usando la conexión de CodeIgniter
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);

require_once dirname(__DIR__) . '/app/Config/Paths.php';
$paths = new Config\Paths();

require_once FCPATH . '../vendor/autoload.php';

// Bootstrap CodeIgniter
$bootstrap = \CodeIgniter\Config\Services::codeigniter();
$bootstrap->initialize();

// Obtener conexión a la BD
$db = \Config\Database::connect();

?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Database Connection</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        table { border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        h2 { color: #333; border-bottom: 2px solid #4CAF50; padding-bottom: 5px; }
        .stat { background: #e7f3ff; padding: 15px; margin: 10px 0; border-left: 4px solid #2196F3; }
    </style>
</head>
<body>

<h1>🔍 Diagnóstico de Base de Datos - Dashboard</h1>

<?php
try {
    // Test de conexión
    $query = $db->query("SELECT version()");
    $version = $query->getRow();
    echo "<p class='success'>✓ Conexión exitosa a PostgreSQL</p>";
    echo "<p>Versión: " . htmlspecialchars($version->version) . "</p>";
    echo "<hr>";

    // Fecha de referencia
    $hace30dias = date('Y-m-d', strtotime('-30 days'));
    echo "<div class='stat'>";
    echo "<strong>Fecha actual:</strong> " . date('Y-m-d H:i:s') . "<br>";
    echo "<strong>Hace 30 días:</strong> $hace30dias";
    echo "</div>";

    // 1. TRABAJADORES ACTIVOS
    echo "<h2>1. 👥 Trabajadores</h2>";
    $totalPersonal = $db->table('personal')->countAllResults();
    echo "<div class='stat'><strong>Total trabajadores:</strong> $totalPersonal</div>";
    
    $personal = $db->table('personal')
        ->select('id_personal, nombre_completo, rut, rol_id')
        ->orderBy('id_personal')
        ->get()
        ->getResultArray();
    
    if (count($personal) > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Nombre</th><th>RUT</th><th>Rol ID</th></tr>";
        foreach ($personal as $p) {
            echo "<tr>";
            echo "<td>{$p['id_personal']}</td>";
            echo "<td>" . htmlspecialchars($p['nombre_completo']) . "</td>";
            echo "<td>{$p['rut']}</td>";
            echo "<td>{$p['rol_id']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='error'>⚠ No hay trabajadores registrados</p>";
    }

    // 2. LABORES REGISTRADAS
    echo "<h2>2. 📋 Labores</h2>";
    $totalLabores = $db->table('labores')->countAllResults();
    echo "<div class='stat'><strong>Total labores:</strong> $totalLabores</div>";
    
    $laboresRecientes = $db->table('labores')
        ->where('fecha_labor >=', $hace30dias)
        ->countAllResults();
    echo "<div class='stat'><strong>Labores últimos 30 días:</strong> $laboresRecientes</div>";
    
    $labores = $db->table('labores l')
        ->select('l.id_labor, l.fecha_labor, l.tipo_labor, l.horas_trabajadas, l.comentarios, p.nombre_completo, s.nombre_sector')
        ->join('personal p', 'p.id_personal = l.id_personal')
        ->join('sectores s', 's.id_sector = l.id_sector')
        ->orderBy('l.fecha_labor', 'DESC')
        ->limit(10)
        ->get()
        ->getResultArray();
    
    if (count($labores) > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Fecha</th><th>Tipo</th><th>Trabajador</th><th>Sector</th><th>Horas</th><th>Comentarios</th></tr>";
        foreach ($labores as $l) {
            $clase = (strtotime($l['fecha_labor']) >= strtotime($hace30dias)) ? '' : 'style="background-color: #ffebee;"';
            echo "<tr $clase>";
            echo "<td>{$l['id_labor']}</td>";
            echo "<td>{$l['fecha_labor']}</td>";
            echo "<td>" . htmlspecialchars($l['tipo_labor']) . "</td>";
            echo "<td>" . htmlspecialchars($l['nombre_completo']) . "</td>";
            echo "<td>" . htmlspecialchars($l['nombre_sector']) . "</td>";
            echo "<td>{$l['horas_trabajadas']}</td>";
            echo "<td>" . htmlspecialchars($l['comentarios'] ?? '-') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<p><em>Nota: Filas con fondo rojo son anteriores a 30 días</em></p>";
    } else {
        echo "<p class='error'>⚠ No hay labores registradas</p>";
    }

    // 3. INSUMOS CONSUMIDOS
    echo "<h2>3. 📦 Insumos</h2>";
    
    // Verificar si existe la tabla movimientos_insumos_stock
    $tablas = $db->query("SELECT table_name FROM information_schema.tables WHERE table_schema = 'public' AND table_name = 'movimientos_insumos_stock'")->getResultArray();
    
    if (count($tablas) > 0) {
        $totalInsumos = $db->table('insumos')->countAllResults();
        echo "<div class='stat'><strong>Total insumos:</strong> $totalInsumos</div>";
        
        $movimientos = $db->table('movimientos_insumos_stock mis')
            ->select('COUNT(*) as total')
            ->where('tipo_movimiento', 'salida')
            ->get()
            ->getRow();
        echo "<div class='stat'><strong>Total movimientos salida:</strong> {$movimientos->total}</div>";
        
        $movimientosRecientes = $db->table('movimientos_insumos_stock mis')
            ->select('COUNT(*) as total')
            ->where('tipo_movimiento', 'salida')
            ->where('fecha_movimiento >=', $hace30dias)
            ->get()
            ->getRow();
        echo "<div class='stat'><strong>Movimientos salida últimos 30 días:</strong> {$movimientosRecientes->total}</div>";
        
        $consumo = $db->table('movimientos_insumos_stock mis')
            ->select('SUM(i.precio_unitario * mis.cantidad) as total')
            ->join('insumos i', 'i.id_insumo = mis.id_insumo')
            ->where('mis.tipo_movimiento', 'salida')
            ->where('mis.fecha_movimiento >=', $hace30dias)
            ->get()
            ->getRow();
        
        $consumoTotal = $consumo->total ?? 0;
        echo "<div class='stat'><strong>Valor consumido últimos 30 días:</strong> $" . number_format($consumoTotal, 2) . "</div>";
        
    } else {
        echo "<p class='error'>⚠ Tabla movimientos_insumos_stock no existe</p>";
        
        $totalInsumos = $db->table('insumos')->countAllResults();
        echo "<div class='stat'><strong>Total insumos:</strong> $totalInsumos</div>";
    }

    // 4. SECTORES ACTIVOS
    echo "<h2>4. 🏞️ Sectores</h2>";
    $totalSectores = $db->table('sectores')->countAllResults();
    echo "<div class='stat'><strong>Total sectores:</strong> $totalSectores</div>";
    
    $sectoresActivos = $db->table('sectores')
        ->where('is_active', 1)
        ->countAllResults();
    echo "<div class='stat'><strong>Sectores activos:</strong> $sectoresActivos</div>";
    
    $sectores = $db->table('sectores')
        ->select('id_sector, nombre_sector, descripcion, is_active')
        ->orderBy('id_sector')
        ->get()
        ->getResultArray();
    
    if (count($sectores) > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Activo</th></tr>";
        foreach ($sectores as $s) {
            $estado = $s['is_active'] == 1 ? '✓ Sí' : '✗ No';
            echo "<tr>";
            echo "<td>{$s['id_sector']}</td>";
            echo "<td>" . htmlspecialchars($s['nombre_sector']) . "</td>";
            echo "<td>" . htmlspecialchars($s['descripcion'] ?? '-') . "</td>";
            echo "<td>$estado</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p class='error'>⚠ No hay sectores registrados</p>";
    }

    // 5. RESUMEN FINAL
    echo "<h2>🎯 Resumen para Dashboard</h2>";
    echo "<table>";
    echo "<tr><th>Métrica</th><th>Valor</th><th>Estado</th></tr>";
    echo "<tr><td>Trabajadores Activos</td><td>$totalPersonal</td><td>" . ($totalPersonal > 0 ? "✓" : "⚠") . "</td></tr>";
    echo "<tr><td>Labores Registradas (30 días)</td><td>$laboresRecientes</td><td>" . ($laboresRecientes > 0 ? "✓" : "⚠") . "</td></tr>";
    echo "<tr><td>Insumos Consumidos</td><td>$" . number_format($consumoTotal ?? 0, 2) . "</td><td>" . (($consumoTotal ?? 0) > 0 ? "✓" : "⚠") . "</td></tr>";
    echo "<tr><td>Sectores Activos</td><td>$sectoresActivos</td><td>" . ($sectoresActivos > 0 ? "✓" : "⚠") . "</td></tr>";
    echo "</table>";

    echo "<p class='success'>✓ Diagnóstico completado</p>";

} catch (Exception $e) {
    echo "<p class='error'>✗ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
}
?>

</body>
</html>
