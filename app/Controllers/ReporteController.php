<?php

namespace App\Controllers;

use App\Models\LaborModel;
use App\Models\InsumoModel;
use App\Models\PersonalModel;
use App\Models\SectorModel;
use CodeIgniter\HTTP\RedirectResponse;

class ReporteController extends BaseController
{
    protected $laborModel;
    protected $insumoModel;
    protected $personalModel;
    protected $sectorModel;

    public function __construct()
    {
        $this->laborModel = new LaborModel();
        $this->insumoModel = new InsumoModel();
        $this->personalModel = new PersonalModel();
        $this->sectorModel = new SectorModel();
    }

    /**
     * Verificar autenticación
     */
    private function verificarAutenticacion(): ?RedirectResponse
    {
        if (!session()->get('logged_in') && !session()->get('usuario_logueado')) {
            return redirect()->to('/login')->with('error', 'Debe iniciar sesión primero');
        }
        return null;
    }

    /**
     * Página principal de reportes
     */
    public function index()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        $data = [
            'titulo' => 'Reportes y Estadísticas',
            'usuario' => session()->get('usuario_nombre') ?? session()->get('nombre_usuario') ?? 'Usuario'
        ];

        return view('reportes/index', $data);
    }

    /**
     * Reporte de labores
     */
    public function labores()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // Obtener filtros
        $fechaInicio = $this->request->getGet('fecha_inicio') ?? date('Y-m-01');
        $fechaFin = $this->request->getGet('fecha_fin') ?? date('Y-m-d');
        $sectorId = $this->request->getGet('sector_id') ?? null;
        $tipoLabor = $this->request->getGet('tipo_labor') ?? null;

        // Obtener datos
        $db = \Config\Database::connect();
        $builder = $db->table('labores l')
            ->select('l.*, p.nombre_completo as personal_nombre, s.nombre_sector, r.nombre_rol')
            ->join('personal p', 'l.id_personal = p.id_personal', 'left')
            ->join('sectores s', 'l.id_sector = s.id_sector', 'left')
            ->join('roles r', 'p.rol_id = r.id_rol', 'left')
            ->where('l.fecha_labor >=', $fechaInicio)
            ->where('l.fecha_labor <=', $fechaFin);

        if ($sectorId) {
            $builder->where('l.id_sector', $sectorId);
        }

        if ($tipoLabor) {
            $builder->where('l.tipo_labor', $tipoLabor);
        }

        $labores = $builder->orderBy('l.fecha_labor', 'DESC')->get()->getResultArray();

        // Calcular estadísticas
        $totalLabores = count($labores);
        $totalHoras = array_sum(array_column($labores, 'horas_trabajadas'));

        $data = [
            'titulo' => 'Reporte de Labores',
            'labores' => $labores,
            'totalLabores' => $totalLabores,
            'totalHoras' => $totalHoras,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin,
            'sectores' => $this->sectorModel->findAll(),
            'sectorSeleccionado' => $sectorId,
            'tipoLaborSeleccionado' => $tipoLabor
        ];

        return view('reportes/labores', $data);
    }

    /**
     * Reporte de insumos
     */
    public function insumos()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // Obtener filtros
        $categoria = $this->request->getGet('categoria') ?? null;
        $stockBajo = $this->request->getGet('stock_bajo') ?? false;

        // Obtener datos
        $builder = $this->insumoModel->builder();

        if ($categoria) {
            $builder->where('categoria', $categoria);
        }

        if ($stockBajo) {
            $builder->where('stock <=', 10); // Considera stock bajo cuando es <= 10
        }

        $insumos = $builder->orderBy('nombre_insumo', 'ASC')->get()->getResultArray();

        // Mapear campos
        $insumosMapeados = array_map(function($insumo) {
            return [
                'id_insumo' => $insumo['id_insumo'],
                'codigo_insumo' => $insumo['id_insumo'],
                'nombre_insumo' => $insumo['nombre_insumo'],
                'stock_actual' => $insumo['stock'] ?? 0,
                'unidad_medida' => $insumo['unidad'] ?? '',
                'precio_unitario' => $insumo['precio_unitario'] ?? 0,
                'categoria' => $insumo['categoria'] ?? '',
                'valor_total' => ($insumo['stock'] ?? 0) * ($insumo['precio_unitario'] ?? 0)
            ];
        }, $insumos);

        // Calcular estadísticas
        $totalInsumos = count($insumosMapeados);
        $valorTotalInventario = array_sum(array_column($insumosMapeados, 'valor_total'));
        $insumosStockBajo = array_filter($insumosMapeados, function($i) {
            return $i['stock_actual'] <= 10;
        });

        $data = [
            'titulo' => 'Reporte de Insumos',
            'insumos' => $insumosMapeados,
            'totalInsumos' => $totalInsumos,
            'valorTotalInventario' => $valorTotalInventario,
            'cantidadStockBajo' => count($insumosStockBajo),
            'categoriaSeleccionada' => $categoria,
            'stockBajo' => $stockBajo
        ];

        return view('reportes/insumos', $data);
    }

    /**
     * Reporte de personal
     */
    public function personal()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // Obtener datos
        $db = \Config\Database::connect();
        
        // Personal con sus labores
        $personal = $db->table('personal p')
            ->select('p.*, r.nombre_rol, 
                      COUNT(DISTINCT l.id_labor) as total_labores,
                      COALESCE(SUM(l.horas_trabajadas), 0) as total_horas')
            ->join('roles r', 'p.rol_id = r.id_rol', 'left')
            ->join('labores l', 'p.id_personal = l.id_personal', 'left')
            ->groupBy('p.id_personal, r.nombre_rol')
            ->orderBy('p.nombre_completo', 'ASC')
            ->get()
            ->getResultArray();

        $data = [
            'titulo' => 'Reporte de Personal',
            'personal' => $personal,
            'totalPersonal' => count($personal)
        ];

        return view('reportes/personal', $data);
    }

    /**
     * Reporte de productividad
     */
    public function productividad()
    {
        $redirect = $this->verificarAutenticacion();
        if ($redirect) return $redirect;

        // Obtener filtros
        $fechaInicio = $this->request->getGet('fecha_inicio') ?? date('Y-m-01');
        $fechaFin = $this->request->getGet('fecha_fin') ?? date('Y-m-d');

        $db = \Config\Database::connect();

        // Productividad por sector
        $productividadSector = $db->table('labores l')
            ->select('s.nombre_sector, 
                      COUNT(l.id_labor) as total_labores,
                      SUM(l.horas_trabajadas) as total_horas')
            ->join('sectores s', 'l.id_sector = s.id_sector', 'left')
            ->where('l.fecha_labor >=', $fechaInicio)
            ->where('l.fecha_labor <=', $fechaFin)
            ->groupBy('s.id_sector, s.nombre_sector')
            ->orderBy('total_labores', 'DESC')
            ->get()
            ->getResultArray();

        // Productividad por tipo de labor
        $productividadTipo = $db->table('labores')
            ->select('tipo_labor, 
                      COUNT(id_labor) as total_labores,
                      SUM(horas_trabajadas) as total_horas')
            ->where('fecha_labor >=', $fechaInicio)
            ->where('fecha_labor <=', $fechaFin)
            ->groupBy('tipo_labor')
            ->orderBy('total_labores', 'DESC')
            ->get()
            ->getResultArray();

        $data = [
            'titulo' => 'Reporte de Productividad',
            'productividadSector' => $productividadSector,
            'productividadTipo' => $productividadTipo,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin
        ];

        return view('reportes/productividad', $data);
    }
}
