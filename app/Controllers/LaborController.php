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
        // Detectar si la petición es AJAX o espera JSON
        $isApiRequest = $this->request->isAJAX() || $this->request->getHeaderLine('Accept') === 'application/json';

        // Compatibilidad: aceptar 'logged_in' (usado por Home::authenticate) o 'usuario_logueado'
        $logueado = session()->get('logged_in') || session()->get('usuario_logueado');

        if (!$logueado) {
            if ($isApiRequest) {
                // Para peticiones AJAX/API, devolver 401 JSON en lugar de permitir el acceso
                return $this->response->setStatusCode(401)
                    ->setJSON([
                        'success' => false,
                        'message' => 'No autenticado'
                    ]);
            }

            // Petición normal: redirigir a login
            return redirect()->to('/');
        }
        
        // Verificar permisos de acceso
        if (!puede_acceder('labores')) {
            if ($isApiRequest) {
                return $this->response->setStatusCode(403)
                    ->setJSON([
                        'success' => false,
                        'message' => 'No tiene permisos para acceder a esta sección'
                    ]);
            }
            session()->setFlashdata('error', 'No tiene permisos para acceder a esta sección');
            return redirect()->to('/menu');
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

        // Headers anti-caché
        $this->response->setHeader('Cache-Control', 'no-cache, no-store, must-revalidate');
        $this->response->setHeader('Pragma', 'no-cache');
        $this->response->setHeader('Expires', '0');

        $data = [
            'labores' => $this->laborModel->getLaboresCompletas(),
            'titulo' => 'Cuaderno de Campo',
            'seccion_activa' => 'labores',
            'puede_editar' => puede_editar('labores'),
            'puede_eliminar' => puede_eliminar('labores'),
            'puede_crear' => puede_crear('labores')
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

            // Obtener conteo de insumos de todas las labores en una sola consulta
            $insumosCountMap = [];
            if (!empty($labores)) {
                $laborIds = array_column($labores, 'id_labor');
                if (!empty($laborIds)) {
                    $db = \Config\Database::connect();
                    $builder = $db->table('labores_insumos');
                    $insumosData = $builder->select('id_labor, COUNT(*) as total')
                                          ->whereIn('id_labor', $laborIds)
                                          ->groupBy('id_labor')
                                          ->get()
                                          ->getResultArray();
                    
                    foreach ($insumosData as $row) {
                        $insumosCountMap[$row['id_labor']] = (int)$row['total'];
                    }
                }
            }

            // Normalizar los campos para el front-end (evitar 'undefined')
            $normalizados = [];
            foreach ($labores as $l) {
                $id = $l['id_labor'] ?? ($l['id'] ?? null);
                $insumosCount = $insumosCountMap[$id] ?? 0;

                $normalizados[] = [
                    'id_labor' => $id,
                    'fecha_labor' => $l['fecha_labor'] ?? null,
                    'nombre_personal' => $l['nombre_completo'] ?? 'Sin asignar',
                    'nombre_sector' => $l['nombre_sector'] ?? 'Sin sector',
                    'descripcion_labor' => $l['comentarios'] ?? $l['tipo_labor'] ?? '',
                    'horas_trabajadas' => $l['horas_trabajadas'] ?? 0,
                    'insumos_count' => (int) $insumosCount,
                    'is_active' => isset($l['is_active']) ? (int)$l['is_active'] : 1
                ];
            }

            // Calcular estadísticas básicas sobre los datos normalizados
            $estadisticas = [
                'total_labores' => count($normalizados),
                'total_horas' => array_sum(array_column($normalizados, 'horas_trabajadas')),
                'sectores_activos' => count(array_unique(array_column($normalizados, 'nombre_sector'))),
                'personal_activo' => count(array_unique(array_column($normalizados, 'nombre_personal')))
            ];

            // Paginación básica (por ahora todo en una página)
            $paginacion = [
                'pagina_actual' => $filtros['pagina'],
                'total_paginas' => 1,
                'total_registros' => count($normalizados)
            ];

            return $this->response->setJSON([
                'success' => true,
                'data' => $normalizados,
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

        try {
            $data = [
                'personal' => $this->personalModel->getPersonalConRol(),
                'sectores' => $this->sectorModel->getSectoresActivos(),
                'insumos' => $this->insumoModel->getInsumosActivos(),
                'titulo' => 'Registrar Labor'
            ];

            return view('labores/crear', $data);
        } catch (\Exception $e) {
            log_message('error', 'Error en LaborController::crear: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            
            // Si es AJAX, devolver JSON
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(500)->setJSON([
                    'success' => false,
                    'message' => 'Error al cargar formulario: ' . $e->getMessage()
                ]);
            }
            
            // Si no, mostrar error al usuario
            return redirect()->back()->with('error', 'Error al cargar formulario: ' . $e->getMessage());
        }
    }

    /**
     * Guardar nueva labor
     */
    public function guardar()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // CSRF: CodeIgniter gestiona automáticamente el token cuando se usa csrf_field() en la vista.
        // No validar manualmente aquí con un nombre de campo fijo.

        // Las vistas usan 'descripcion_labor' y 'observaciones'. Mapear a los campos esperados.
        $descripcion = $this->request->getPost('descripcion_labor') ?? $this->request->getPost('tipo_labor');
        $observaciones = $this->request->getPost('observaciones') ?? $this->request->getPost('comentarios');

        // Generar un 'tipo_labor' corto y saneado si no se proporcionó uno explícito.
        $tipoLaborRaw = $this->request->getPost('tipo_labor') ?: $descripcion;
        $tipo_labor = '';
        if (!empty($tipoLaborRaw)) {
            // Mantener solo letras y espacios para cumplir con la validación 'alpha_space'
            $tipo_labor = mb_substr(preg_replace('/[^\p{L}\s]/u', '', $tipoLaborRaw), 0, 100);
        }
        if (empty($tipo_labor)) {
            $tipo_labor = 'Labor';
        }

        $datos = [
            'fecha_labor' => $this->request->getPost('fecha_labor'),
            'id_personal' => $this->request->getPost('personal_id'),
            'tipo_labor' => $tipo_labor,
            'id_sector' => $this->request->getPost('sector_id'),
            'comentarios' => $observaciones ?: $descripcion,
            'horas_trabajadas' => $this->request->getPost('horas_trabajadas') ?: 8.00
        ];

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Insertar labor
            $laborId = $this->laborModel->insert($datos);
            
            if (!$laborId) {
                throw new \Exception('Error al crear la labor');
            }

            // Procesar insumos si se proporcionaron (estructura: insumos[index][insumo_id], insumos[index][cantidad_utilizada])
            $insumos = $this->request->getPost('insumos');
            if (is_array($insumos) && !empty($insumos)) {
                foreach ($insumos as $row) {
                    $insumoId = isset($row['insumo_id']) ? (int)$row['insumo_id'] : null;
                    $cantidad = isset($row['cantidad_utilizada']) ? $row['cantidad_utilizada'] : ($row['cantidad'] ?? null);

                    if ($insumoId && $cantidad !== null && $cantidad !== '') {
                        // cast float
                        $cantidadVal = (float) $cantidad;
                        $this->laborInsumoModel->agregarInsumoALabor($laborId, $insumoId, $cantidadVal);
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

        try {
            // Obtener la labor usando el modelo para respetar aliases
            $labor = $this->laborModel->find($id);
            
            if (!$labor) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Labor no encontrada');
            }

            // Mapear nombres de columnas BD a nombres que espera la vista
            $labor['personal_id'] = $labor['id_personal'] ?? null;
            $labor['sector_id'] = $labor['id_sector'] ?? null;
            $labor['labor_id'] = $labor['id_labor'];
            $labor['horas_trabajadas'] = $labor['horas_hombre'] ?? 0;
            $labor['is_active'] = 1; // Por defecto activa si no existe el campo
            $labor['descripcion_labor'] = $labor['comentarios'] ?? $labor['tipo_labor'] ?? '';
            $labor['clima_adverso'] = 0; // Por defecto no, si el campo no existe
            
            // Asegurar que observaciones esté definido
            if (!isset($labor['observaciones'])) {
                $labor['observaciones'] = '';
            }

            $data = [
                'labor' => $labor,
                'personal' => $this->personalModel->getPersonalConRol(2), // Rol de trabajador
                'sectores' => $this->sectorModel->getSectoresActivos(),
                'insumos' => $this->insumoModel->getInsumosActivos(),
                'insumos_labor' => $this->laborInsumoModel->getInsumosPorLabor($id),
                'titulo' => 'Editar Labor'
            ];

            return view('labores/editar', $data);
        } catch (\CodeIgniter\Exceptions\PageNotFoundException $e) {
            throw $e;
        } catch (\Exception $e) {
            log_message('error', 'Error en LaborController::editar: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->back()->with('error', 'Error al cargar formulario de edición: ' . $e->getMessage());
        }
    }

    /**
     * Actualizar labor
     */
    public function actualizar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // CSRF: CodeIgniter gestiona automáticamente el token cuando se usa csrf_field() en la vista.
        // No validar manualmente aquí con un nombre de campo fijo.

        $labor = $this->laborModel->find($id);
        if (!$labor) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Labor no encontrada');
        }

        // Mapear campos iguales que en guardar()
        $descripcion = $this->request->getPost('descripcion_labor') ?? $this->request->getPost('tipo_labor');
        $observaciones = $this->request->getPost('observaciones') ?? $this->request->getPost('comentarios');

        $tipoLaborRaw = $this->request->getPost('tipo_labor') ?: $descripcion;
        $tipo_labor = '';
        if (!empty($tipoLaborRaw)) {
            $tipo_labor = mb_substr(preg_replace('/[^\p{L}\s]/u', '', $tipoLaborRaw), 0, 100);
        }
        if (empty($tipo_labor)) {
            $tipo_labor = 'Labor';
        }

        $datos = [
            'fecha_labor' => $this->request->getPost('fecha_labor'),
            'id_personal' => $this->request->getPost('personal_id'),
            'tipo_labor' => $tipo_labor,
            'id_sector' => $this->request->getPost('sector_id'),
            'comentarios' => $observaciones ?: $descripcion,
            'horas_trabajadas' => $this->request->getPost('horas_trabajadas') ?: 8.00
        ];

        if ($this->laborModel->update($id, $datos)) {
            // Procesar insumos
            $insumos = $this->request->getPost('insumos');
            
            if (is_array($insumos)) {
                // Obtener insumos actuales de la labor
                $insumosActuales = $this->laborInsumoModel->where('id_labor', $id)->findAll();
                $insumosActualesIds = array_column($insumosActuales, 'id_insumo');
                $insumosEnviados = [];
                
                // Procesar insumos del formulario
                foreach ($insumos as $row) {
                    $insumoId = isset($row['insumo_id']) ? (int)$row['insumo_id'] : null;
                    $cantidad = isset($row['cantidad_utilizada']) ? (float)$row['cantidad_utilizada'] : null;

                    if ($insumoId && $cantidad !== null && $cantidad > 0) {
                        $insumosEnviados[] = $insumoId;
                        
                        // Verificar si ya existe
                        if (in_array($insumoId, $insumosActualesIds)) {
                            // Actualizar cantidad existente
                            $this->laborInsumoModel->actualizarCantidad($id, $insumoId, $cantidad);
                        } else {
                            // Insertar nuevo
                            $this->laborInsumoModel->agregarInsumoALabor($id, $insumoId, $cantidad);
                        }
                    }
                }
                
                // Eliminar insumos que ya no están en el formulario (devuelve stock)
                $insumosAEliminar = array_diff($insumosActualesIds, $insumosEnviados);
                foreach ($insumosAEliminar as $insumoIdEliminar) {
                    $this->laborInsumoModel->eliminarInsumoDeLabor($id, $insumoIdEliminar);
                }
            }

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

        // Verificar permisos de eliminación
        if (!puede_eliminar('labores')) {
            return $this->response->setJSON([
                'success' => false, 
                'message' => 'No tiene permisos para eliminar labores'
            ]);
        }

        // Permitir DELETE o POST (para compatibilidad con AJAX)
        $method = strtolower($this->request->getMethod());
        if (!in_array($method, ['delete', 'post'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Método no permitido']);
        }

        // Para seguridad adicional en POST, verificar que sea AJAX
        if ($method === 'post' && !$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Acceso no autorizado']);
        }

        $labor = $this->laborModel->find($id);
        if (!$labor) {
            return $this->response->setJSON(['success' => false, 'message' => 'Labor no encontrada']);
        }

        try {
            // Obtener insumos de la labor antes de eliminar para devolver el stock
            $insumosLabor = $this->laborInsumoModel->where('id_labor', $id)->findAll();
            
            // Devolver el stock de cada insumo
            foreach ($insumosLabor as $insumoLabor) {
                $this->laborInsumoModel->eliminarInsumoDeLabor($id, $insumoLabor['id_insumo']);
            }
            
            // Ahora eliminar la labor
            if ($this->laborModel->delete($id)) {
                return $this->response->setJSON(['success' => true, 'message' => 'Labor eliminada exitosamente']);
            } else {
                return $this->response->setJSON(['success' => false, 'message' => 'Error al eliminar labor']);
            }
        } catch (\Exception $e) {
            log_message('error', 'Error al eliminar labor: ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Error al eliminar labor: ' . $e->getMessage()]);
        }
    }

    /**
     * Ver detalles de la labor
     */
    public function ver($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            // Usar builder fresco para evitar conflictos
            $db = \Config\Database::connect();
            $builder = $db->table('labores');
            $labor = $builder->select('labores.*, 
                                       personal.nombre_completo as nombre_personal,
                                       roles.nombre_rol,
                                       sectores.nombre_sector')
                            ->join('personal', 'personal.id_personal = labores.id_personal', 'left')
                            ->join('roles', 'roles.id_rol = personal.rol_id', 'left')
                            ->join('sectores', 'sectores.id_sector = labores.id_sector', 'left')
                            ->where('labores.id_labor', $id)
                            ->get()
                            ->getRowArray();

            if (!$labor) {
                throw new \CodeIgniter\Exceptions\PageNotFoundException('Labor no encontrada');
            }

            // Mapear campos que no existen en BD o asegurar valores por defecto
            if (!isset($labor['horas_trabajadas']) || $labor['horas_trabajadas'] === null) {
                $labor['horas_trabajadas'] = 8.00; // Valor por defecto solo si no existe
            }
            $labor['is_active'] = 1; // Por defecto activa
            $labor['clima_adverso'] = 0; // Por defecto no
            $labor['descripcion_labor'] = $labor['tipo_labor'] ?? '';
            $labor['observaciones'] = $labor['comentarios'] ?? '';
            $labor['ubicacion_sector'] = ''; // No existe en BD
            $labor['created_at'] = date('Y-m-d H:i:s'); // No existe en BD
            $labor['updated_at'] = date('Y-m-d H:i:s'); // No existe en BD
            
            // Para la variable en la vista de insumos
            $insumos_labor = $this->laborInsumoModel->getInsumosPorLabor($id);

            $data = [
                'labor' => $labor,
                'insumos_labor' => $insumos_labor,
                'titulo' => 'Detalles de la Labor'
            ];

            return view('labores/ver', $data);
        } catch (\CodeIgniter\Exceptions\PageNotFoundException $e) {
            throw $e;
        } catch (\Exception $e) {
            log_message('error', 'Error en LaborController::ver: ' . $e->getMessage());
            log_message('error', 'Stack trace: ' . $e->getTraceAsString());
            
            return redirect()->back()->with('error', 'Error al cargar detalles de la labor: ' . $e->getMessage());
        }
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

    /**
     * Exportar labores a CSV (llamado por /labores/exportar)
     */
    public function exportar()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $filtros = [
            'fecha_desde' => $this->request->getGet('fecha_desde'),
            'fecha_hasta' => $this->request->getGet('fecha_hasta'),
            'personal_id' => $this->request->getGet('personal_id'),
            'sector_id' => $this->request->getGet('sector_id'),
            'busqueda' => $this->request->getGet('busqueda')
        ];

        $labores = $this->laborModel->getLaboresCompletas($filtros);

        // Normalizar similar a listar()
        $rows = [];
        foreach ($labores as $l) {
            $id = $l['id_labor'] ?? ($l['id'] ?? '');
            $rows[] = [
                'ID' => $id,
                'Fecha' => $l['fecha_labor'] ?? '',
                'Personal' => $l['nombre_completo'] ?? '',
                'Sector' => $l['nombre_sector'] ?? '',
                'Descripción' => $l['comentarios'] ?? $l['tipo_labor'] ?? '',
                'Horas' => $l['horas_trabajadas'] ?? 0
            ];
        }

        // Generar CSV
        $filename = 'labores_export_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);

        $output = fopen('php://output', 'w');
        // encabezados
        if (!empty($rows)) {
            fputcsv($output, array_keys($rows[0]));
            foreach ($rows as $r) {
                fputcsv($output, $r);
            }
        } else {
            fputcsv($output, ['Mensaje']);
            fputcsv($output, ['No se encontraron labores con los filtros indicados']);
        }

        fclose($output);
        return;
    }
}