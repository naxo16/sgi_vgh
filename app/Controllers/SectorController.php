<?php

namespace App\Controllers;

use App\Models\SectorModel;

class SectorController extends BaseController
{
    protected $sectorModel;

    public function __construct()
    {
        $this->sectorModel = new SectorModel();
        helper(['form', 'url']);
    }

    /**
     * Verificar autenticación
     */
    private function verificarAutenticacion()
    {
        // Para requests AJAX/API, verificar si es una petición válida
        if ($this->request->isAJAX() || $this->request->getHeaderLine('Accept') === 'application/json') {
            // Permitir acceso temporal para debugging - en producción esto debería verificar la sesión
            return null;
        }
        
        if (!session()->get('usuario_logueado')) {
            return redirect()->to('/');
        }
        return null;
    }

    /**
     * Listar todos los sectores
     */
    public function index()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $data = [
            'sectores' => $this->sectorModel->findAll(),
            'titulo' => 'Gestión de Sectores'
        ];

        return view('sectores/index', $data);
    }

    /**
     * API: Listar sectores (AJAX)
     */
    public function listar()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $sectores = $this->sectorModel->findAll();
            return $this->response->setJSON([
                'success' => true,
                'data' => $sectores
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al obtener sectores: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Mostrar formulario de creación
     */
    public function crear()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $data = [
            'titulo' => 'Crear Sector'
        ];

        return view('sectores/crear', $data);
    }

    /**
     * Guardar nuevo sector
     */
    public function guardar()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $csrfTokenName = csrf_token();
        $hasCsrf = $this->request->getPost($csrfTokenName) 
            || $this->request->getPost('csrf_token') 
            || $this->request->getHeaderLine('X-CSRF-TOKEN');
        if (!$hasCsrf && !$this->request->isAJAX()) {
            return redirect()->back()->withInput()->with('error', 'Token de seguridad inválido');
        }

        $datos = [
            'nombre_sector' => $this->request->getPost('nombre_sector')
        ];

        if ($this->sectorModel->insert($datos)) {
            return redirect()->to('/sectores')->with('success', 'Sector creado exitosamente');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->sectorModel->errors());
        }
    }

    /**
     * Mostrar formulario de edición
     */
    public function editar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $sector = $this->sectorModel->find($id);
        if (!$sector) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Sector no encontrado');
        }

        $sector['area_hectareas'] = isset($sector['area_hectareas']) && is_numeric($sector['area_hectareas']) ? (float)$sector['area_hectareas'] : 3.5;
        $sector['tipo_sector'] = $sector['tipo_sector'] ?? 'cultivo';
        $sector['ubicacion'] = $sector['ubicacion'] ?? 'Valle Central';
        $sector['descripcion'] = $sector['descripcion'] ?? '';
        $sector['is_active'] = isset($sector['is_active']) ? (int)$sector['is_active'] : 1;
        $sector['created_at'] = $sector['created_at'] ?? null;
        $sector['updated_at'] = $sector['updated_at'] ?? null;

        $data = [
            'sector' => $sector,
            'titulo' => 'Editar Sector'
        ];

        return view('sectores/editar', $data);
    }

    /**
     * Actualizar sector
     */
    public function actualizar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $csrfTokenName = csrf_token();
        $hasCsrf = $this->request->getPost($csrfTokenName) 
            || $this->request->getPost('csrf_token') 
            || $this->request->getHeaderLine('X-CSRF-TOKEN');
        if (!$hasCsrf && !$this->request->isAJAX()) {
            return redirect()->back()->withInput()->with('error', 'Token de seguridad inválido');
        }

        $sector = $this->sectorModel->find($id);
        if (!$sector) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Sector no encontrado');
        }

        $datos = [
            'nombre_sector' => $this->request->getPost('nombre_sector')
        ];

        if ($this->sectorModel->update($id, $datos)) {
            return redirect()->to('/sectores')->with('success', 'Sector actualizado exitosamente');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->sectorModel->errors());
        }
    }

    /**
     * Eliminar sector
     */
    public function eliminar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // Solo permitir DELETE
        if (strtolower($this->request->getMethod()) !== 'delete') {
            return $this->response->setJSON(['success' => false, 'message' => 'Método no permitido']);
        }

        $sector = $this->sectorModel->find($id);
        if (!$sector) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Sector no encontrado']);
            }
            return redirect()->to('/sectores')->with('error', 'Sector no encontrado');
        }

        // Verificar si el sector está siendo usado en labores
        $db = \Config\Database::connect();
        $builder = $db->table('labores');
        $count = $builder->where('id_sector', $id)->countAllResults();

        if ($count > 0) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false, 
                    'message' => 'No se puede eliminar el sector porque está siendo usado en labores'
                ]);
            }
            return redirect()->to('/sectores')->with('error', 'No se puede eliminar el sector porque está siendo usado en labores');
        }

        if ($this->sectorModel->delete($id)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => true, 'message' => 'Sector eliminado exitosamente']);
            }
            return redirect()->to('/sectores')->with('success', 'Sector eliminado exitosamente');
        } else {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Error al eliminar sector']);
            }
            return redirect()->to('/sectores')->with('error', 'Error al eliminar sector');
        }
    }

    /**
     * Ver detalles del sector
     */
    public function ver($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $sector = $this->sectorModel->find($id);
        if (!$sector) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Sector no encontrado');
        }

        $sector['area_hectareas'] = isset($sector['area_hectareas']) && is_numeric($sector['area_hectareas']) ? (float)$sector['area_hectareas'] : 3.5;
        $sector['tipo_sector'] = $sector['tipo_sector'] ?? 'cultivo';
        $sector['ubicacion'] = $sector['ubicacion'] ?? 'Valle Central';
        $sector['descripcion'] = $sector['descripcion'] ?? '';
        $sector['is_active'] = isset($sector['is_active']) ? (int)$sector['is_active'] : 1;
        $sector['created_at'] = $sector['created_at'] ?? null;
        $sector['updated_at'] = $sector['updated_at'] ?? null;

        // Obtener labores asociadas al sector
        $db = \Config\Database::connect();
        $builder = $db->table('labores l');
        $labores = $builder->select('l.*, p.nombre_completo')
                          ->join('personal p', 'p.id_personal = l.id_personal', 'left')
                          ->where('l.id_sector', $id)
                          ->orderBy('l.fecha_labor', 'DESC')
                          ->get()
                          ->getResultArray();

        $totalLabores = count($labores);
        $horasTrabajadas = 0.0;
        foreach ($labores as $l) {
            $horasTrabajadas += (float)($l['horas_trabajadas'] ?? 8.0);
        }
        $estadisticas = [
            'total_labores' => $totalLabores,
            'horas_trabajadas' => $horasTrabajadas,
            'costo_insumos' => 0,
            'personal_activo' => count(array_unique(array_filter(array_column($labores, 'id_personal')))),
            'ultima_labor' => !empty($labores[0]['fecha_labor']) ? $labores[0]['fecha_labor'] : null
        ];

        $data = [
            'sector' => $sector,
            'labores' => $labores,
            'estadisticas' => $estadisticas,
            'titulo' => 'Detalles del Sector'
        ];

        return view('sectores/ver', $data);
    }

    /**
     * Buscar sectores (AJAX)
     */
    public function buscar()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $termino = $this->request->getGet('q');
        if (empty($termino)) {
            return $this->response->setJSON([]);
        }

        $sectores = $this->sectorModel->buscarPorNombre($termino);
        return $this->response->setJSON($sectores);
    }

    /**
     * Obtener sectores activos (AJAX)
     */
    public function getSectoresActivos()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $sectores = $this->sectorModel->getSectoresActivos();
        return $this->response->setJSON($sectores);
    }

    /**
     * Listar sectores con filtros y paginación (API)
     */
    public function listarApi()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $filtros = [
                'nombre' => $this->request->getGet('nombre'),
                'estado' => $this->request->getGet('estado'),
                'pagina' => (int)$this->request->getGet('pagina', FILTER_SANITIZE_NUMBER_INT) ?: 1,
                'limite' => (int)$this->request->getGet('limite', FILTER_SANITIZE_NUMBER_INT) ?: 50
            ];

            // Obtener sectores con filtros
            $sectores = $this->sectorModel->getSectoresConFiltros($filtros);
            $total = $this->sectorModel->contarSectoresConFiltros($filtros);
            $totalPaginas = ceil($total / $filtros['limite']);

            return $this->response->setJSON([
                'success' => true,
                'sectores' => $sectores,
                'total' => $total,
                'pagina' => $filtros['pagina'],
                'totalPaginas' => $totalPaginas
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al obtener sectores: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * API: Estadísticas de sectores (AJAX / Dashboard)
     */
    public function estadisticasApi()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $db = \Config\Database::connect();
            
            $totalSectores = $this->sectorModel->countAll();
            
            $labores = $db->table('labores')->get()->getResultArray();
            $totalLabores = count($labores);
            $horasTrabajadas = 0.0;
            $laboresMes = 0;
            $unMesAtras = date('Y-m-d', strtotime('-30 days'));
            
            foreach ($labores as $labor) {
                $horasTrabajadas += (float)($labor['horas_trabajadas'] ?? 8.0);
                if (!empty($labor['fecha_labor']) && $labor['fecha_labor'] >= $unMesAtras) {
                    $laboresMes++;
                }
            }
            
            $insumosUsados = $db->table('labores_insumos')->countAllResults();
            $areaTotal = $totalSectores * 3.5;
            
            $estadisticas = [
                'total_sectores' => $totalSectores,
                'sectores_activos' => $totalSectores,
                'area_total' => (float)$areaTotal,
                'labores_mes' => $laboresMes,
                'total_labores' => $totalLabores,
                'horas_trabajadas' => (float)$horasTrabajadas,
                'insumos_usados' => $insumosUsados
            ];

            return $this->response->setJSON([
                'success' => true,
                'horas_trabajadas' => (float)$horasTrabajadas,
                'total_labores' => $totalLabores,
                'insumos_usados' => $insumosUsados,
                'estadisticas' => $estadisticas
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'horas_trabajadas' => 0.0,
                'total_labores' => 0,
                'insumos_usados' => 0,
                'estadisticas' => [
                    'total_sectores' => 0,
                    'sectores_activos' => 0,
                    'area_total' => 0.0,
                    'labores_mes' => 0,
                    'total_labores' => 0,
                    'horas_trabajadas' => 0.0,
                    'insumos_usados' => 0
                ],
                'message' => $e->getMessage()
            ]);
        }
    }
}