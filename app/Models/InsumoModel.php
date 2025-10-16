<?php

namespace App\Models;

use CodeIgniter\Model;

class InsumoModel extends Model
{
    protected $table = 'insumos';
    protected $primaryKey = 'id_insumo';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['nombre_insumo', 'unidad', 'stock', 'precio_unitario', 'categoria'];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'nombre_insumo' => 'required|max_length[100]|is_unique[insumos.nombre_insumo]|alpha_space',
        'unidad' => 'permit_empty|max_length[20]|alpha_space',
        'stock' => 'permit_empty|integer|greater_than_equal_to[0]',
        'precio_unitario' => 'permit_empty|decimal|greater_than_equal_to[0]',
        'categoria' => 'permit_empty|max_length[50]|alpha_space'
    ];

    protected $validationMessages = [
        'nombre_insumo' => [
            'required' => 'El nombre del insumo es obligatorio',
            'max_length' => 'El nombre del insumo no puede exceder 100 caracteres',
            'is_unique' => 'Este nombre de insumo ya existe',
            'alpha_space' => 'El nombre del insumo solo puede contener letras y espacios'
        ],
        'unidad' => [
            'max_length' => 'La unidad no puede exceder 20 caracteres',
            'alpha_space' => 'La unidad solo puede contener letras y espacios'
        ],
        'stock' => [
            'integer' => 'El stock debe ser un número entero',
            'greater_than_equal_to' => 'El stock no puede ser negativo'
        ],
        'precio_unitario' => [
            'decimal' => 'El precio unitario debe ser un número decimal válido',
            'greater_than_equal_to' => 'El precio unitario no puede ser negativo'
        ],
        'categoria' => [
            'max_length' => 'La categoría no puede exceder 50 caracteres',
            'alpha_space' => 'La categoría solo puede contener letras y espacios'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['sanitizeInput'];
    protected $afterInsert = [];
    protected $beforeUpdate = ['sanitizeInput'];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = ['sanitizeOutput'];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Sanitiza los datos de entrada
     */
    protected function sanitizeInput(array $data)
    {
        if (isset($data['data'])) {
            if (isset($data['data']['nombre_insumo'])) {
                $data['data']['nombre_insumo'] = trim(strip_tags($data['data']['nombre_insumo']));
            }
            if (isset($data['data']['unidad'])) {
                $data['data']['unidad'] = trim(strip_tags($data['data']['unidad']));
            }
            if (isset($data['data']['categoria'])) {
                $data['data']['categoria'] = trim(strip_tags($data['data']['categoria']));
            }
            if (isset($data['data']['stock'])) {
                $data['data']['stock'] = (int) $data['data']['stock'];
            }
            if (isset($data['data']['precio_unitario'])) {
                $data['data']['precio_unitario'] = (float) $data['data']['precio_unitario'];
            }
        }
        return $data;
    }

    /**
     * Sanitiza la salida de datos
     */
    protected function sanitizeOutput(array $data)
    {
        if (isset($data['data'])) {
            if (is_array($data['data'])) {
                foreach ($data['data'] as &$row) {
                    if (isset($row['nombre_insumo'])) {
                        $row['nombre_insumo'] = esc($row['nombre_insumo']);
                    }
                    if (isset($row['unidad'])) {
                        $row['unidad'] = esc($row['unidad']);
                    }
                    if (isset($row['categoria'])) {
                        $row['categoria'] = esc($row['categoria']);
                    }
                    if (isset($row['stock'])) {
                        $row['stock'] = (int) $row['stock'];
                    }
                    if (isset($row['precio_unitario'])) {
                        $row['precio_unitario'] = number_format((float) $row['precio_unitario'], 2);
                    }
                    if (isset($row['valor_total'])) {
                        $row['valor_total'] = number_format((float) $row['valor_total'], 2);
                    }
                }
            }
        }
        return $data;
    }

    /**
     * Obtiene todos los insumos activos
     */
    public function getInsumosActivos()
    {
        $insumos = $this->findAll();
        
        // Mapear campos para compatibilidad con el frontend
        return array_map(function($insumo) {
            return [
                'id_insumo' => $insumo['id_insumo'],
                'nombre_insumo' => $insumo['nombre_insumo'],
                'unidad' => $insumo['unidad'],
                'unidad_medida' => $insumo['unidad'], // Alias para compatibilidad
                'stock' => $insumo['stock'],
                'stock_actual' => $insumo['stock'], // Alias para compatibilidad
                'precio_unitario' => $insumo['precio_unitario'],
                'categoria' => $insumo['categoria'] ?? ''
            ];
        }, $insumos);
    }

    /**
     * Busca un insumo por nombre
     */
    public function buscarPorNombre(string $nombre)
    {
        return $this->where('nombre_insumo', $nombre)->first();
    }

    /**
     * Obtiene insumos por unidad
     */
    public function getInsumosPorUnidad(string $unidad)
    {
        return $this->where('unidad', $unidad)->findAll();
    }

    /**
     * Obtiene insumos con filtros para API
     */
    public function getInsumosConFiltros(array $filtros)
    {
        $builder = $this->builder();
        
        if (!empty($filtros['nombre'])) {
            $builder->like('nombre_insumo', $filtros['nombre']);
        }
        
        if (!empty($filtros['categoria'])) {
            $builder->like('unidad', $filtros['categoria']);
        }
        
        if (!empty($filtros['estado'])) {
            // Assuming estado is a field, adjust as needed
            $builder->where('estado', $filtros['estado']);
        }
        
        $limite = $filtros['limite'] ?? 10;
        $pagina = $filtros['pagina'] ?? 1;
        $offset = ($pagina - 1) * $limite;
        
        return $builder->limit($limite, $offset)->get()->getResultArray();
    }

    /**
     * Cuenta insumos con filtros para API
     */
    public function contarInsumosConFiltros(array $filtros)
    {
        $builder = $this->builder();
        
        if (!empty($filtros['nombre'])) {
            $builder->like('nombre_insumo', $filtros['nombre']);
        }
        
        if (!empty($filtros['categoria'])) {
            $builder->like('unidad', $filtros['categoria']);
        }
        
        if (!empty($filtros['estado'])) {
            $builder->where('estado', $filtros['estado']);
        }
        
        return $builder->countAllResults();
    }

    /**
     * Obtiene estadísticas de insumos
     */
    public function getEstadisticas()
    {
        $db = \Config\Database::connect();
        
        // Total de insumos
        $totalInsumos = $this->countAll();
        
        // Insumos disponibles (stock > 0)
        $insumosDisponibles = $db->table($this->table)
            ->where('stock >', 0)
            ->countAllResults();
        
        // Stock bajo (stock < 10) - criterio fijo ya que no existe stock_minimo
        $stockBajo = $db->table($this->table)
            ->where('stock <', 10)
            ->where('stock >', 0) // Solo contar los que tienen algo de stock
            ->countAllResults();
        
        // Valor total del inventario (stock * precio_unitario)
        $valorInventario = $db->query("
            SELECT COALESCE(SUM(stock * precio_unitario), 0) as valor_total
            FROM {$this->table}
        ")->getRow();
        
        return [
            'total_insumos' => $totalInsumos,
            'insumos_disponibles' => $insumosDisponibles,
            'stock_bajo' => $stockBajo,
            'valor_inventario' => $valorInventario ? (float)$valorInventario->valor_total : 0,
            'insumos_por_unidad' => $db->table($this->table)
                ->select('unidad, COUNT(*) as cantidad')
                ->groupBy('unidad')
                ->get()
                ->getResultArray()
        ];
    }

    /**
     * Registra movimiento de stock
     */
    public function registrarMovimientoStock(array $datos)
    {
        // This would typically involve a stock movements table
        // For now, return a simple response
        return [
            'id_movimiento' => rand(1000, 9999),
            'fecha' => date('Y-m-d H:i:s'),
            'tipo' => $datos['tipo'] ?? 'entrada',
            'cantidad' => $datos['cantidad'] ?? 0
        ];
    }

    /**
     * Valida código de insumo
     */
    public function validarCodigo(string $codigo, $id = null)
    {
        $builder = $this->builder();
        $builder->where('codigo', $codigo);
        
        if ($id) {
            $builder->where('id_insumo !=', $id);
        }
        
        return $builder->countAllResults() > 0;
    }

    /**
     * Registra movimiento de insumo específico
     */
    public function registrarMovimiento($id, array $datos)
    {
        // This would typically involve a movements table
        return [
            'id_insumo' => $id,
            'id_movimiento' => rand(1000, 9999),
            'fecha' => date('Y-m-d H:i:s'),
            'tipo' => $datos['tipo'] ?? 'uso',
            'cantidad' => $datos['cantidad'] ?? 0
        ];
    }
}