<?php

namespace App\Controllers;

use App\Models\RolModel;

class VerificarRoles extends BaseController
{
    public function index()
    {
        $rolModel = new RolModel();
        $roles = $rolModel->findAll();
        
        echo '<h1>Roles en la Base de Datos</h1>';
        echo '<table border="1" cellpadding="10" cellspacing="0">';
        echo '<tr><th>ID</th><th>Nombre Rol</th><th>Descripción</th><th>Longitud</th></tr>';
        
        foreach ($roles as $rol) {
            $nombreRol = $rol['nombre_rol'];
            $longitud = strlen($nombreRol);
            echo '<tr>';
            echo '<td>' . $rol['id_rol'] . '</td>';
            echo '<td>"' . htmlspecialchars($nombreRol) . '"</td>';
            echo '<td>' . htmlspecialchars($rol['descripcion'] ?? '') . '</td>';
            echo '<td>' . $longitud . ' chars</td>';
            echo '</tr>';
        }
        
        echo '</table>';
        
        // Mostrar sesión actual
        echo '<h2>Sesión Actual</h2>';
        echo '<pre>';
        print_r([
            'nombre_rol' => session()->get('nombre_rol'),
            'rol_id' => session()->get('rol_id'),
            'username' => session()->get('username'),
            'nombre_completo' => session()->get('nombre_completo'),
        ]);
        echo '</pre>';
        
        // Verificar permisos
        helper('auth');
        echo '<h2>Verificación de Permisos</h2>';
        $secciones = ['dashboard', 'personal', 'labores', 'sectores', 'insumos', 'usuarios', 'reportes'];
        
        echo '<table border="1" cellpadding="10" cellspacing="0">';
        echo '<tr><th>Sección</th><th>Puede Acceder</th></tr>';
        
        foreach ($secciones as $seccion) {
            $puede = puede_acceder($seccion);
            echo '<tr>';
            echo '<td>' . $seccion . '</td>';
            echo '<td style="background-color: ' . ($puede ? '#90EE90' : '#FFB6C1') . '">' . ($puede ? '✓ SÍ' : '✗ NO') . '</td>';
            echo '</tr>';
        }
        
        echo '</table>';
    }
}
