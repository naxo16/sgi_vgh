<?php

namespace App\Controllers;

class TestPermisos extends BaseController
{
    public function index()
    {
        helper('auth');
        
        $html = '<!DOCTYPE html>
<html>
<head>
    <title>Test de Permisos</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        table { border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .si { background-color: #90EE90; font-weight: bold; }
        .no { background-color: #FFB6C1; font-weight: bold; }
        .info { background-color: #f0f0f0; padding: 10px; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>🔒 Test de Permisos del Sistema</h1>
    
    <div class="info">
        <h2>Datos de Sesión Actual</h2>
        <p><strong>Usuario:</strong> ' . (session()->get('username') ?? 'NO LOGUEADO') . '</p>
        <p><strong>Nombre Completo:</strong> ' . (session()->get('nombre_completo') ?? 'N/A') . '</p>
        <p><strong>Rol:</strong> "' . (session()->get('nombre_rol') ?? 'NO DEFINIDO') . '"</p>
        <p><strong>Rol ID:</strong> ' . (session()->get('rol_id') ?? 'N/A') . '</p>
        <p><strong>Longitud del rol:</strong> ' . strlen(session()->get('nombre_rol') ?? '') . ' caracteres</p>
    </div>
    
    <h2>Permisos de Acceso por Sección</h2>
    <table>
        <thead>
            <tr>
                <th>Sección</th>
                <th>puede_acceder()</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>';
        
        $secciones = ['dashboard', 'personal', 'labores', 'sectores', 'insumos', 'usuarios', 'reportes'];
        
        foreach ($secciones as $seccion) {
            $puede = puede_acceder($seccion);
            $clase = $puede ? 'si' : 'no';
            $texto = $puede ? '✓ SÍ' : '✗ NO';
            
            $html .= '<tr>
                <td>' . ucfirst($seccion) . '</td>
                <td>puede_acceder("' . $seccion . '")</td>
                <td class="' . $clase . '">' . $texto . '</td>
            </tr>';
        }
        
        $html .= '</tbody>
    </table>
    
    <h2>Permisos de Acciones en "labores"</h2>
    <table>
        <thead>
            <tr>
                <th>Acción</th>
                <th>Función</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>';
        
        $acciones = [
            ['nombre' => 'Crear', 'funcion' => 'puede_crear', 'resultado' => puede_crear('labores')],
            ['nombre' => 'Editar', 'funcion' => 'puede_editar', 'resultado' => puede_editar('labores')],
            ['nombre' => 'Eliminar', 'funcion' => 'puede_eliminar', 'resultado' => puede_eliminar('labores')],
        ];
        
        foreach ($acciones as $accion) {
            $clase = $accion['resultado'] ? 'si' : 'no';
            $texto = $accion['resultado'] ? '✓ SÍ' : '✗ NO';
            
            $html .= '<tr>
                <td>' . $accion['nombre'] . '</td>
                <td>' . $accion['funcion'] . '("labores")</td>
                <td class="' . $clase . '">' . $texto . '</td>
            </tr>';
        }
        
        $html .= '</tbody>
    </table>
    
    <h2>¿Qué debería ver un OPERARIO?</h2>
    <div class="info">
        <p><strong>Secciones visibles en el menú:</strong></p>
        <ul>
            <li>✓ Dashboard</li>
            <li>✓ Cuaderno de Campo (Labores)</li>
            <li>✗ Trabajadores</li>
            <li>✗ Sectores</li>
            <li>✗ Insumos</li>
            <li>✗ Usuarios</li>
            <li>✗ Reportes</li>
        </ul>
        <p><strong>En Cuaderno de Campo puede:</strong></p>
        <ul>
            <li>✓ Ver labores</li>
            <li>✓ Crear labores</li>
            <li>✓ Editar labores</li>
            <li>✗ Eliminar labores</li>
        </ul>
    </div>
    
    <p><a href="' . base_url('menu') . '">← Volver al Dashboard</a></p>
    
</body>
</html>';
        
        echo $html;
    }
}
