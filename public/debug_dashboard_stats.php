<!DOCTYPE html>
<html>
<head>
    <title>Debug Dashboard Stats</title>
    <style>
        body { font-family: monospace; padding: 20px; }
        .success { color: green; }
        .error { color: red; }
        .info { color: blue; }
        table { border-collapse: collapse; margin: 10px 0; }
        td, th { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
<?php
// Conexión directa a PostgreSQL
$host = 'localhost';
$port = '5432';
$dbname = 'vgh2025';
$user = 'postgres';
$password = ''; // Sin contraseña según Database.php

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<p class='success'>✓ Conexión exitosa a la base de datos</p>";
} catch (PDOException $e) {
    echo "<p class='error'>✗ Error de conexión: " . $e->getMessage() . "</p>";
    die();
}

echo "<h1>Debug Dashboard Statistics</h1>";
echo "<p>Fecha actual: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>Hace 30 días: " . date('Y-m-d', strtotime('-30 days')) . "</p>";

// 1. Total trabajadores
echo "<h2>1. Trabajadores Activos</h2>";
$stmt = $pdo->query("SELECT COUNT(*) as total FROM personal");
$count = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
echo "<p class='info'>Total personal en BD: <strong>$count</strong></p>";

$stmt = $pdo->query("SELECT * FROM personal ORDER BY id_personal");
$personal = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<table><tr><th>ID</th><th>Nombre</th><th>RUT</th><th>Rol ID</th></tr>";
foreach ($personal as $p) {
    echo "<tr><td>{$p['id_personal']}</td><td>{$p['nombre_completo']}</td><td>{$p['rut']}</td><td>{$p['rol_id']}</td></tr>";
}
echo "</table>";

// 2. Labores registradas
echo "<h2>2. Labores Registradas (últimos 30 días)</h2>";
$fecha30dias = date('Y-m-d', strtotime('-30 days'));
echo "<p>Buscando desde: $fecha30dias</p>";

$stmt = $pdo->prepare("SELECT * FROM labores WHERE fecha_labor >= ? ORDER BY fecha_labor DESC");
$stmt->execute([$fecha30dias]);
$labores = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
echo "<p class='info'>Total labores últimos 30 días: <strong>" . count($labores) . "</strong></p>";

if (count($labores) > 0) {
    echo "<table><tr><th>ID</th><th>Fecha</th><th>Tipo</th><th>Personal ID</th><th>Sector ID</th><th>Horas</th></tr>";
    foreach ($labores as $l) {
        echo "<tr><td>{$l['id_labor']}</td><td>{$l['fecha_labor']}</td><td>{$l['tipo_labor']}</td><td>{$l['id_personal']}</td><td>{$l['id_sector']}</td><td>{$l['horas_trabajadas']}</td></tr>";
    }
    echo "</table>";
}

// Todas las labores
$stmt = $pdo->query("SELECT * FROM labores ORDER BY fecha_labor DESC");
$todasLabores = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<p class='info'>Total de TODAS las labores en BD: <strong>" . count($todasLabores) . "</strong></p>";
echo "<table><tr><th>ID</th><th>Fecha</th><th>Tipo</th></tr>";
foreach ($todasLabores as $l) {
    echo "<tr><td>{$l['id_labor']}</td><td>{$l['fecha_labor']}</td><td>{$l['tipo_labor']}</td></tr>";
}
echo "</table>";

// 3. Insumos consumidos
echo "<h2>3. Insumos Consumidos (últimos 30 días)</h2>";

// Verificar si existe la tabla
$stmt = $pdo->query("SELECT tablename FROM pg_tables WHERE schemaname = 'public' ORDER BY tablename");
$tables = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<p>Tablas disponibles:</p><ul>";
foreach ($tables as $t) {
    echo "<li>{$t['tablename']}</li>";
}
echo "</ul>";

// Intentar query de insumos
try {
    $stmt = $pdo->prepare("
        SELECT COALESCE(SUM(i.precio_unitario * ABS(COALESCE(mis.cantidad, 0))), 0) as total
        FROM movimientos_insumos_stock mis
        JOIN insumos i ON i.id_insumo = mis.id_insumo
        WHERE mis.tipo_movimiento = 'salida'
        AND mis.fecha_movimiento >= ?
    ");
    $stmt->execute([$fecha30dias]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $total = $result ? (float)$result['total'] : 0;
    echo "<p class='success'>Total insumos consumidos: <strong>$" . number_format($total, 2) . "</strong></p>";
} catch (\Exception $e) {
    echo "<p class='error'>Error en query de insumos: " . $e->getMessage() . "</p>";
}

// Ver todos los movimientos
try {
    $stmt = $pdo->query("SELECT * FROM movimientos_insumos_stock ORDER BY fecha_movimiento DESC LIMIT 10");
    $movimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<p class='info'>Total movimientos de stock (mostrando últimos 10): <strong>" . count($movimientos) . "</strong></p>";
    if (count($movimientos) > 0) {
        echo "<table><tr><th>ID</th><th>Insumo ID</th><th>Cantidad</th><th>Tipo</th><th>Fecha</th></tr>";
        foreach ($movimientos as $m) {
            echo "<tr><td>{$m['id_movimiento']}</td><td>{$m['id_insumo']}</td><td>{$m['cantidad']}</td><td>{$m['tipo_movimiento']}</td><td>{$m['fecha_movimiento']}</td></tr>";
        }
        echo "</table>";
    }
} catch (\Exception $e) {
    echo "<p class='error'>No existe tabla movimientos_insumos_stock: " . $e->getMessage() . "</p>";
}

// 4. Sectores activos
echo "<h2>4. Sectores Activos</h2>";
$stmt = $pdo->query("SELECT COUNT(*) as total FROM sectores WHERE is_active = 1");
$sectoresActivos = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
$stmt = $pdo->query("SELECT COUNT(*) as total FROM sectores");
$totalSectores = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
echo "<p class='info'>Sectores activos: <strong>$sectoresActivos</strong> de <strong>$totalSectores</strong></p>";

$stmt = $pdo->query("SELECT * FROM sectores ORDER BY id_sector");
$sectores = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo "<table><tr><th>ID</th><th>Nombre</th><th>is_active</th></tr>";
foreach ($sectores as $s) {
    echo "<tr><td>{$s['id_sector']}</td><td>{$s['nombre_sector']}</td><td>{$s['is_active']}</td></tr>";
}
echo "</table>";

echo "<hr>";
echo "<p><a href='/sgi_vgh/menu'>Volver al Dashboard</a></p>";
?>
</body>
</html>
