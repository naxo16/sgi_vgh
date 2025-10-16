<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Dashboard extends Controller
{
    protected $db;

    public function __construct()
    {
        helper(['url', 'form']);
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        // Verificar si hay sesión activa
        if (!session()->get('logged_in')) {
            return redirect()->to(base_url('login'));
        }

        $data = [
            'estadisticas' => $this->obtenerEstadisticas(),
            'laboresPorSector' => $this->obtenerLaboresPorSector(),
            'distribucionPersonal' => $this->obtenerDistribucionPersonal(),
            'actividadReciente' => $this->obtenerActividadReciente()
        ];

        return view('dashboard', $data);
    }

    /**
     * Método de debug temporal para ver datos reales
     */
    public function debug()
    {
        echo "<h1>Debug Dashboard Data</h1>";
        echo "<style>pre { background: #f5f5f5; padding: 10px; border: 1px solid #ddd; }</style>";
        
        try {
            echo "<h2>Estadísticas:</h2>";
            $estadisticas = $this->obtenerEstadisticas();
            echo "<pre>" . print_r($estadisticas, true) . "</pre>";
        } catch (\Exception $e) {
            echo "<pre style='color: red;'>ERROR: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "</pre>";
        }
        
        try {
            echo "<h2>Labores por Sector:</h2>";
            $laboresPorSector = $this->obtenerLaboresPorSector();
            echo "<pre>" . print_r($laboresPorSector, true) . "</pre>";
        } catch (\Exception $e) {
            echo "<pre style='color: red;'>ERROR: " . $e->getMessage() . "</pre>";
        }
        
        try {
            echo "<h2>Distribución Personal:</h2>";
            $distribucionPersonal = $this->obtenerDistribucionPersonal();
            echo "<pre>" . print_r($distribucionPersonal, true) . "</pre>";
        } catch (\Exception $e) {
            echo "<pre style='color: red;'>ERROR: " . $e->getMessage() . "</pre>";
        }
        
        try {
            echo "<h2>Actividad Reciente:</h2>";
            $actividadReciente = $this->obtenerActividadReciente();
            echo "<pre>" . print_r($actividadReciente, true) . "</pre>";
        } catch (\Exception $e) {
            echo "<pre style='color: red;'>ERROR: " . $e->getMessage() . "</pre>";
        }

        // Debug manual de queries
        echo "<h2>Debug Manual:</h2>";
        try {
            $total = $this->db->table('personal')->countAllResults();
            echo "<p>Total personal (query manual): $total</p>";
            
            $labores30 = $this->db->table('labores')
                ->where('fecha_labor >=', date('Y-m-d', strtotime('-30 days')))
                ->countAllResults();
            echo "<p>Labores últimos 30 días: $labores30</p>";
            
            $sectoresActivos = $this->db->table('sectores')
                ->where('is_active', 1)
                ->countAllResults();
            echo "<p>Sectores activos: $sectoresActivos</p>";
            
        } catch (\Exception $e) {
            echo "<pre style='color: red;'>ERROR en debug manual: " . $e->getMessage() . "</pre>";
        }
    }

    /**
     * Obtener estadísticas principales del dashboard
     */
    private function obtenerEstadisticas()
    {
        try {
            // Trabajadores activos (todos los que están en la tabla personal)
            $trabajadoresActivos = $this->db->table('personal')
                ->countAllResults();

            // Labores registradas (últimos 30 días)
            $laboresRegistradas = $this->db->table('labores')
                ->where('fecha_labor >=', date('Y-m-d', strtotime('-30 days')))
                ->countAllResults();

            // Comparación con semana anterior
            $laboresUltimaSemana = $this->db->table('labores')
                ->where('fecha_labor >=', date('Y-m-d', strtotime('-7 days')))
                ->countAllResults();
            
            $laboresSemanaAnterior = $this->db->table('labores')
                ->where('fecha_labor >=', date('Y-m-d', strtotime('-14 days')))
                ->where('fecha_labor <', date('Y-m-d', strtotime('-7 days')))
                ->countAllResults();

            $cambioLabores = $laboresSemanaAnterior > 0 
                ? round((($laboresUltimaSemana - $laboresSemanaAnterior) / $laboresSemanaAnterior) * 100, 1)
                : 0;

            // Inicializar valores de insumos
            $totalInsumos = 0;
            $cambioInsumos = 0;

            // Verificar si existe la tabla movimientos_insumos_stock
            try {
                $tablaExiste = $this->db->query(
                    "SELECT EXISTS (
                        SELECT FROM information_schema.tables 
                        WHERE table_schema = 'public' 
                        AND table_name = 'movimientos_insumos_stock'
                    )"
                )->getRow();

                if ($tablaExiste && $tablaExiste->exists) {
                    // Insumos consumidos (valor total últimos 30 días)
                    $insumosConsumidos = $this->db->query("
                        SELECT COALESCE(SUM(i.precio_unitario * ABS(COALESCE(mis.cantidad, 0))), 0) as total
                        FROM movimientos_insumos_stock mis
                        JOIN insumos i ON i.id_insumo = mis.id_insumo
                        WHERE mis.tipo_movimiento = 'salida'
                        AND mis.fecha_movimiento >= ?
                    ", [date('Y-m-d', strtotime('-30 days'))])->getRow();

                    $totalInsumos = $insumosConsumidos ? (float)$insumosConsumidos->total : 0;

                    // Comparación mes anterior
                    $insumosMesAnterior = $this->db->query("
                        SELECT COALESCE(SUM(i.precio_unitario * ABS(COALESCE(mis.cantidad, 0))), 0) as total
                        FROM movimientos_insumos_stock mis
                        JOIN insumos i ON i.id_insumo = mis.id_insumo
                        WHERE mis.tipo_movimiento = 'salida'
                        AND mis.fecha_movimiento >= ?
                        AND mis.fecha_movimiento < ?
                    ", [date('Y-m-d', strtotime('-60 days')), date('Y-m-d', strtotime('-30 days'))])->getRow();

                    $totalInsumosMesAnterior = $insumosMesAnterior ? (float)$insumosMesAnterior->total : 0;
                    $cambioInsumos = $totalInsumosMesAnterior > 0
                        ? round((($totalInsumos - $totalInsumosMesAnterior) / $totalInsumosMesAnterior) * 100, 1)
                        : 0;
                }
            } catch (\Exception $e) {
                // Si hay error con movimientos_insumos_stock, continuar con 0
                log_message('warning', 'Tabla movimientos_insumos_stock no disponible: ' . $e->getMessage());
            }

            // Sectores activos
            $sectoresActivos = $this->db->table('sectores')
                ->where('is_active', 1)
                ->countAllResults();

            $totalSectores = $this->db->table('sectores')->countAllResults();
            $porcentajeSectores = $totalSectores > 0 
                ? round(($sectoresActivos / $totalSectores) * 100, 0)
                : 0;

            // Comparación trabajadores este mes vs mes anterior
            $cambioTrabajadores = 0; // Por ahora sin cambio, se puede calcular después

            return [
                'trabajadores_activos' => $trabajadoresActivos,
                'cambio_trabajadores' => $cambioTrabajadores,
                'labores_registradas' => $laboresRegistradas,
                'cambio_labores' => $cambioLabores,
                'insumos_consumidos' => $totalInsumos,
                'cambio_insumos' => $cambioInsumos,
                'sectores_activos' => $sectoresActivos,
                'porcentaje_sectores' => $porcentajeSectores
            ];
        } catch (\Exception $e) {
            log_message('error', 'Error en obtenerEstadisticas: ' . $e->getMessage());
            return [
                'trabajadores_activos' => 0,
                'cambio_trabajadores' => 0,
                'labores_registradas' => 0,
                'cambio_labores' => 0,
                'insumos_consumidos' => 0,
                'cambio_insumos' => 0,
                'sectores_activos' => 0,
                'porcentaje_sectores' => 0
            ];
        }
    }

    /**
     * Obtener labores por sector (últimos 30 días)
     */
    private function obtenerLaboresPorSector()
    {
        try {
            $result = $this->db->query("
                SELECT 
                    s.nombre_sector,
                    COUNT(l.id_labor) as total_labores,
                    SUM(COALESCE(l.horas_trabajadas, 0)) as total_horas
                FROM sectores s
                LEFT JOIN labores l ON l.id_sector = s.id_sector 
                    AND l.fecha_labor >= ?
                WHERE s.is_active = 1
                GROUP BY s.id_sector, s.nombre_sector
                ORDER BY total_labores DESC
                LIMIT 5
            ", [date('Y-m-d', strtotime('-30 days'))])->getResultArray();

            return $result ?: [];
        } catch (\Exception $e) {
            log_message('error', 'Error en obtenerLaboresPorSector: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener distribución de personal por rol
     */
    private function obtenerDistribucionPersonal()
    {
        try {
            $result = $this->db->query("
                SELECT 
                    r.nombre_rol,
                    COUNT(p.id_personal) as total,
                    CASE 
                        WHEN r.nombre_rol ILIKE '%administrador%' THEN '#ffc107'
                        WHEN r.nombre_rol ILIKE '%supervisor%' THEN '#fd7e14'
                        WHEN r.nombre_rol ILIKE '%operario%' OR r.nombre_rol ILIKE '%trabajador%' THEN '#28a745'
                        WHEN r.nombre_rol ILIKE '%temporal%' THEN '#6c757d'
                        ELSE '#17a2b8'
                    END as color
                FROM roles r
                LEFT JOIN personal p ON p.rol_id = r.id_rol
                GROUP BY r.id_rol, r.nombre_rol
                HAVING COUNT(p.id_personal) > 0
                ORDER BY total DESC
            ")->getResultArray();

            return $result ?: [];
        } catch (\Exception $e) {
            log_message('error', 'Error en obtenerDistribucionPersonal: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener actividad reciente (últimas 10 acciones)
     */
    private function obtenerActividadReciente()
    {
        try {
            $actividades = [];

            // Últimas labores registradas
            $labores = $this->db->query("
                SELECT 
                    'labor' as tipo,
                    l.fecha_labor as fecha,
                    l.tipo_labor,
                    l.comentarios,
                    s.nombre_sector,
                    p.nombre_completo as responsable,
                    l.fecha_labor as created_at
                FROM labores l
                LEFT JOIN sectores s ON s.id_sector = l.id_sector
                LEFT JOIN personal p ON p.id_personal = l.id_personal
                ORDER BY l.fecha_labor DESC, l.id_labor DESC
                LIMIT 3
            ")->getResultArray();

            foreach ($labores as $labor) {
                $titulo = 'Nueva labor registrada: ' . ($labor['tipo_labor'] ?: 'Sin tipo');
                if (!empty($labor['comentarios'])) {
                    $titulo .= ' - ' . substr($labor['comentarios'], 0, 50);
                    if (strlen($labor['comentarios']) > 50) {
                        $titulo .= '...';
                    }
                }
                
                $actividades[] = [
                    'tipo' => 'labor',
                    'icono' => 'fa-tractor',
                    'color' => 'success',
                    'titulo' => $titulo,
                    'subtitulo' => ($labor['nombre_sector'] ?: 'Sector no especificado'),
                    'tiempo' => $this->tiempoTranscurrido($labor['created_at']),
                    'responsable' => $labor['responsable'] ?: 'Sin asignar'
                ];
            }

            // Últimos trabajadores registrados
            $trabajadores = $this->db->query("
                SELECT 
                    'personal' as tipo,
                    p.nombre_completo,
                    r.nombre_rol,
                    p.fecha_ingreso as created_at
                FROM personal p
                LEFT JOIN roles r ON r.id_rol = p.rol_id
                ORDER BY p.id_personal DESC
                LIMIT 2
            ")->getResultArray();

            foreach ($trabajadores as $trabajador) {
                $actividades[] = [
                    'tipo' => 'personal',
                    'icono' => 'fa-user-plus',
                    'color' => 'info',
                    'titulo' => 'Nuevo trabajador registrado: ' . $trabajador['nombre_completo'],
                    'subtitulo' => $trabajador['nombre_rol'] ?: 'Sin rol',
                    'tiempo' => $this->tiempoTranscurrido($trabajador['created_at']),
                    'responsable' => ''
                ];
            }

            // Últimos consumos de insumos (solo si la tabla existe)
            try {
                $tablaExiste = $this->db->query(
                    "SELECT EXISTS (
                        SELECT FROM information_schema.tables 
                        WHERE table_schema = 'public' 
                        AND table_name = 'movimientos_insumos_stock'
                    )"
                )->getRow();

                if ($tablaExiste && $tablaExiste->exists) {
                    $insumos = $this->db->query("
                        SELECT 
                            'insumo' as tipo,
                            i.nombre_insumo,
                            s.nombre_sector,
                            mis.cantidad,
                            mis.fecha_movimiento,
                            mis.fecha_movimiento as created_at
                        FROM movimientos_insumos_stock mis
                        JOIN insumos i ON i.id_insumo = mis.id_insumo
                        LEFT JOIN sectores s ON s.id_sector = mis.id_sector
                        WHERE mis.tipo_movimiento = 'salida'
                        ORDER BY mis.fecha_movimiento DESC, mis.id_movimiento DESC
                        LIMIT 3
                    ")->getResultArray();

                    foreach ($insumos as $insumo) {
                        $actividades[] = [
                            'tipo' => 'insumo',
                            'icono' => 'fa-box',
                            'color' => 'warning',
                            'titulo' => 'Consumo de insumos: ' . $insumo['nombre_insumo'],
                            'subtitulo' => ($insumo['nombre_sector'] ?: 'Sin sector'),
                            'tiempo' => $this->tiempoTranscurrido($insumo['created_at']),
                            'responsable' => ''
                        ];
                    }
                }
            } catch (\Exception $e) {
                // Si la tabla no existe, continuar sin insumos
                log_message('warning', 'Tabla movimientos_insumos_stock no disponible en actividad reciente');
            }

            // Ordenar por fecha más reciente
            usort($actividades, function($a, $b) {
                return strcmp($b['tiempo'], $a['tiempo']);
            });

            return array_slice($actividades, 0, 10);
        } catch (\Exception $e) {
            log_message('error', 'Error en obtenerActividadReciente: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Calcular tiempo transcurrido desde una fecha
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
            return date('d/m/Y', $tiempo);
        }
    }
}