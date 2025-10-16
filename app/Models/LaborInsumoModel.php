<?php

namespace App\Models;

use CodeIgniter\Model;

class LaborInsumoModel extends Model
{
    protected $table = 'labores_insumos';
    protected $primaryKey = ['id_labor', 'id_insumo'];
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = ['id_labor', 'id_insumo', 'cantidad'];

    // Dates
    protected $useTimestamps = false;

    // Validation
    protected $validationRules = [
        'id_labor' => 'required|integer|is_not_unique[labores.id_labor]',
        'id_insumo' => 'required|integer|is_not_unique[insumos.id_insumo]',
        'cantidad' => 'permit_empty|decimal|greater_than_equal_to[0]'
    ];

    protected $validationMessages = [
        'id_labor' => [
            'required' => 'La labor es obligatoria',
            'integer' => 'La labor debe ser un número válido',
            'is_not_unique' => 'La labor seleccionada no existe'
        ],
        'id_insumo' => [
            'required' => 'El insumo es obligatorio',
            'integer' => 'El insumo debe ser un número válido',
            'is_not_unique' => 'El insumo seleccionado no existe'
        ],
        'cantidad' => [
            'decimal' => 'La cantidad debe ser un número válido',
            'greater_than_equal_to' => 'La cantidad no puede ser negativa'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Obtiene insumos de una labor específica
     */
    public function getInsumosPorLabor(int $laborId)
    {
        return $this->select('labores_insumos.id_labor,
                              labores_insumos.id_insumo as insumo_id,
                              labores_insumos.cantidad as cantidad_utilizada,
                              insumos.nombre_insumo,
                              insumos.unidad as unidad_medida,
                              insumos.stock as stock_actual,
                              insumos.precio_unitario')
                   ->join('insumos', 'insumos.id_insumo = labores_insumos.id_insumo')
                   ->where('id_labor', $laborId)
                   ->findAll();
    }

    /**
     * Obtiene labores que usan un insumo específico
     */
    public function getLaboresPorInsumo(int $insumoId)
    {
        return $this->select('labores_insumos.*, labores.fecha_labor, labores.tipo_labor')
                   ->join('labores', 'labores.id_labor = labores_insumos.id_labor')
                   ->where('id_insumo', $insumoId)
                   ->orderBy('labores.fecha_labor', 'DESC')
                   ->findAll();
    }

    /**
     * Agrega un insumo a una labor y descuenta del stock
     */
    public function agregarInsumoALabor(int $laborId, int $insumoId, float $cantidad = null)
    {
        $data = [
            'id_labor' => $laborId,
            'id_insumo' => $insumoId,
            'cantidad' => $cantidad
        ];

        // Usar query directa por problema con clave primaria compuesta
        $db = \Config\Database::connect();
        
        // Insertar la relación labor-insumo
        $resultado = $db->table($this->table)->insert($data);
        
        // Descontar del stock del insumo y registrar movimiento
        if ($resultado && $cantidad > 0) {
            // Obtener información de la labor para el registro
            $labor = $db->table('labores')->where('id_labor', $laborId)->get()->getRowArray();
            $insumo = $db->table('insumos')->where('id_insumo', $insumoId)->get()->getRowArray();
            $personal = $db->table('personal')->where('id_personal', $labor['id_personal'])->get()->getRowArray();
            
            // Descontar del stock
            $db->table('insumos')
               ->where('id_insumo', $insumoId)
               ->set('stock', 'stock - ' . $cantidad, false)
               ->update();
            
            // Registrar el movimiento en la tabla de historial
            $db->table('movimientos_insumos_stock')->insert([
                'id_insumo' => $insumoId,
                'id_sector' => $labor['id_sector'],
                'tipo_movimiento' => 'salida',
                'cantidad' => $cantidad,
                'fecha_movimiento' => date('Y-m-d'),
                'motivo' => 'Uso en labor: ' . ($labor['tipo_labor'] ?? 'Sin tipo'),
                'responsable' => $personal['nombre_completo'] ?? 'Desconocido'
            ]);
        }
        
        return $resultado;
    }

    /**
     * Actualiza la cantidad de un insumo en una labor y ajusta el stock
     */
    public function actualizarCantidad(int $laborId, int $insumoId, float $cantidadNueva)
    {
        // Usar query directa por problema con clave primaria compuesta
        $db = \Config\Database::connect();
        
        // Obtener la cantidad anterior
        $laborInsumo = $db->table($this->table)
                         ->where('id_labor', $laborId)
                         ->where('id_insumo', $insumoId)
                         ->get()
                         ->getRowArray();
        
        if (!$laborInsumo) {
            return false;
        }
        
        $cantidadAnterior = (float)$laborInsumo['cantidad'];
        $diferencia = $cantidadNueva - $cantidadAnterior;
        
        // Actualizar la cantidad en la relación labor-insumo
        $resultado = $db->table($this->table)
                       ->where('id_labor', $laborId)
                       ->where('id_insumo', $insumoId)
                       ->update(['cantidad' => $cantidadNueva]);
        
        // Ajustar el stock: si aumentó la cantidad, descontar más; si disminuyó, devolver
        if ($resultado && $diferencia != 0) {
            $db->table('insumos')
               ->where('id_insumo', $insumoId)
               ->set('stock', 'stock - (' . $diferencia . ')', false)
               ->update();
        }
        
        return $resultado;
    }

    /**
     * Elimina un insumo de una labor y devuelve el stock
     */
    public function eliminarInsumoDeLabor(int $laborId, int $insumoId)
    {
        $db = \Config\Database::connect();
        
        // Obtener la cantidad antes de eliminar
        $laborInsumo = $db->table($this->table)
                         ->where('id_labor', $laborId)
                         ->where('id_insumo', $insumoId)
                         ->get()
                         ->getRowArray();
        
        if (!$laborInsumo) {
            return false;
        }
        
        $cantidad = (float)$laborInsumo['cantidad'];
        
        // Eliminar la relación
        $resultado = $db->table($this->table)
                       ->where('id_labor', $laborId)
                       ->where('id_insumo', $insumoId)
                       ->delete();
        
        // Devolver el stock al insumo
        if ($resultado && $cantidad > 0) {
            $db->table('insumos')
               ->where('id_insumo', $insumoId)
               ->set('stock', 'stock + ' . $cantidad, false)
               ->update();
        }
        
        return $resultado;
    }
    
    /**
     * Método antiguo (mantener por compatibilidad)
     * @deprecated Use eliminarInsumoDeLabor() instead
     */
    public function eliminarInsumoDeLaor(int $laborId, int $insumoId)
    {
        return $this->eliminarInsumoDeLabor($laborId, $insumoId);
    }

    /**
     * Obtiene el consumo total de un insumo por rango de fechas
     */
    public function getConsumoInsumoPorFechas(int $insumoId, string $fechaInicio, string $fechaFin)
    {
        return $this->select('SUM(cantidad) as total_consumo')
                   ->join('labores', 'labores.id_labor = labores_insumos.id_labor')
                   ->where('id_insumo', $insumoId)
                   ->where('labores.fecha_labor >=', $fechaInicio)
                   ->where('labores.fecha_labor <=', $fechaFin)
                   ->first();
    }
}