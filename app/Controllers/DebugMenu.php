<?php

namespace App\Controllers;

class DebugMenu extends BaseController
{
    public function index()
    {
        helper('auth');
        
        // Información de sesión
        $sesion = [
            'logged_in' => session()->get('logged_in'),
            'username' => session()->get('username'),
            'nombre_completo' => session()->get('nombre_completo'),
            'nombre_rol' => session()->get('nombre_rol'),
            'rol_id' => session()->get('rol_id'),
        ];
        
        echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Debug Menu</title>";
        echo "<style>body{font-family:Arial;margin:20px;} .seccion{padding:10px;margin:5px;border:1px solid #ccc;} .visible{background:#90EE90;} .oculto{background:#FFB6C1;}</style>";
        echo "</head><body>";
        
        echo "<h1>🔍 Debug del Menú Lateral</h1>";
        
        echo "<h2>Información de Sesión</h2>";
        echo "<pre>";
        print_r($sesion);
        echo "</pre>";
        
        echo "<h2>Simulación del Menú Lateral</h2>";
        echo "<p><strong>Lo que PHP está generando en main.php:</strong></p>";
        
        $secciones = [
            'dashboard' => 'Dashboard',
            'personal' => 'Trabajadores',
            'labores' => 'Cuaderno de Campo',
            'usuarios' => 'Roles y Usuarios',
            'sectores' => 'Sectores',
            'insumos' => 'Insumos',
            'reportes' => 'Reportes'
        ];
        
        foreach ($secciones as $key => $nombre) {
            $puede = puede_acceder($key);
            $clase = $puede ? 'visible' : 'oculto';
            $estado = $puede ? '✓ SE MUESTRA' : '✗ SE OCULTA';
            
            echo "<div class='seccion {$clase}'>";
            echo "<strong>{$nombre}</strong> → puede_acceder('{$key}') = " . ($puede ? 'TRUE' : 'FALSE') . " → {$estado}";
            echo "</div>";
            
            // Mostrar el código PHP que se ejecutaría
            if ($puede) {
                echo "<pre style='margin-left:20px; background:#f0f0f0; padding:5px;'>";
                echo htmlspecialchars("<?php if (puede_acceder('{$key}')): ?>\n");
                echo htmlspecialchars("    <div class=\"nav-item\">\n");
                echo htmlspecialchars("        <a href=\"...\">{$nombre}</a>\n");
                echo htmlspecialchars("    </div>\n");
                echo htmlspecialchars("<?php endif; ?>");
                echo "</pre>";
            }
        }
        
        echo "<h2>Código HTML que se genera</h2>";
        echo "<p>Este es el HTML real que PHP está generando para tu rol:</p>";
        echo "<textarea style='width:100%; height:300px; font-family:monospace;'>";
        
        ob_start();
        echo "<nav class=\"sidebar-nav\">\n";
        foreach ($secciones as $key => $nombre) {
            if (puede_acceder($key)) {
                echo "    <div class=\"nav-item\">\n";
                echo "        <a href=\"#\" class=\"nav-link\">{$nombre}</a>\n";
                echo "    </div>\n";
            }
        }
        echo "</nav>\n";
        $html_generado = ob_get_clean();
        
        echo htmlspecialchars($html_generado);
        echo "</textarea>";
        
        echo "<h2>Verificación de Helper</h2>";
        if (function_exists('puede_acceder')) {
            echo "<p style='color:green;'>✓ La función puede_acceder() EXISTE</p>";
        } else {
            echo "<p style='color:red;'>✗ La función puede_acceder() NO EXISTE</p>";
        }
        
        // Test directo de la función
        echo "<h2>Test Directo de la Función</h2>";
        echo "<pre>";
        echo "puede_acceder('dashboard') = " . var_export(puede_acceder('dashboard'), true) . "\n";
        echo "puede_acceder('personal') = " . var_export(puede_acceder('personal'), true) . "\n";
        echo "puede_acceder('labores') = " . var_export(puede_acceder('labores'), true) . "\n";
        echo "</pre>";
        
        echo "<p><a href='" . base_url('menu') . "'>← Volver al Dashboard</a></p>";
        
        echo "</body></html>";
    }
}
