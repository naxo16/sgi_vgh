<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditoriaModel extends Model
{
    protected $table = 'auditoria';
    protected $primaryKey = 'id_auditoria';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id_usuario',
        'username',
        'nombre_usuario',
        'rol_usuario',
        'accion',
        'tabla_afectada',
        'id_registro',
        'descripcion',
        'datos_anteriores',
        'datos_nuevos',
        'ip_address',
        'user_agent'
    ];

    protected $useTimestamps = false;
    protected $createdField  = 'fecha_accion';

    /**
     * Registrar una acción de auditoría
     */
    public function registrarAccion(array $datos)
    {
        // Obtener datos de sesión si no se proporcionan
        if (!isset($datos['id_usuario'])) {
            $datos['id_usuario'] = session()->get('user_id');
        }
        if (!isset($datos['username'])) {
            $datos['username'] = session()->get('username');
        }
        if (!isset($datos['nombre_usuario'])) {
            $datos['nombre_usuario'] = session()->get('nombre_completo');
        }
        if (!isset($datos['rol_usuario'])) {
            $datos['rol_usuario'] = session()->get('nombre_rol');
        }
        
        // Obtener IP y User Agent
        if (!isset($datos['ip_address'])) {
            $request = \Config\Services::request();
            $datos['ip_address'] = $request->getIPAddress();
        }
        if (!isset($datos['user_agent'])) {
            $request = \Config\Services::request();
            $datos['user_agent'] = $request->getUserAgent()->getAgentString();
        }
        
        // Convertir arrays/objetos a JSON para datos_anteriores y datos_nuevos
        if (isset($datos['datos_anteriores']) && is_array($datos['datos_anteriores'])) {
            $datos['datos_anteriores'] = json_encode($datos['datos_anteriores']);
        }
        if (isset($datos['datos_nuevos']) && is_array($datos['datos_nuevos'])) {
            $datos['datos_nuevos'] = json_encode($datos['datos_nuevos']);
        }
        
        return $this->insert($datos);
    }
    
    /**
     * Obtener actividad reciente (últimas 50 acciones)
     */
    public function obtenerActividadReciente($limite = 50)
    {
        return $this->orderBy('fecha_accion', 'DESC')
                    ->limit($limite)
                    ->findAll();
    }
    
    /**
     * Obtener actividad por usuario
     */
    public function obtenerActividadUsuario($usuarioId, $limite = 20)
    {
        return $this->where('id_usuario', $usuarioId)
                    ->orderBy('fecha_accion', 'DESC')
                    ->limit($limite)
                    ->findAll();
    }
    
    /**
     * Obtener actividad por tabla
     */
    public function obtenerActividadTabla($tabla, $idRegistro = null, $limite = 20)
    {
        $builder = $this->where('tabla_afectada', $tabla);
        
        if ($idRegistro !== null) {
            $builder->where('id_registro', $idRegistro);
        }
        
        return $builder->orderBy('fecha_accion', 'DESC')
                      ->limit($limite)
                      ->findAll();
    }
    
    /**
     * Obtener actividad con formato para dashboard
     */
    public function obtenerActividadDashboard($limite = 10)
    {
        $actividades = $this->orderBy('fecha_accion', 'DESC')
                           ->limit($limite)
                           ->findAll();
        
        // Formatear para el dashboard
        foreach ($actividades as &$actividad) {
            $actividad['icono'] = $this->obtenerIcono($actividad['accion']);
            $actividad['color'] = $this->obtenerColor($actividad['accion']);
            $actividad['tiempo_transcurrido'] = $this->tiempoTranscurrido($actividad['fecha_accion']);
        }
        
        return $actividades;
    }
    
    /**
     * Obtener icono según la acción
     */
    private function obtenerIcono($accion)
    {
        $iconos = [
            'crear' => 'fa-plus-circle',
            'editar' => 'fa-edit',
            'eliminar' => 'fa-trash',
            'ver' => 'fa-eye',
            'login' => 'fa-sign-in-alt',
            'logout' => 'fa-sign-out-alt'
        ];
        
        return $iconos[$accion] ?? 'fa-info-circle';
    }
    
    /**
     * Obtener color según la acción
     */
    private function obtenerColor($accion)
    {
        $colores = [
            'crear' => 'success',
            'editar' => 'warning',
            'eliminar' => 'danger',
            'ver' => 'info',
            'login' => 'primary',
            'logout' => 'secondary'
        ];
        
        return $colores[$accion] ?? 'info';
    }
    
    /**
     * Calcular tiempo transcurrido
     */
    private function tiempoTranscurrido($fecha)
    {
        if (!$fecha) return 'Hace un momento';

        $ahora = time();
        $tiempo = strtotime($fecha);
        $diferencia = $ahora - $tiempo;

        if ($diferencia < 60) {
            return 'Hace un momento';
        } elseif ($diferencia < 3600) {
            $minutos = floor($diferencia / 60);
            return "Hace $minutos " . ($minutos == 1 ? 'minuto' : 'minutos');
        } elseif ($diferencia < 86400) {
            $horas = floor($diferencia / 3600);
            return "Hace $horas " . ($horas == 1 ? 'hora' : 'horas');
        } elseif ($diferencia < 604800) {
            $dias = floor($diferencia / 86400);
            return "Hace $dias " . ($dias == 1 ? 'día' : 'días');
        } else {
            return date('d/m/Y H:i', $tiempo);
        }
    }
    
    /**
     * Crear la tabla si no existe
     */
    public function crearTabla()
    {
        $db = $this->db;
        
        // Verificar si la tabla existe
        if ($db->tableExists('auditoria')) {
            return ['success' => true, 'message' => 'La tabla ya existe'];
        }
        
        $sql = "
        CREATE TABLE auditoria (
            id_auditoria SERIAL PRIMARY KEY,
            id_usuario INTEGER,
            username VARCHAR(50),
            nombre_usuario VARCHAR(200),
            rol_usuario VARCHAR(50),
            accion VARCHAR(50) NOT NULL,
            tabla_afectada VARCHAR(50) NOT NULL,
            id_registro INTEGER,
            descripcion TEXT,
            datos_anteriores TEXT,
            datos_nuevos TEXT,
            ip_address VARCHAR(45),
            user_agent TEXT,
            fecha_accion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );
        
        CREATE INDEX idx_auditoria_usuario ON auditoria(id_usuario);
        CREATE INDEX idx_auditoria_fecha ON auditoria(fecha_accion DESC);
        CREATE INDEX idx_auditoria_tabla ON auditoria(tabla_afectada);
        CREATE INDEX idx_auditoria_accion ON auditoria(accion);
        ";
        
        try {
            $db->query($sql);
            return ['success' => true, 'message' => 'Tabla creada exitosamente'];
        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
