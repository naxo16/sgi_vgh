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
        if ($this->request->isAJAX() || $this->request->getHeaderLine('Accept') === 'application/json') {
            return null;
        }
        
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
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

        try {
            $data = [
                'sectores' => $this->sectorModel->findAll(),
                'titulo' => 'Gestión de Sectores'
            ];
        } catch (\Exception $e) {
            $data = [
                'sectores' => [],
                'titulo' => 'Gestión de Sectores',
                'error' => 'Error al cargar datos: ' . $e->getMessage()
            ];
        }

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

        // Collect and normalize input
        $area = $this->request->getPost('area_hectareas');
        if ($area !== null) {
            $area = str_replace(',', '.', $area);
        }

        $datos = [
            'nombre_sector' => $this->request->getPost('nombre_sector'),
            'tipo_sector' => $this->request->getPost('tipo_sector'),
            'area_hectareas' => $area,
            'ubicacion' => $this->request->getPost('ubicacion'),
            'descripcion' => $this->request->getPost('descripcion'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ];

        try {
            // Unicidad: verificar si ya existe un sector con el mismo nombre
            $existing = $this->sectorModel->buscarPorNombre($datos['nombre_sector']);
            if ($existing) {
                return redirect()->back()->withInput()->with('errors', ['nombre_sector' => 'Este nombre de sector ya existe']);
            }

            if ($this->sectorModel->insert($datos)) {
                return redirect()->to('/sectores')->with('success', 'Sector creado exitosamente');
            } else {
                // Debug logging
                log_message('debug', 'Sector::guardar - datos recibidos: ' . json_encode($datos));
                log_message('debug', 'Sector::guardar - errores modelo: ' . json_encode($this->sectorModel->errors()));
                return redirect()->back()->withInput()->with('errors', $this->sectorModel->errors());
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Error al guardar: ' . $e->getMessage());
        }
    }

    /**
     * Mostrar formulario de edición
     */
    public function editar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $sector = $this->sectorModel->find($id);
            if (!$sector) {
                return redirect()->to('/sectores')->with('error', 'Sector no encontrado');
            }

            // Obtener últimas labores para mostrar estadísticas en la vista de edición
            $db = \Config\Database::connect();
            $builder = $db->table('labores l');
            $labores_recientes = $builder->select('l.*, p.nombre_completo as nombre_personal')
                              ->join('personal p', 'p.id_personal = l.id_personal', 'left')
                              ->where('l.id_sector', $id)
                              ->orderBy('l.fecha_labor', 'DESC')
                              ->limit(10)
                              ->get()
                              ->getResultArray();

            $total_labores = count($labores_recientes);
            $horas_trabajadas = 0;
            $personal_ids = [];
            $ultima_labor = null;
            foreach ($labores_recientes as $lr) {
                if (!empty($lr['horas_trabajadas'])) {
                    $horas_trabajadas += (float)$lr['horas_trabajadas'];
                }
                if (!empty($lr['id_personal'])) {
                    $personal_ids[$lr['id_personal']] = true;
                }
                if (empty($ultima_labor) || strtotime($lr['fecha_labor']) > strtotime($ultima_labor)) {
                    $ultima_labor = $lr['fecha_labor'];
                }
            }

            $estadisticas = [
                'total_labores' => $total_labores,
                'horas_trabajadas' => $horas_trabajadas,
                'costo_insumos' => 0,
                'personal_activo' => count(array_keys($personal_ids)),
                'ultima_labor' => $ultima_labor
            ];

            $data = [
                'sector' => $sector,
                'titulo' => 'Editar Sector',
                'labores_recientes' => $labores_recientes,
                'estadisticas' => $estadisticas
            ];

            return view('sectores/editar', $data);
        } catch (\Exception $e) {
            return redirect()->to('/sectores')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Actualizar sector
     */
    public function actualizar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $sector = $this->sectorModel->find($id);
            if (!$sector) {
                return redirect()->to('/sectores')->with('error', 'Sector no encontrado');
            }

            // Collect and normalize input
            $area = $this->request->getPost('area_hectareas');
            if ($area !== null) {
                $area = str_replace(',', '.', $area);
            }

            $datos = [
                'nombre_sector' => $this->request->getPost('nombre_sector'),
                'tipo_sector' => $this->request->getPost('tipo_sector'),
                'area_hectareas' => $area,
                'ubicacion' => $this->request->getPost('ubicacion'),
                'descripcion' => $this->request->getPost('descripcion'),
                'is_active' => $this->request->getPost('is_active') ? 1 : 0,
            ];

            // Unicidad: si el nombre fue cambiado, asegurar que no exista otro registro con ese nombre
            $existing = $this->sectorModel->buscarPorNombre($datos['nombre_sector']);
            if ($existing && $existing['id_sector'] != $id) {
                return redirect()->back()->withInput()->with('errors', ['nombre_sector' => 'Este nombre de sector ya existe']);
            }

            if ($this->sectorModel->update($id, $datos)) {
                return redirect()->to('/sectores')->with('success', 'Sector actualizado exitosamente');
            } else {
                // Debug logging
                log_message('debug', 'Sector::actualizar - id: ' . $id . ' datos: ' . json_encode($datos));
                log_message('debug', 'Sector::actualizar - errores modelo: ' . json_encode($this->sectorModel->errors()));
                return redirect()->back()->withInput()->with('errors', $this->sectorModel->errors());
            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Error al actualizar: ' . $e->getMessage());
        }
    }

    /**
     * Eliminar sector
     */
    public function eliminar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // Aceptar DELETE o POST (algunos clientes o servidores no permiten DELETE directo)
        $method = strtolower($this->request->getMethod());
        if (!in_array($method, ['delete', 'post'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Método no permitido']);
        }

        try {
            $sector = $this->sectorModel->find($id);
            if (!$sector) {
                return $this->response->setJSON(['success' => false, 'message' => 'Sector no encontrado']);
            }

            // Verificar si el sector está siendo usado en labores
            $db = \Config\Database::connect();
            $builder = $db->table('labores');
            $count = $builder->where('id_sector', $id)->countAllResults();

            if ($count > 0) {
                return $this->response->setJSON([
                    'success' => false, 
                    'message' => 'No se puede eliminar el sector porque está siendo usado en labores'
                ]);
            }

            if ($this->sectorModel->delete($id)) {
                return $this->response->setJSON(['success' => true, 'message' => 'Sector eliminado exitosamente']);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Error al eliminar sector']);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Ver detalles del sector
     */
    public function ver($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $sector = $this->sectorModel->find($id);
            if (!$sector) {
                return redirect()->to('/sectores')->with('error', 'Sector no encontrado');
            }

            // Obtener labores asociadas al sector (últimas 10)
            $db = \Config\Database::connect();
            $builder = $db->table('labores l');
            $labores_recientes = $builder->select('l.*, p.nombre_completo as nombre_personal')
                              ->join('personal p', 'p.id_personal = l.id_personal', 'left')
                              ->where('l.id_sector', $id)
                              ->orderBy('l.fecha_labor', 'DESC')
                              ->limit(10)
                              ->get()
                              ->getResultArray();

            // Calcular estadísticas simples basadas en las labores
            $total_labores = count($labores_recientes);
            $horas_trabajadas = 0;
            $personal_ids = [];
            $ultima_labor = null;
            foreach ($labores_recientes as $lr) {
                if (!empty($lr['horas_trabajadas'])) {
                    $horas_trabajadas += (float)$lr['horas_trabajadas'];
                }
                if (!empty($lr['id_personal'])) {
                    $personal_ids[$lr['id_personal']] = true;
                }
                if (empty($ultima_labor) || strtotime($lr['fecha_labor']) > strtotime($ultima_labor)) {
                    $ultima_labor = $lr['fecha_labor'];
                }
            }

            $estadisticas = [
                'total_labores' => $total_labores,
                'horas_trabajadas' => $horas_trabajadas,
                // Cálculo de costo de insumos no implementado en detalle; dejar 0 por ahora
                'costo_insumos' => 0,
                'personal_activo' => count(array_keys($personal_ids)),
                'ultima_labor' => $ultima_labor
            ];

            $data = [
                'sector' => $sector,
                'labores_recientes' => $labores_recientes,
                'estadisticas' => $estadisticas,
                'titulo' => 'Detalles del Sector'
            ];

            return view('sectores/ver', $data);
        } catch (\Exception $e) {
            return redirect()->to('/sectores')->with('error', 'Error: ' . $e->getMessage());
        }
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

        try {
            $sectores = $this->sectorModel->like('nombre_sector', $termino)
                                         ->limit(10)
                                         ->findAll();
            return $this->response->setJSON($sectores);
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => $e->getMessage()]);
        }
    }

    /**
     * Obtener sectores activos (AJAX)
     */
    public function getSectoresActivos()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $sectores = $this->sectorModel->findAll();
            return $this->response->setJSON($sectores);
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => $e->getMessage()]);
        }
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
                'pagina' => (int)$this->request->getGet('pagina') ?: 1,
                'limite' => (int)$this->request->getGet('limite') ?: 10
            ];

            $builder = $this->sectorModel->builder();
            
            if (!empty($filtros['nombre'])) {
                $builder->like('nombre_sector', $filtros['nombre']);
            }

            $total = $builder->countAllResults(false);
            
            $sectores = $builder->orderBy('nombre_sector', 'ASC')
                               ->limit($filtros['limite'], ($filtros['pagina'] - 1) * $filtros['limite'])
                               ->get()
                               ->getResultArray();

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
     * Obtener estadísticas generales de sectores (API)
     */
    public function estadisticasApi()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $db = \Config\Database::connect();
            
            // Total de sectores
            $total_sectores = $this->sectorModel->countAll();
            
            // Sectores activos
            $sectores_activos = $this->sectorModel->where('is_active', 1)->countAllResults(false);
            
            // Área total
            $result = $this->sectorModel->selectSum('area_hectareas')->first();
            $area_total = $result['area_hectareas'] ?? 0;
            
            // Labores del mes actual
            $builder = $db->table('labores');
            $labores_mes = $builder->where('EXTRACT(MONTH FROM fecha_labor)', date('n'))
                                  ->where('EXTRACT(YEAR FROM fecha_labor)', date('Y'))
                                  ->countAllResults();

            return $this->response->setJSON([
                'success' => true,
                'estadisticas' => [
                    'total_sectores' => $total_sectores,
                    'sectores_activos' => $sectores_activos,
                    'area_total' => $area_total,
                    'labores_mes' => $labores_mes
                ]
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
            ]);
        }
    }
}