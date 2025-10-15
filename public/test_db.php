<?php
echo "<h1>Test de Conexión PostgreSQL</h1>";
echo "<style>body{font-family:Arial;padding:20px;} .ok{color:green;} .error{color:red;}</style>";

// 1. Verificar extensiones
echo "<h2>1. Extensiones PHP:</h2>";
echo extension_loaded('pgsql') ? "<p class='ok'>✅ pgsql cargada</p>" : "<p class='error'>❌ pgsql NO cargada</p>";
echo extension_loaded('pdo_pgsql') ? "<p class='ok'>✅ pdo_pgsql cargada</p>" : "<p class='error'>❌ pdo_pgsql NO cargada</p>";

// 2. Configuración
$config = [
    'host' => 'localhost',
    'port' => '5432',
    'dbname' => 'vgh2025',
    'user' => 'postgres',
    'password' => '' // Pon tu contraseña aquí si tienes
];

echo "<h2>2. Configuración:</h2>";
echo "<pre>";
print_r($config);
echo "</pre>";

// 3. Test de conexión
echo "<h2>3. Test de Conexión:</h2>";
$conn_string = "host={$config['host']} port={$config['port']} dbname={$config['dbname']} user={$config['user']} password={$config['password']}";
$conn = @pg_connect($conn_string);

if ($conn) {
    echo "<p class='ok'>✅ <strong>CONEXIÓN EXITOSA</strong></p>";
    
    // Listar tablas
    echo "<h2>4. Tablas en la base de datos:</h2>";
    $result = pg_query($conn, "SELECT tablename FROM pg_tables WHERE schemaname='public' ORDER BY tablename");
    if ($result) {
        echo "<ul>";
        while ($row = pg_fetch_assoc($result)) {
            echo "<li>" . $row['tablename'] . "</li>";
        }
        echo "</ul>";
    }
    
    // Contar registros
    echo "<h2>5. Registros por tabla:</h2>";
    $tablas = ['roles', 'sectores', 'personal', 'labores', 'insumos', 'usuarios'];
    foreach ($tablas as $tabla) {
        $result = @pg_query($conn, "SELECT COUNT(*) as total FROM $tabla");
        if ($result) {
            $row = pg_fetch_assoc($result);
            echo "<p>📊 <strong>$tabla:</strong> {$row['total']} registros</p>";
        } else {
            echo "<p class='error'>❌ Tabla '$tabla' no existe o error</p>";
        }
    }
    
    // Listar roles
    echo "<h2>6. Roles registrados:</h2>";
    $result = pg_query($conn, "SELECT * FROM roles");
    if ($result) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Nombre Rol</th></tr>";
        while ($row = pg_fetch_assoc($result)) {
            echo "<tr><td>{$row['id_rol']}</td><td>{$row['nombre_rol']}</td></tr>";
        }
        echo "</table>";
    }
    
    pg_close($conn);
    
} else {
    echo "<p class='error'>❌ <strong>ERROR DE CONEXIÓN</strong></p>";
    echo "<p class='error'>Error: " . pg_last_error() . "</p>";
    
    echo "<h3>Posibles causas:</h3>";
    echo "<ul>";
    echo "<li>PostgreSQL no está corriendo</li>";
    echo "<li>Contraseña incorrecta</li>";
    echo "<li>Base de datos 'vgh2025' no existe</li>";
    echo "<li>Puerto incorrecto (debe ser 5432)</li>";
    echo "</ul>";
}

echo "<hr>";
echo "<h2>7. Test con PDO:</h2>";
try {
    $dsn = "pgsql:host={$config['host']};port={$config['port']};dbname={$config['dbname']}";
    $pdo = new PDO($dsn, $config['user'], $config['password']);
    echo "<p class='ok'>✅ PDO conexión exitosa</p>";
    
    $stmt = $pdo->query("SELECT version()");
    $version = $stmt->fetchColumn();
    echo "<p>PostgreSQL version: $version</p>";
    
} catch (PDOException $e) {
    echo "<p class='error'>❌ PDO Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='/sgi_vgh/public/login'>← Volver al Login</a></p>";
?>