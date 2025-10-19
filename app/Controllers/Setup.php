<?php

namespace App\Controllers;

use App\Models\AuditoriaModel;

class Setup extends BaseController
{
    /**
     * Inicializar tabla de auditoría
     */
    public function inicializarAuditoria()
    {
        // Solo permitir en desarrollo o con autorización admin
        if (!session()->get('logged_in') || !es_administrador()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'No tiene permisos para ejecutar esta acción'
            ]);
        }
        
        try {
            $auditoriaModel = new AuditoriaModel();
            $resultado = $auditoriaModel->crearTabla();
            
            if ($resultado['success']) {
                // Registrar acción inicial
                registrar_auditoria(
                    'crear',
                    'auditoria',
                    null,
                    'Sistema de auditoría inicializado'
                );
            }
            
            return $this->response->setJSON($resultado);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Verificar estado de la tabla de auditoría
     */
    public function verificarAuditoria()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'));
        }
        
        $db = \Config\Database::connect();
        $existe = $db->tableExists('auditoria');
        
        $mensaje = $existe 
            ? 'La tabla de auditoría existe y está activa' 
            : 'La tabla de auditoría NO existe. Ejecute /setup/inicializarAuditoria para crearla';
        
        return $this->response->setJSON([
            'existe' => $existe,
            'message' => $mensaje
        ]);
    }
}
