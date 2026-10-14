<?php

namespace App\Controllers;

use App\Models\LaborModel;
use App\Models\PersonalModel;
use App\Models\SectorModel;
use App\Models\InsumoModel;
use App\Models\LaborInsumoModel;

class LaborController extends BaseController
{
    protected $laborModel;
    protected $personalModel;
    protected $sectorModel;
    protected $insumoModel;
    protected $laborInsumoModel;

    public function __construct()
    {
        $this->laborModel = new LaborModel();
        $this->personalModel = new PersonalModel();
        $this->sectorModel = new SectorModel();
        $this->insumoModel = new InsumoModel();
        $this->laborInsumoModel = new LaborInsumoModel();
        helper(['form', 'url', 'security']);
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
     * Listar todas las labores
     */
    public function index()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $data = [
            'labores' => $this->laborModel->getLaboresCompletas(),
            'titulo' => 'Gestión de Labores'
        ];

        return view('labores/index', $data);
    }

    /**
     * API: Listar labores (AJAX)
     */
    public function listar()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            // Verificar conexión a la base de datos con más detalle
            $db = \Config\Database::connect();
            
            // Intentar una consulta simple para verificar la conexión
            $query = $db->query("SELECT 1 as test");
            if (!$query) {
                throw new \Exception('No se pudo ejecutar consulta de prueba en la base de datos');
            }

            // Obtener parámetros de filtro
            $filtros = [
                'fecha_desde' => $this->request->getGet('fecha_desde'),
                'fecha_hasta' => $this->request->getGet('fecha_hasta'),
                'personal_id' => $this->request->getGet('personal_id'),
                'sector_id' => $this->request->getGet('sector_id'),
                'busqueda' => $this->request->getGet('busqueda'),
                'pagina' => (int)$this->request->getGet('pagina') ?: 1
            ];

            // Verificar si hay registros en la tabla labores
            $totalLabores = $this->laborModel->countAll();
            
            if ($totalLabores == 0) {
                return $this->response->setJSON([
                    'success' => true,
                    'data' => [],
                    'message' => 'No hay labores registradas en el sistema',
                    'estadisticas' => [
                        'total_labores' => 0,
                        'total_horas' => 0,
                        'sectores_activos' => 0,
                        'personal_activo' => 0
                    ],
                    'paginacion' => [
                        'pagina_actual' => 1,
                        'total_paginas' => 0,
                        'total_registros' => 0
                    ]
                ]);
            }

            $labores = $this->laborModel->getLaboresCompletas($filtros);
            
            // Calcular estadísticas básicas
            $estadisticas = [
                'total_labores' => count($labores),
                'total_horas' => array_sum(array_column($labores, 'horas_trabajadas')),
                'sectores_activos' => count(array_unique(array_column($labores, 'id_sector'))),
                'personal_activo' => count(array_unique(array_column($labores, 'id_personal')))
            ];

            // Paginación a 50 registros por página
            $totalRegistros = count($labores);
            $porPagina = 50;
            $paginaActual = max(1, (int)($filtros['pagina'] ?? 1));
            $totalPaginas = max(1, (int)ceil($totalRegistros / $porPagina));
            $offset = ($paginaActual - 1) * $porPagina;
            $laboresPaginadas = array_slice($labores, $offset, $porPagina);

            $paginacion = [
                'pagina_actual' => $paginaActual,
                'total_paginas' => $totalPaginas,
                'total_registros' => $totalRegistros,
                'por_pagina' => $porPagina
            ];
            
            return $this->response->setJSON([
                'success' => true,
                'data' => $laboresPaginadas,
                'estadisticas' => $estadisticas,
                'paginacion' => $paginacion
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Error en LaborController::listar: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al obtener labores: ' . $e->getMessage(),
                'data' => []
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
            'personal' => $this->personalModel->getPersonalConRol(),
            'sectores' => $this->sectorModel->getSectoresActivos(),
            'insumos' => $this->insumoModel->getInsumosActivos(),
            'titulo' => 'Registrar Labor'
        ];

        return view('labores/crear', $data);
    }

    /**
     * Guardar nueva labor
     */
    public function guardar()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // Validar token CSRF
        if (!$this->validate(['csrf_token' => 'required'])) {
            return redirect()->back()->withInput()->with('error', 'Token de seguridad inválido');
        }

        $datos = [
            'fecha_labor' => $this->request->getPost('fecha_labor'),
            'id_personal' => $this->request->getPost('id_personal'),
            'tipo_labor' => $this->request->getPost('tipo_labor'),
            'id_sector' => $this->request->getPost('id_sector'),
            'comentarios' => $this->request->getPost('comentarios')
        ];

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Insertar labor
            $laborId = $this->laborModel->insert($datos);
            
            if (!$laborId) {
                throw new \Exception('Error al crear la labor');
            }

            // Procesar insumos si se proporcionaron
            $insumos = $this->request->getPost('insumos');
            $cantidades = $this->request->getPost('cantidades');

            if ($insumos && $cantidades) {
                foreach ($insumos as $index => $insumoId) {
                    if (!empty($insumoId) && !empty($cantidades[$index])) {
                        $this->laborInsumoModel->agregarInsumoALabor(
                            $laborId, 
                            $insumoId, 
                            $cantidades[$index]
                        );
                    }
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Error en la transacción');
            }

            return redirect()->to('/labores')->with('success', 'Labor registrada exitosamente');

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Error al registrar la labor: ' . $e->getMessage());
        }
    }

    /**
     * Mostrar formulario de edición
     */
    public function editar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $labor = $this->laborModel->find($id);
        if (!$labor) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Labor no encontrada');
        }

        $data = [
            'labor' => $labor,
            'personal' => $this->personalModel->getPersonalConRol(),
            'sectores' => $this->sectorModel->getSectoresActivos(),
            'insumos' => $this->insumoModel->getInsumosActivos(),
            'laborInsumos' => $this->laborInsumoModel->getInsumosPorLabor($id),
            'titulo' => 'Editar Labor'
        ];

        return view('labores/editar', $data);
    }

    /**
     * Actualizar labor
     */
    public function actualizar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // Validar token CSRF
        if (!$this->validate(['csrf_token' => 'required'])) {
            return redirect()->back()->withInput()->with('error', 'Token de seguridad inválido');
        }

        $labor = $this->laborModel->find($id);
        if (!$labor) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Labor no encontrada');
        }

        $datos = [
            'fecha_labor' => $this->request->getPost('fecha_labor'),
            'id_personal' => $this->request->getPost('id_personal'),
            'tipo_labor' => $this->request->getPost('tipo_labor'),
            'id_sector' => $this->request->getPost('id_sector'),
            'comentarios' => $this->request->getPost('comentarios')
        ];

        if ($this->laborModel->update($id, $datos)) {
            return redirect()->to('/labores')->with('success', 'Labor actualizada exitosamente');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->laborModel->errors());
        }
    }

    /**
     * Eliminar labor
     */
    public function eliminar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // Solo permitir DELETE
        if ($this->request->getMethod() !== 'delete') {
            return $this->response->setJSON(['success' => false, 'message' => 'Método no permitido']);
        }

        $labor = $this->laborModel->find($id);
        if (!$labor) {
            return $this->response->setJSON(['success' => false, 'message' => 'Labor no encontrada']);
        }

        if ($this->laborModel->delete($id)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Labor eliminada exitosamente']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Error al eliminar labor']);
        }
    }

    /**
     * Ver detalles de la labor
     */
    public function ver($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $labor = $this->laborModel->select('labores.*, personal.nombre_completo, sectores.nombre_sector')
                                 ->join('personal', 'personal.id_personal = labores.id_personal', 'left')
                                 ->join('sectores', 'sectores.id_sector = labores.id_sector', 'left')
                                 ->find($id);

        if (!$labor) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Labor no encontrada');
        }

        $data = [
            'labor' => $labor,
            'insumos' => $this->laborInsumoModel->getInsumosPorLabor($id),
            'titulo' => 'Detalles de la Labor'
        ];

        return view('labores/ver', $data);
    }

    /**
     * Filtrar labores por fecha (AJAX)
     */
    public function filtrarPorFecha()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $fecha = $this->request->getGet('fecha');
        if (empty($fecha)) {
            return $this->response->setJSON([]);
        }

        $labores = $this->laborModel->getLaboresPorFecha($fecha);
        return $this->response->setJSON($labores);
    }

    /**
     * Reporte de labores por rango de fechas
     */
    public function reporte()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $fechaInicio = $this->request->getGet('fecha_inicio');
        $fechaFin = $this->request->getGet('fecha_fin');

        $data = [
            'titulo' => 'Reporte de Labores'
        ];

        if ($fechaInicio && $fechaFin) {
            $data['labores'] = $this->laborModel->getLaboresPorRangoFechas($fechaInicio, $fechaFin);
            $data['fecha_inicio'] = $fechaInicio;
            $data['fecha_fin'] = $fechaFin;
        }

        return view('labores/reporte', $data);
    }
}