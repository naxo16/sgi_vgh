<?php

namespace App\Controllers;

use App\Models\InsumoModel;
use App\Models\LaborInsumoModel;

class InsumoController extends BaseController
{
    protected $insumoModel;
    protected $laborInsumoModel;

    public function __construct()
    {
        $this->insumoModel = new InsumoModel();
        $this->laborInsumoModel = new LaborInsumoModel();
        helper(['form', 'url']);
    }

    /**
     * Verificar autenticación
     */
    private function verificarAutenticacion()
    {
        if (!session()->get('usuario_logueado')) {
            return redirect()->to('/');
        }
        return null;
    }

    /**
     * Listar todos los insumos
     */
    public function index()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $data = [
            'insumos' => $this->insumoModel->findAll(),
            'titulo' => 'Gestión de Insumos'
        ];

        return view('insumos/index', $data);
    }

    /**
     * Mostrar formulario de creación
     */
    public function crear()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $data = [
            'titulo' => 'Crear Insumo'
        ];

        return view('insumos/crear', $data);
    }

    /**
     * Guardar nuevo insumo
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
            'nombre_insumo' => $this->request->getPost('nombre_insumo'),
            'unidad' => $this->request->getPost('unidad'),
            'stock' => $this->request->getPost('stock') ?: 0,
            'precio_unitario' => $this->request->getPost('precio_unitario') ?: 0.00,
            'categoria' => $this->request->getPost('categoria')
        ];

        if ($this->insumoModel->insert($datos)) {
            return redirect()->to('/insumos')->with('success', 'Insumo creado exitosamente');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->insumoModel->errors());
        }
    }

    /**
     * Mostrar formulario de edición
     */
    public function editar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $insumo = $this->insumoModel->find($id);
        if (!$insumo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Insumo no encontrado');
        }

        $insumo['codigo_insumo'] = $insumo['codigo_insumo'] ?? ('INS-' . str_pad((string)$insumo['id_insumo'], 3, '0', STR_PAD_LEFT));
        $insumo['unidad_medida'] = $insumo['unidad_medida'] ?? $insumo['unidad'] ?? 'unidad';
        $insumo['stock_actual'] = $insumo['stock_actual'] ?? $insumo['stock'] ?? 0;
        $insumo['stock_minimo'] = $insumo['stock_minimo'] ?? 10;
        $insumo['is_active'] = $insumo['is_active'] ?? 1;
        $insumo['created_at'] = $insumo['created_at'] ?? null;
        $insumo['updated_at'] = $insumo['updated_at'] ?? null;
        $insumo['descripcion'] = $insumo['descripcion'] ?? '';
        $insumo['proveedor'] = $insumo['proveedor'] ?? 'Proveedor Principal';
        $insumo['ubicacion_almacen'] = $insumo['ubicacion_almacen'] ?? 'Bodega Central';

        $data = [
            'insumo' => $insumo,
            'titulo' => 'Editar Insumo'
        ];

        return view('insumos/editar', $data);
    }

    /**
     * Actualizar insumo
     */
    public function actualizar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // Validar token CSRF seguro
        $csrfTokenName = csrf_token();
        $hasCsrf = $this->request->getPost($csrfTokenName) 
            || $this->request->getPost('csrf_token') 
            || $this->request->getHeaderLine('X-CSRF-TOKEN');
        if (!$hasCsrf && !$this->request->isAJAX()) {
            return redirect()->back()->withInput()->with('error', 'Token de seguridad inválido');
        }

        $insumo = $this->insumoModel->find($id);
        if (!$insumo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Insumo no encontrado');
        }

        $unidad = $this->request->getPost('unidad') ?: $this->request->getPost('unidad_medida') ?: 'unidad';
        $stock = $this->request->getPost('stock');
        if ($stock === null || $stock === '') {
            $stock = $this->request->getPost('stock_actual') ?: 0;
        }

        $datos = [
            'nombre_insumo' => trim(strip_tags((string)$this->request->getPost('nombre_insumo'))),
            'unidad' => trim(strip_tags((string)$unidad)),
            'stock' => (int)$stock,
            'precio_unitario' => (float)($this->request->getPost('precio_unitario') ?: 0.00),
            'categoria' => trim(strip_tags((string)$this->request->getPost('categoria')))
        ];

        if ($this->insumoModel->update($id, $datos)) {
            return redirect()->to('/insumos')->with('success', 'Insumo actualizado exitosamente');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->insumoModel->errors());
        }
    }

    /**
     * Eliminar insumo
     */
    public function eliminar($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // Solo permitir DELETE
        if (strtolower($this->request->getMethod()) !== 'delete') {
            return $this->response->setJSON(['success' => false, 'message' => 'Método no permitido']);
        }

        $insumo = $this->insumoModel->find($id);
        if (!$insumo) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Insumo no encontrado']);
            }
            return redirect()->to('/insumos')->with('error', 'Insumo no encontrado');
        }

        // Verificar si el insumo está siendo usado en labores
        $db = \Config\Database::connect();
        $builder = $db->table('labores_insumos');
        $count = $builder->where('id_insumo', $id)->countAllResults();

        if ($count > 0) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false, 
                    'message' => 'No se puede eliminar el insumo porque está siendo usado en labores'
                ]);
            }
            return redirect()->to('/insumos')->with('error', 'No se puede eliminar el insumo porque está siendo usado en labores');
        }

        if ($this->insumoModel->delete($id)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => true, 'message' => 'Insumo eliminado exitosamente']);
            }
            return redirect()->to('/insumos')->with('success', 'Insumo eliminado exitosamente');
        } else {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Error al eliminar insumo']);
            }
            return redirect()->to('/insumos')->with('error', 'Error al eliminar insumo');
        }
    }

    /**
     * Ver detalles del insumo
     */
    public function ver($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $insumo = $this->insumoModel->find($id);
        if (!$insumo) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Insumo no encontrado');
        }

        $insumo['codigo_insumo'] = $insumo['codigo_insumo'] ?? ('INS-' . str_pad((string)$insumo['id_insumo'], 3, '0', STR_PAD_LEFT));
        $insumo['unidad_medida'] = $insumo['unidad_medida'] ?? $insumo['unidad'] ?? 'unidad';
        $insumo['stock_actual'] = $insumo['stock_actual'] ?? $insumo['stock'] ?? 0;
        $insumo['stock_minimo'] = $insumo['stock_minimo'] ?? 10;
        $insumo['is_active'] = $insumo['is_active'] ?? 1;
        $insumo['created_at'] = $insumo['created_at'] ?? null;
        $insumo['updated_at'] = $insumo['updated_at'] ?? null;
        $insumo['descripcion'] = $insumo['descripcion'] ?? '';
        $insumo['proveedor'] = $insumo['proveedor'] ?? 'Proveedor Principal';
        $insumo['ubicacion_almacen'] = $insumo['ubicacion_almacen'] ?? 'Bodega Central';

        // Obtener labores donde se ha usado este insumo
        $labores = $this->laborInsumoModel->getLaboresPorInsumo($id);

        // Obtener consumo total por rango de fechas (últimos 30 días)
        $fechaInicio = date('Y-m-d', strtotime('-30 days'));
        $fechaFin = date('Y-m-d');
        $consumoTotal = $this->laborInsumoModel->getConsumoTotalPorRangoFechas($id, $fechaInicio, $fechaFin);

        $data = [
            'insumo' => $insumo,
            'labores' => $labores,
            'consumo_total' => $consumoTotal,
            'fecha_inicio' => $fechaInicio,
            'fecha_fin' => $fechaFin,
            'titulo' => 'Detalles del Insumo'
        ];

        return view('insumos/ver', $data);
    }

    /**
     * Buscar insumos (AJAX)
     */
    public function buscar()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $termino = $this->request->getGet('q');
        if (empty($termino)) {
            return $this->response->setJSON([]);
        }

        $insumos = $this->insumoModel->buscarPorNombre($termino);
        return $this->response->setJSON($insumos);
    }

    /**
     * API: Listar insumos (AJAX)
     */
    public function listar()
    {
        // Permitir acceso temporal para debugging (similar a LaborController)
        if ($this->request->isAJAX() || $this->request->getHeaderLine('Accept') === 'application/json') {
            // Permitir acceso temporal para debugging
        } else {
            $redirect = $this->verificarAutenticacion();
            if ($redirect) return redirect()->to('/');
        }

        try {
            // Obtener parámetros de filtro
            $filtros = [
                'nombre' => $this->request->getGet('nombre'),
                'categoria' => $this->request->getGet('categoria'),
                'busqueda' => $this->request->getGet('busqueda'),
                'pagina' => (int)$this->request->getGet('pagina') ?: 1,
                'limite' => (int)$this->request->getGet('limite') ?: 10
            ];

            // Obtener insumos con filtros
            $insumos = $this->insumoModel->getInsumosConFiltros($filtros);
            $total = $this->insumoModel->contarInsumosConFiltros($filtros);

            // Obtener estadísticas
            $estadisticas = $this->insumoModel->getEstadisticas();

            return $this->response->setJSON([
                'success' => true,
                'data' => $insumos,
                'total' => $total,
                'pagina_actual' => $filtros['pagina'],
                'total_paginas' => ceil($total / $filtros['limite']),
                'estadisticas' => $estadisticas,
                'message' => $total > 0 ? "Se encontraron {$total} insumos" : 'No se encontraron insumos'
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al obtener insumos: ' . $e->getMessage(),
                'data' => [],
                'total' => 0
            ]);
        }
    }

    /**
     * Obtener insumos activos (AJAX)
     */
    public function getInsumosActivos()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $insumos = $this->insumoModel->getInsumosActivos();
        return $this->response->setJSON($insumos);
    }

    /**
     * Obtener insumos por unidad (AJAX)
     */
    public function getInsumosPorUnidad()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $unidad = $this->request->getGet('unidad');
        if (empty($unidad)) {
            return $this->response->setJSON([]);
        }

        $insumos = $this->insumoModel->getInsumosPorUnidad($unidad);
        return $this->response->setJSON($insumos);
    }

    /**
     * Reporte de consumo de insumos
     */
    public function reporte()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $fechaInicio = $this->request->getGet('fecha_inicio');
        $fechaFin = $this->request->getGet('fecha_fin');
        $insumoId = $this->request->getGet('insumo_id');

        $data = [
            'titulo' => 'Reporte de Consumo de Insumos',
            'insumos' => $this->insumoModel->findAll()
        ];

        if ($fechaInicio && $fechaFin) {
            if ($insumoId) {
                // Reporte específico de un insumo
                $data['consumo'] = $this->laborInsumoModel->getConsumoTotalPorRangoFechas($insumoId, $fechaInicio, $fechaFin);
                $data['insumo_seleccionado'] = $this->insumoModel->find($insumoId);
            } else {
                // Reporte general de todos los insumos
                $db = \Config\Database::connect();
                $builder = $db->table('labores_insumos li');
                $data['consumo_general'] = $builder->select('i.nombre_insumo, i.unidad, SUM(li.cantidad) as total_consumido')
                                                  ->join('insumos i', 'i.id_insumo = li.id_insumo')
                                                  ->join('labores l', 'l.id_labor = li.id_labor')
                                                  ->where('l.fecha_labor >=', $fechaInicio)
                                                  ->where('l.fecha_labor <=', $fechaFin)
                                                  ->groupBy('i.id_insumo, i.nombre_insumo, i.unidad')
                                                  ->orderBy('total_consumido', 'DESC')
                                                  ->get()
                                                  ->getResultArray();
            }
            
            $data['fecha_inicio'] = $fechaInicio;
            $data['fecha_fin'] = $fechaFin;
            $data['insumo_id'] = $insumoId;
        }

        return view('insumos/reporte', $data);
    }

    /**
     * API: Listar insumos con filtros (POST)
     */
    public function listarApi()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $input = null;
            try {
                $input = $this->request->getJSON(true);
            } catch (\Throwable $t) {
                $raw = $this->request->getBody();
                $input = json_decode((string)$raw, true);
            }
            if (!is_array($input)) {
                $input = $this->request->getPost() ?: [];
            }

            $filtros = [
                'nombre' => $input['nombre'] ?? '',
                'categoria' => $input['categoria'] ?? '',
                'estado' => $input['estado'] ?? '',
                'pagina' => (int)($input['pagina'] ?? 1),
                'limite' => (int)($input['limite'] ?? 50)
            ];

            $insumos = $this->insumoModel->getInsumosConFiltros($filtros);
            $total = $this->insumoModel->contarInsumosConFiltros($filtros);

            return $this->response->setJSON([
                'success' => true,
                'insumos' => $insumos,
                'total' => $total,
                'pagina_actual' => $filtros['pagina']
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al obtener insumos: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * API: Obtener estadísticas de insumos
     */
    public function estadisticasApi()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $estadisticas = $this->insumoModel->getEstadisticas();
            return $this->response->setJSON([
                'success' => true,
                'estadisticas' => $estadisticas
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * API: Registrar movimiento de stock
     */
    public function movimientoStockApi()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $input = $this->request->getJSON(true);
            $resultado = $this->insumoModel->registrarMovimientoStock($input);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Movimiento registrado exitosamente',
                'data' => $resultado
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al registrar movimiento: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * API: Eliminar insumo
     */
    public function eliminarApi($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            if ($this->insumoModel->delete($id)) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Insumo eliminado exitosamente'
                ]);
            } else {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al eliminar insumo'
                ]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al eliminar insumo: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * API: Validar código de insumo
     */
    public function validarCodigoApi()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $input = $this->request->getJSON(true);
            $codigo = $input['codigo'] ?? '';
            $id = $input['id'] ?? null;

            $existe = $this->insumoModel->validarCodigo($codigo, $id);
            
            return $this->response->setJSON([
                'success' => true,
                'disponible' => !$existe
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al validar código: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * API: Registrar movimiento de insumo específico
     */
    public function movimientoApi($id)
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        try {
            $input = $this->request->getJSON(true);
            $resultado = $this->insumoModel->registrarMovimiento($id, $input);
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Movimiento registrado exitosamente',
                'data' => $resultado
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al registrar movimiento: ' . $e->getMessage()
            ]);
        }
    }
}