<?php

namespace App\Controllers;

class VerificarSesion extends BaseController
{
    public function index()
    {
        // Mostrar información de la sesión
        $sessionData = [
            'logged_in' => session()->get('logged_in'),
            'user_id' => session()->get('user_id'),
            'username' => session()->get('username'),
            'nombre_completo' => session()->get('nombre_completo'),
            'nombre_rol' => session()->get('nombre_rol'),
            'rol_id' => session()->get('rol_id'),
        ];
        
        echo '<h1>Información de Sesión</h1>';
        echo '<pre>';
        print_r($sessionData);
        echo '</pre>';
        
        echo '<h2>Verificación de Permisos</h2>';
        echo '<p>puede_acceder("dashboard"): ' . (puede_acceder('dashboard') ? 'SÍ' : 'NO') . '</p>';
        echo '<p>puede_acceder("personal"): ' . (puede_acceder('personal') ? 'SÍ' : 'NO') . '</p>';
        echo '<p>puede_acceder("labores"): ' . (puede_acceder('labores') ? 'SÍ' : 'NO') . '</p>';
        echo '<p>puede_acceder("sectores"): ' . (puede_acceder('sectores') ? 'SÍ' : 'NO') . '</p>';
        echo '<p>puede_acceder("insumos"): ' . (puede_acceder('insumos') ? 'SÍ' : 'NO') . '</p>';
        echo '<p>puede_acceder("usuarios"): ' . (puede_acceder('usuarios') ? 'SÍ' : 'NO') . '</p>';
        echo '<p>puede_acceder("reportes"): ' . (puede_acceder('reportes') ? 'SÍ' : 'NO') . '</p>';
        
        echo '<h2>Permisos de Acción</h2>';
        echo '<p>puede_crear("labores"): ' . (puede_crear('labores') ? 'SÍ' : 'NO') . '</p>';
        echo '<p>puede_editar("labores"): ' . (puede_editar('labores') ? 'SÍ' : 'NO') . '</p>';
        echo '<p>puede_eliminar("labores"): ' . (puede_eliminar('labores') ? 'SÍ' : 'NO') . '</p>';
    }
}
