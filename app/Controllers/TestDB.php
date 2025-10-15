<?php
namespace App\Controllers;

class TestDB extends BaseController
{
    public function index()
    {
        echo "<h2>Probando conexión a PostgreSQL</h2>";
        echo "<hr>";
        
        // Mostrar configuración (sin contraseña)
        echo "<h3>Configuración actual:</h3>";
        $config = config('Database');
        echo "<ul>";
        echo "<li><strong>Driver:</strong> " . $config->default['DBDriver'] . "</li>";
        echo "<li><strong>Hostname:</strong> " . $config->default['hostname'] . "</li>";
        echo "<li><strong>Port:</strong> " . $config->default['port'] . "</li>";
        echo "<li><strong>Database:</strong> " . $config->default['database'] . "</li>";
        echo "<li><strong>Username:</strong> " . $config->default['username'] . "</li>";
        echo "</ul>";
        echo "<hr>";
        
        try {
            $db = \Config\Database::connect();
            
            // Intentar conectar
            if ($db->connID) {
                echo "<p style='color: green; font-size: 20px;'>✓ Conexión exitosa!</p>";
                
                // Obtener versión
                $query = $db->query("SELECT version()");
                $result = $query->getRow();
                echo "<p><strong>Versión PostgreSQL:</strong><br><small>" . $result->version . "</small></p>";
                
                // Listar tablas
                $tables = $db->listTables();
                echo "<p><strong>Tablas en la base de datos (" . count($tables) . "):</strong></p>";
                if (count($tables) > 0) {
                    echo "<ul>";
                    foreach ($tables as $table) {
                        echo "<li>$table</li>";
                    }
                    echo "</ul>";
                } else {
                    echo "<p><em>No hay tablas en esta base de datos</em></p>";
                }
            } else {
                echo "<p style='color: red;'>✗ No se pudo establecer la conexión</p>";
            }
        } catch (\Exception $e) {
            echo "<div style='background: #ffebee; padding: 15px; border-left: 4px solid red;'>";
            echo "<p style='color: red; font-weight: bold;'>✗ Error en la conexión:</p>";
            echo "<p><strong>Mensaje:</strong> " . $e->getMessage() . "</p>";
            echo "<p><strong>Código:</strong> " . $e->getCode() . "</p>";
            echo "<p><strong>Archivo:</strong> " . $e->getFile() . "</p>";
            echo "<p><strong>Línea:</strong> " . $e->getLine() . "</p>";
            echo "</div>";
        }
    }
}

http://localhost/sgi_vgh/testdb