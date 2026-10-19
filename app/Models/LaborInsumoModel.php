<?php

namespace App\Models;

use CodeIgniter\Model;

class LaborInsumoModel extends Model
{
    protected $table = 'labores_insumos';
    protected $primaryKey = 'id_labor';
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
        return $this->select('labores_insumos.*, labores_insumos.cantidad as cantidad_utilizada, insumos.nombre_insumo, insumos.unidad, insumos.unidad as unidad_medida, insumos.precio_unitario')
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
     * Agrega un insumo a una labor
     */
    public function agregarInsumoALabor(int $laborId, int $insumoId, ?float $cantidad = null)
    {
        $data = [
            'id_labor' => $laborId,
            'id_insumo' => $insumoId,
            'cantidad' => $cantidad
        ];

        return $this->insert($data);
    }

    /**
     * Actualiza la cantidad de un insumo en una labor
     */
    public function actualizarCantidad(int $laborId, int $insumoId, float $cantidad)
    {
        return $this->where('id_labor', $laborId)
                   ->where('id_insumo', $insumoId)
                   ->set('cantidad', $cantidad)
                   ->update();
    }

    /**
     * Elimina un insumo de una labor
     */
    public function eliminarInsumoDeLabor(int $laborId, int $insumoId)
    {
        return $this->where('id_labor', $laborId)
                   ->where('id_insumo', $insumoId)
                   ->delete();
    }

    public function eliminarInsumoDeLaor(int $laborId, int $insumoId)
    {
        return $this->eliminarInsumoDeLabor($laborId, $insumoId);
    }

    /**
     * Obtiene el consumo total de un insumo por rango de fechas
     */
    public function getConsumoInsumoPorFechas(int $insumoId, string $fechaInicio, string $fechaFin)
    {
        $res = $this->select('COALESCE(SUM(cantidad), 0) as total_consumo')
                   ->join('labores', 'labores.id_labor = labores_insumos.id_labor')
                   ->where('id_insumo', $insumoId)
                   ->where('labores.fecha_labor >=', $fechaInicio)
                   ->where('labores.fecha_labor <=', $fechaFin)
                   ->first();

        return (float)($res['total_consumo'] ?? 0);
    }

    /**
     * Alias compatible para controladores
     */
    public function getConsumoTotalPorRangoFechas(int $insumoId, string $fechaInicio, string $fechaFin)
    {
        return $this->getConsumoInsumoPorFechas($insumoId, $fechaInicio, $fechaFin);
    }
}