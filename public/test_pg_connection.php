<?php
/**
 * Script para probar diferentes configuraciones de conexión a PostgreSQL
 */

echo "<!DOCTYPE html><html><head><title>Test PostgreSQL Connection</title>";
echo "<style>body{font-family:Arial;padding:20px;} .success{color:green;} .error{color:red;}</style>";
echo "</head><body><h1>Test de Conexión PostgreSQL</h1>";

$configurations = [
    ['host' => 'localhost', 'port' => 5432, 'dbname' => 'vgh2025', 'user' => 'postgres', 'password' => ''],
    ['host' => 'localhost', 'port' => 5432, 'dbname' => 'vgh2025', 'user' => 'postgres', 'password' => 'postgres'],
    ['host' => 'localhost', 'port' => 5432, 'dbname' => 'vgh2025', 'user' => 'postgres', 'password' => 'root'],
    ['host' => '127.0.0.1', 'port' => 5432, 'dbname' => 'vgh2025', 'user' => 'postgres', 'password' => ''],
    ['host' => '127.0.0.1', 'port' => 5432, 'dbname' => 'vgh2025', 'user' => 'postgres', 'password' => 'postgres'],
];

foreach ($configurations as $index => $config) {
    echo "<h3>Configuración " . ($index + 1) . ":</h3>";
    echo "<p>Host: {$config['host']}, Port: {$config['port']}, DB: {$config['dbname']}, User: {$config['user']}, Password: " . 
         (empty($config['password']) ? '(vacía)' : '***') . "</p>";
    
    // Probar con pg_connect
    $connString = "host={$config['host']} port={$config['port']} dbname={$config['dbname']} user={$config['user']}";
    if (!empty($config['password'])) {
        $connString .= " password={$config['password']}";
    }
    
    $conn = @pg_connect($connString);
    
    if ($conn) {
        echo "<p class='success'>✓ CONEXIÓN EXITOSA con pg_connect</p>";
        
        // Probar query
        $result = pg_query($conn, "SELECT version()");
        if ($result) {
            $version = pg_fetch_assoc($result);
            echo "<p>Versión PostgreSQL: " . htmlspecialchars($version['version']) . "</p>";
        }
        
        pg_close($conn);
        echo "<hr><p class='success'><strong>¡USAR ESTA CONFIGURACIÓN!</strong></p>";
        echo "<pre>host={$config['host']}
port={$config['port']}
dbname={$config['dbname']}
user={$config['user']}
password=" . ($config['password'] ?: '(vacía)') . "</pre>";
        break; // Detener al encontrar una conexión exitosa
    } else {
        echo "<p class='error'>✗ Falló la conexión</p>";
    }
    
    echo "<hr>";
}

echo "</body></html>";
?>
